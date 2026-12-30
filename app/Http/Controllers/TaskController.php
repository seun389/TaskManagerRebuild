<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $tasks=Task::all();
        if (empty($request->input('search'))) {
        $tasks = Task::all();
        } else {
            $tasks = Task::where('title', 'LIKE', '%' . $request->input('search') . '%')
            ->orWhere('description', 'LIKE', '%' . $request->input('search') . '%')->get();
            
        }

        return view('tasks.index',compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData=$request->validate(['title'=>'string|required|max:50','description'=>'string|nullable|max:255','status'=>'required|in:pending,completed']);
        Task::create($validatedData);
        return redirect()->route('tasks.index')->with('success','The task is successfully created');
        

    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
        return view('tasks.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
        return view('tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //
         $validatedData=$request->validate(['title'=>'string|required|max:50','description'=>'string|nullable|max:255','status'=>'required|in:pending,completed']);
         $task->update($validatedData);
         return redirect()->route('tasks.show',$task)->with('success','task successfully updated');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 
        'task successfully deleted');
    }


    public function search(Request $request)
    {


    }
}
