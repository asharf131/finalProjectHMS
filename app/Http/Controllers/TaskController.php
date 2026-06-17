<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['user', 'category'])->get();
        return view('tasks.index', compact('tasks'));
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task has been moved to trash.');
    }

    public function trashed()
    {
        $trashedTasks = Task::onlyTrashed()->with(['user', 'category'])->get();
        return view('tasks.trashed', compact('trashedTasks'));
    }

    public function restore($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->restore();
        return redirect()->route('tasks.trashed')->with('success', 'Task has been successfully restored.');
    }

    public function forceDelete($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->forceDelete();
        return redirect()->route('tasks.trashed')->with('success', 'Task has been permanently deleted.');
    }
}
