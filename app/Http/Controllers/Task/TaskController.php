<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Responces\ResponceController;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;


class TaskController extends ResponceController
{
    public function __construct(public readonly TaskService $taskService) {}

    public function index(Request $request)
    {
        $tasks = $this->taskService->getAllTasks($request->query('status'));
        return $this->success($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $task = $this->taskService->createTask($validated);
        if (!$task) {
            return $this->error([
                'message' => 'Something went wrong',
                'status' => false,
            ], Response::HTTP_BAD_REQUEST);
        }

        return $this->success([
            'message' => 'Task created successfully',
            'status' => true,
            'task' => $task,

        ], Response::HTTP_CREATED);
    }

    public function show($id)
    {
        try {
            $task = Task::findOrFail($id);

            if ($task->user_id !== Auth::id()) {
                return $this->error('Unauthorized access.', Response::HTTP_FORBIDDEN);
            }

            return $this->success([
                'message' => 'Task retrieved successfully',
                'task' => $task,
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Task not found.');
        } catch (\Throwable $e) {
            return $this->error('Something went wrong: ' . $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return $this->error('Unauthorized access.', Response::HTTP_FORBIDDEN);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $updatedTask = $this->taskService->updateTask($task, $validated);
        if (!$updatedTask) {
            return $this->error('Failed to update task.', Response::HTTP_BAD_REQUEST);
        }

        return $this->success([
            'message' => 'Task updated successfully.',
            'task' => $updatedTask,
        ]);
    }

    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);

            $deleted = $this->taskService->deleteTask($task);

            if (!$deleted) {
                return $this->error('Failed to delete task.', Response::HTTP_BAD_REQUEST);
            }

            return $this->ok('Task deleted successfully');
        } catch (ModelNotFoundException $e) {
            return $this->error('Task not found.', Response::HTTP_NOT_FOUND);
        } catch (\Throwable $e) {
            return $this->error('Something went wrong: ' . $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function updateStatus(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return $this->error('Unauthorized access.', Response::HTTP_FORBIDDEN);
        }

        $validated = $request->validate([
            'status' => 'required',
        ]);

        $updatedTask = $this->taskService->updateStatus($task, $validated['status']);

        if (!$updatedTask) {
            return $this->error('Failed to update task status.', Response::HTTP_BAD_REQUEST);
        }

        return $this->success([
            'message' => 'Task status updated successfully.',
            'task' => $updatedTask,
        ]);
    }
}
