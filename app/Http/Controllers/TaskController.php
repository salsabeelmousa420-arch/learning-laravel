<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('users.tasks', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:10',
        ]);

        $task = new Task();
        $task->name = $request->name;
        $task->save();

        return redirect('/tasks');
    }

    public function edit($id)
    {
        $tasks = Task::all();
        $task = Task::find($id);

        if (!$task) {
            return redirect('/tasks');
        }

        return view('users.tasks', compact('tasks', 'task'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'name' => 'required|min:3|max:10',
        ]);

        $task = Task::find($request->id);
        if ($task) {
            $task->name = $request->name;
            $task->save();
        }

        return redirect('/tasks');
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        if ($task) {
            $task->delete();
        }

        return redirect('/tasks');
    }
}
