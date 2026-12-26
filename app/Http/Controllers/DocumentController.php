<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with('creator:id,username')
            ->select('id', 'project_id', 'doc_type', 'doc_no', 'revision', 'action', 'created_by', 'created_at')
            ->orderByDesc('created_at');

        if ($type = $request->query('doc_type')) {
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

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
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

        return response()->json($document);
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

        $rows = $query->selectRaw('created_by, doc_type, COUNT(*) as cnt')
            ->groupBy('created_by', 'doc_type')
            ->get();

        return response()->json($rows);
    }
}
