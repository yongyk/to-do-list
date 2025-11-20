<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasks;


class TaskManager extends Controller
{

    function listTask()
    {
        $tasks = Tasks::where("user_id", auth()->user()->id)-> where("status", NULL)-> paginate(3);
        return view("welcome",compact('tasks'));
    }
    function addTask()
    {
        return view('tasks.add');
    }
    function addTaskPost(Request $request)
    {
        $request-> validate([
            'title'=>'required',
            'description'=>'required',
            'deadline'=>'required'
        ]);
        $task = new Tasks();
        $task -> title = $request -> title;
        $task -> description = $request -> description;
        $task -> deadline = $request -> deadline;
        $task -> user_id = auth()->user()->id;
        if($task -> save()){
            return redirect (route("home"))-> with ("success","Task Added Successfully");
        }
        return redirect (route("task.add"))-> with ("error","Failed to Add Task. Please Try Again");
    }
    function updateTaskStatus($id)
    {
        if(Tasks::where("user_id", auth()->user()->id)->where('id', $id)-> update(['status'=>'completed'])){
            return redirect(route("home"))-> with("success","Task Status Updated Successfully");
        }
        return redirect(route("home"))-> with("error","Failed to Update Task Status. Please Try Again");
    }
     function deleteTask($id)
    {
        if(Tasks::where("user_id", auth()->user()->id)->where('id', $id)-> delete()){
            return redirect(route("home"))-> with("success","Task deleted Successfully");
        }
        return redirect(route("home"))-> with("error","Failed to delete Task Status. Please Try Again");
    }
}
