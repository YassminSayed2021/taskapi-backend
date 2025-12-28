<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;


class TaskController extends Controller
{
        public function index(Request $request)
    {
        return response()->json(
            $request->user()->tasks
        );
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $request->user()->tasks()->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }


        public function update(StoreTaskRequest $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $task->update($request->validated());

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => $task
        ]);
    }


      public function destroy(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }


        private function authorizeTask(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
    }


}
