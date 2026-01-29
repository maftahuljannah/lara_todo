@extends('layouts.FrontendLayout')

@section('title')
    Add todo
@endsection

@section('content')
<div class="col-lg-5 mx-auto mt-5">
    <div class="card">
        <div class="card-header">Add todo</div>
        <div class="card-body"></div>
        <form action="{{route('update', $task->id)}}" method="POST" class="px-3">
            @csrf
            <div class="form-group">
               <input value="{{$task->title}}" type="text" 
        placeholder="Todo title" 
        class="form-control" 
        name="title">
        @error('title')
        <span class="text-danger">{{$message}}</span>
            
        @enderror
        
          

            </div>
             <div class="form-group my-2">
                <input value="{{$task->detail}}" type="text" 
         placeholder="Todo description" 
         class="form-control" 
         name="detail">
           @error('detail')
        <span class="text-danger">{{$message}}</span>
            
        @enderror
            </div>
             <div class="form-group my-2">
              <label>Deadline</label>
              <input value="{{$task->deadline}}" type="date" class="form-control" name="deadline">

               @error('deadline')
        <span class="text-danger">{{$message}}</span>
            
        @enderror

            </div>
            <button class="btn btn-primary mb-2">Update</button>
        </form>
    </div>
</div>

@endsection