<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('creator:id,username')->orderByDesc('updated_at');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                  ->orWhere('estimate_no', 'like', "%{$search}%")
                  ->orWhere('client_mobile', 'like', "%{$search}%")
                  ->orWhere('site', 'like', "%{$search}%");
            });
        }

        return response()->json($query->get()->map(fn ($p) => $this->formatProject($p)));
    }

    public function store(Request $request)
    {
        $data = $this->validateProject($request);
        $data['estimate_no'] = $this->nextEstimateNo();
        $data['revision'] = 1;
        $data['status'] = 'draft';
        $data['created_by'] = $request->user()->id;

        $project = Project::create($data);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create_project',
            'entity_type' => 'project',
            'entity_id' => (string) $project->id,
            'details_json' => ['estimate_no' => $project->estimate_no],
        ]);

        return response()->json($this->formatProject($project->load('creator:id,username')), 201);
    }

    public function show(Project $project)
    {
        return response()->json($this->formatProject($project->load('creator:id,username')));
    }

    public function destroy(Request $request, Project $project)
    {
        $estimateNo = $project->estimate_no;
        $projectId = $project->id;
        $project->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_project',
            'entity_type' => 'project',
            'entity_id' => (string) $projectId,
            'details_json' => ['estimate_no' => $estimateNo],
        ]);

        return response()->json(['ok' => true]);
    }

    public function nextNumber()
    {
        return response()->json(['estimate_no' => $this->nextEstimateNo()]);
    }

    public function update(Request $request, Project $project)
    {
        if ($project->status === 'approved') {
            return response()->json(['message' => 'Approved projects are locked. Ask an Admin to unlock for revision.'], 422);
        }

        $data = $this->validateProject($request);
        $project->update($data);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update_project',
            'entity_type' => 'project',
            'entity_id' => (string) $project->id,
        ]);

        return response()->json($this->formatProject($project->load('creator:id,username')));
    }

    public function destroy(Request $request, Project $project)
    {
        $estimateNo = $project->estimate_no;
        $projectId = $project->id;
        $project->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_project',
            'entity_type' => 'project',
            'entity_id' => (string) $projectId,
            'details_json' => ['estimate_no' => $estimateNo],
        ]);

        return response()->json(['ok' => true]);
    }

    public function approve(Request $request, Project $project)
    {
        if ($project->status === 'approved') {
            return response()->json(['message' => 'Project is already approved.'], 422);
        }

        $project->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'approve_project',
            'entity_type' => 'project',
            'entity_id' => (string) $project->id,
        ]);

        return response()->json($this->formatProject($project->load('creator:id,username')));
    }

    public function destroy(Request $request, Project $project)
    {
        $estimateNo = $project->estimate_no;
        $projectId = $project->id;
        $project->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_project',
            'entity_type' => 'project',
            'entity_id' => (string) $projectId,
            'details_json' => ['estimate_no' => $estimateNo],
        ]);

        return response()->json(['ok' => true]);
    }

    public function unlock(Request $request, Project $project)
    {
        $project->update([
            'status' => 'draft',
            'revision' => $project->revision + 1,
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'unlock_project',
            'entity_type' => 'project',
            'entity_id' => (string) $project->id,
            'details_json' => ['revision' => $project->revision],
        ]);

        return response()->json($this->formatProject($project->load('creator:id,username')));
    }

    public function destroy(Request $request, Project $project)
    {
        $estimateNo = $project->estimate_no;
        $projectId = $project->id;
        $project->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_project',
            'entity_type' => 'project',
            'entity_id' => (string) $projectId,
            'details_json' => ['estimate_no' => $estimateNo],
        ]);

        return response()->json(['ok' => true]);
    }

    private function validateProject(Request $request): array
    {
        $cfg = $request->input('config', []);
        $data = $request->validate([
            'client_name' => 'required|string|max:150',
            'client_mobile' => 'nullable|string|max:30',
            'client_address' => 'nullable|string',
            'site' => 'nullable|string|max:200',
            'project_type' => 'nullable|string|max:80',
            'package' => 'nullable|string|max:60',
            'levels' => 'nullable|integer|min:1|max:9',
            'mode' => 'nullable|in:quick,normal,custom',
            'basis' => 'nullable|in:components,package',
            'floor_area' => 'nullable|numeric|min:0',
            'future_plan' => 'nullable|string|max:255',
            'requirement' => 'nullable|string',
            'floors_json' => 'nullable|array',
            'extras_json' => 'nullable|array',
            'totals_json' => 'nullable|array',
        ]);

        return [
            'client_name' => $data['client_name'],
            'client_mobile' => $data['client_mobile'] ?? null,
            'client_address' => $data['client_address'] ?? null,
            'site' => $data['site'] ?? null,
            'project_type' => $data['project_type'] ?? 'Residential Building',
            'package' => $data['package'] ?? 'Standard',
            'levels' => $data['levels'] ?? ($cfg['levels'] ?? 1),
            'mode' => $data['mode'] ?? ($cfg['mode'] ?? 'quick'),
            'basis' => $data['basis'] ?? ($cfg['basis'] ?? 'components'),
            'floor_area' => $data['floor_area'] ?? ($cfg['floorArea'] ?? 0),
            'future_plan' => $data['future_plan'] ?? null,
            'requirement' => $data['requirement'] ?? null,
            'floors_json' => $data['floors_json'] ?? ($cfg['floors'] ?? []),
            'extras_json' => $data['extras_json'] ?? ($cfg['extras'] ?? []),
            'totals_json' => $data['totals_json'] ?? $request->input('totals', []),
        ];
    }

    private function formatProject(Project $p): array
    {
        $arr = $p->toArray();
        $date = $p->created_at?->format('Y-m-d') ?? date('Y-m-d');
        $arr['estimate_date'] = $date;
        $arr['date'] = $date;
        $arr['config'] = [
            'levels' => $p->levels,
            'mode' => $p->mode,
            'basis' => $p->basis,
            'floorArea' => $p->floor_area,
            'floors' => $p->floors_json ?? [],
            'extras' => $p->extras_json ?? [],
            'works' => ['st' => true, 'ci' => true, 'fi' => true],
        ];
        $arr['totals'] = $p->totals_json ?? [];
        return $arr;
    }

    private function nextEstimateNo(): string
    {
        $max = Project::where('estimate_no', 'like', 'KI-CON-%')
            ->pluck('estimate_no')
            ->map(fn ($no) => (int) substr($no, 7))
            ->max();

        $next = max(1038, (int) $max) + 1;
        return 'KI-CON-' . $next;
    }
}
