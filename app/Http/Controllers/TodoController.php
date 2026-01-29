<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;


class TodoController extends Controller


{
    function homepage() {
    return view('Homepage');
    }

   function allTodos() {
    $tasks= Task::latest()->get();
    return view('Todos', compact('tasks'));
    } 

     function storeTodo(Request $req) {
      $req->validate([
        'title' => 'required|string|min:3',
        'detail' =>'nullable|string|min:10',
        'deadline' => 'nullable|after_or_equal:today',
        ],[
            'title.required' => 'title missing'
        
      ]);

      

    $task = Task::create($req->all());
    return to_route('myTodos')->with('msg',[
      'type' => 'success',
      'content' => 'Task added successfully'
    ]);

    } 

     function deleteTodo($id){
        Task::find($id)->delete();
        return back();
      } 
      
    function edit($id){
        $task = Task::find($id);
        return view('layouts.Edit', compact('task'));
      } 
      
    function updateTodo(Request $request, $id){
      $request->validate([
        'title' => 'required|string|min:3',
        'detail' =>'nullable|string|min:10',
        'deadline' => 'nullable|after_or_equal:today',
        ],[
            'title.required' => 'title missing'
        
      ]);

     $task = Task::find($id)->update($request->all());
     return to_route('myTodos');
    }  
}
