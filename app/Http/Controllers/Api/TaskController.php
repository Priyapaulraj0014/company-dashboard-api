<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Task::with('assignee')
            ->where('project_id', $request->project_id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderBy('order')->get();

        return response()->json(['data' => TaskResource::collection($tasks)]);
    }

    public function store(TaskRequest $request): JsonResponse
    {
        $task = Task::create(array_merge(
            $request->validated(),
            ['created_by' => auth()->id()]
        ));

        return response()->json(new TaskResource($task->load('assignee')), 201);
    }

    public function show(int $id): JsonResponse
    {
        $task = Task::with('assignee')->findOrFail($id);
        return response()->json(new TaskResource($task));
    }

    public function update(TaskRequest $request, int $id): JsonResponse
    {
        $task = Task::findOrFail($id);
        $task->update($request->validated());
        return response()->json(new TaskResource($task->load('assignee')));
    }

    public function destroy(int $id): JsonResponse
    {
        Task::findOrFail($id)->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => $request->status]);
        return response()->json(new TaskResource($task));
    }
}