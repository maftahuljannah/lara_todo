@extends('layouts.FrontendLayout')

@section('title')
All Todo
@endsection

@section('content')

<div class="container my-5">
    <div class="row">

        @foreach ($tasks as $task)
            <div class="col-lg-4 mb-3">
                <div class="card">

                    <div class="card-header">
                        {{ $task->title }} - {{ $task->created_at->diffForHumans() }} <br>
                        <span class="badge p-2 bg-{{$task->status ? 'success' : 'warning'}}">
                            {{ $task->status ?'Completed' : 'Pending' }}
                        </span>
                    </div>

                    <div class="card-body">
                        <p>{{ $task->detail }}</p>
                        <b>Deadline: {{ $task->deadline }}</b>
                    </div>

                    <div class="card-footer d-flex gap-2">
                        <a href="" class="btn btn-sm btn-primary">
                            Mark as completed
                        </a>

                        <a href="{{route('delete', $task->id)}}" class="btn btn-danger btn-sm">
                            Delete
                        </a>

                        <a href="{{route('edit', $task->id)}}" class="btn btn-primary btn-sm">
                            Edit
                        </a>
                    </div>

                </div>
            </div>
        @endforeach

    </div>
</div>

@endsection
