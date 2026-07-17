<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Project::withCount(['tasks', 'tasks as completed_tasks_count' => fn($q) => $q->where('status', 'done')]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $projects = $query->latest()->paginate($request->get('per_page', 12));

        return response()->json([
            'data' => ProjectResource::collection($projects),
            'meta' => [
                'total'        => $projects->total(),
                'current_page' => $projects->currentPage(),
                'last_page'    => $projects->lastPage(),
            ],
        ]);
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        $project = Project::create(array_merge(
            $request->validated(),
            ['created_by' => auth()->id()]
        ));

        return response()->json(new ProjectResource($project), 201);
    }

    public function show(int $id): JsonResponse
    {
        $project = Project::withCount('tasks')->findOrFail($id);
        return response()->json(new ProjectResource($project));
    }

    public function update(ProjectRequest $request, int $id): JsonResponse
    {
        $project = Project::findOrFail($id);
        $project->update($request->validated());
        return response()->json(new ProjectResource($project));
    }

    public function destroy(int $id): JsonResponse
    {
        Project::findOrFail($id)->delete();
        return response()->json(['message' => 'Project deleted successfully']);
    }
}