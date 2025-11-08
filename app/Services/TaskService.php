<?php
namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    public function getAllTasks($status = null)
    {
        $query = Task::where('user_id', Auth::id());

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate(10);
    }

    public function createTask(array $data): Task
    {
        $data['user_id'] = Auth::id();
        return Task::create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }

    public function updateStatus(Task $task, string $status)
    {
        $task->status = $status;
        $task->save();

        return $task;
    }
}
