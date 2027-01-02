<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with(['creator:id,username', 'project:id,client_name,client_mobile,site'])
            ->select('id', 'project_id', 'doc_type', 'doc_no', 'revision', 'action', 'created_by', 'created_at')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($type = $request->query('doc_type') ?: $request->query('type')) {
            $query->where('doc_type', $type);
        }

        if ($request->user()->role !== 'admin') {
            $query->where('created_by', $request->user()->id);
        } elseif ($by = $request->query('created_by')) {
            $query->where('created_by', $by);
        }

        $range = $request->query('range', 'all');
        if ($range === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($range === 'month') {
            $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        }

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('doc_no', 'like', "%{$q}%")
                    ->orWhereHas('project', function ($pq) use ($q) {
                        $pq->where('client_name', 'like', "%{$q}%")
                            ->orWhere('client_mobile', 'like', "%{$q}%")
                            ->orWhere('site', 'like', "%{$q}%");
                    });
            });
        }

        $perPage = min(100, max(10, (int) $request->query('per_page', 25)));
        $paginator = $query->paginate($perPage);

        $items = $paginator->getCollection()->map(fn ($d) => [
            'id' => $d->id,
            'project_id' => $d->project_id,
            'doc_type' => $d->doc_type,
            'doc_no' => $d->doc_no,
            'revision' => $d->revision,
            'action' => $d->action,
            'client_name' => $d->project?->client_name ?? '',
            'client_mobile' => $d->project?->client_mobile ?? '',
            'site' => $d->project?->site ?? '',
            'created_by' => $d->creator?->username ?? (string) $d->created_by,
            'at' => $d->created_at?->format('Y-m-d H:i:s'),
            'created_at' => $d->created_at?->format('Y-m-d H:i:s'),
        ]);

        return response()->json([
            'data' => $items,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'total' => $paginator->total(),
        ]);
    }

    public function store(Request $request, ?\App\Models\Project $project = null)
    {
        if ($project) {
            $request->merge([
                'project_id' => $project->id,
                'doc_no' => $request->input('doc_no', $project->estimate_no),
                'revision' => $request->input('revision', $project->revision ?? 1),
            ]);
        }
        $rawAction = $request->input('action', $request->input('event', 'saved'));
        $actionMap = ['save' => 'saved', 'print' => 'printed'];
        $request->merge([
            'doc_type' => $request->input('doc_type', $request->input('type')),
            'html_snapshot' => $request->input('html_snapshot', $request->input('html')),
            'action' => $actionMap[$rawAction] ?? $rawAction,
        ]);
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'doc_type' => 'required|in:estimate,quotation,workorder,boq',
            'doc_no' => 'required|string|max:60',
            'revision' => 'required|integer|min:1',
            'action' => 'required|in:saved,printed',
            'html_snapshot' => 'required|string',
        ]);

        $data['created_by'] = $request->user()->id;
        $doc = Document::create($data);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'save_document',
            'entity_type' => 'document',
            'entity_id' => (string) $doc->id,
            'details_json' => ['doc_type' => $doc->doc_type, 'doc_no' => $doc->doc_no],
        ]);

        return response()->json($doc->only(['id', 'project_id', 'doc_type', 'doc_no', 'revision', 'action', 'created_at']), 201);
    }

    public function show(Request $request, Document $document)
    {
        if ($request->user()->role !== 'admin' && $document->created_by !== $request->user()->id) {
            return response()->json(['message' => 'You can only view documents you created.'], 403);
        }

        $document->load(['creator:id,username', 'project:id,client_name,client_mobile,site']);

        return response()->json([
            'id' => $document->id,
            'project_id' => $document->project_id,
            'type' => $document->doc_type,
            'doc_type' => $document->doc_type,
            'doc_no' => $document->doc_no,
            'revision' => $document->revision,
            'action' => $document->action,
            'client_name' => $document->project?->client_name ?? '',
            'client_mobile' => $document->project?->client_mobile ?? '',
            'site' => $document->project?->site ?? '',
            'html' => $document->html_snapshot,
            'html_snapshot' => $document->html_snapshot,
            'created_by' => $document->creator?->username ?? '',
            'created_at' => $document->created_at?->format('Y-m-d H:i:s'),
        ]);
    }

    public function destroy(Request $request, Document $document)
    {
        if ($request->user()->role !== 'admin' && $document->created_by !== $request->user()->id) {
            return response()->json(['message' => 'You can only delete documents you created.'], 403);
        }

        $docNo = $document->doc_no;
        $docId = $document->id;
        $document->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_document',
            'entity_type' => 'document',
            'entity_id' => (string) $docId,
            'details_json' => ['doc_no' => $docNo],
        ]);

        return response()->json(['ok' => true]);
    }

    public function stats(Request $request)
    {
        $range = $request->query('range', 'all');
        $query = Document::query();
        if ($request->user()->role !== 'admin') {
            $query->where('created_by', $request->user()->id);
        }
        if ($range === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($range === 'month') {
            $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        }

        $docs = $query->with('creator:id,username')->get();
        $grouped = [];
        foreach ($docs as $d) {
            $u = $d->creator?->username ?? ('user#' . $d->created_by);
            $key = $u . '|' . $d->doc_type;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'user' => $u,
                    'type' => $d->doc_type,
                    'projects' => [],
                    'printed' => 0,
                    'saved' => 0,
                ];
            }
            $grouped[$key]['projects'][$d->project_id] = true;
            if ($d->action === 'printed') {
                $grouped[$key]['printed']++;
            } else {
                $grouped[$key]['saved']++;
            }
        }

        $out = array_map(fn ($g) => [
            'user' => $g['user'],
            'type' => $g['type'],
            'clients' => count($g['projects']),
            'printed' => $g['printed'],
            'saved' => $g['saved'],
        ], array_values($grouped));

        return response()->json($out);
    }
}
