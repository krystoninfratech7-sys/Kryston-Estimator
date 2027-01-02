<?php

namespace App\Http\Controllers;

use App\Models\InteriorEstimate;
use App\Models\InteriorRate;
use Illuminate\Http\Request;

class InteriorController extends Controller
{
    public function index(Request $request)
    {
        $query = InteriorEstimate::orderByDesc('updated_at');
        if ($request->user()->role !== 'admin') {
            $query->where('created_by', $request->user()->id);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name' => 'required|string|max:150',
            'client_mobile' => 'nullable|string|max:30',
            'site' => 'nullable|string|max:200',
            'project_type' => 'nullable|string|max:80',
            'items_json' => 'nullable|array',
            'summary_json' => 'nullable|array',
        ]);

        $max = InteriorEstimate::where('estimate_no', 'like', 'KI-INT-%')
            ->pluck('estimate_no')
            ->map(fn ($no) => (int) substr($no, 7))
            ->max();
        $next = max(1022, (int) $max) + 1;

        $data['estimate_no'] = 'KI-INT-' . $next;
        $data['project_type'] = $data['project_type'] ?? 'Residential Interior';
        $data['created_by'] = $request->user()->id;

        $estimate = InteriorEstimate::create($data);
        return response()->json($estimate, 201);
    }

    public function destroy(Request $request, InteriorEstimate $estimate)
    {
        if ($request->user()->role !== 'admin' && $estimate->created_by !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $estimate->delete();
        return response()->json(['ok' => true]);
    }

    public function nextNumber()
    {
        $max = InteriorEstimate::where('estimate_no', 'like', 'KI-INT-%')
            ->pluck('estimate_no')
            ->map(fn ($no) => (int) substr($no, 7))
            ->max();

        return response()->json(['estimate_no' => 'KI-INT-' . (max(1022, (int) $max) + 1)]);
    }

    public function rates()
    {
        return response()->json(InteriorRate::orderBy('id')->get());
    }

    public function saveRates(Request $request)
    {
        $items = $request->validate([
            'items' => 'required|array',
            'items.*.category' => 'nullable|string|max:100',
            'items.*.item_name' => 'required|string|max:180',
            'items.*.unit' => 'nullable|string|max:40',
            'items.*.material_rate' => 'nullable|numeric|min:0',
            'items.*.labour_rate' => 'nullable|numeric|min:0',
        ])['items'];

        \Illuminate\Support\Facades\DB::transaction(function () use ($items) {
            InteriorRate::query()->delete();
            foreach ($items as $item) {
                InteriorRate::create([
                    'category' => $item['category'] ?? 'General',
                    'item_name' => $item['item_name'],
                    'unit' => $item['unit'] ?? 'Sq.ft.',
                    'material_rate' => $item['material_rate'] ?? 0,
                    'labour_rate' => $item['labour_rate'] ?? 0,
                ]);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function getMeta()
    {
        $m = \App\Models\MasterSetting::find('interior_meta');
        return response()->json($m ? $m->value_json : ['market_date' => '14-Dec-2026']);
    }

    public function saveMeta(Request $request)
    {
        $data = $request->validate(['market_date' => 'required|string|max:50']);
        \App\Models\MasterSetting::updateOrCreate(
            ['setting_key' => 'interior_meta'],
            ['value_json' => $data, 'updated_by' => $request->user()->id]
        );
        return response()->json(['ok' => true]);
    }
}
