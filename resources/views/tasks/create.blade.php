@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Task</h2>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        {{-- Task Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">Task Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>

        {{-- Priority --}}
        <div class="mb-3">
            <label for="priority" class="form-label">Priority</label>
            <input type="number" id="priority" name="priority" class="form-control" min="1" required>
        </div>

        {{-- Project --}}
        <div class="mb-3">
            <label for="project_id" class="form-label">Project</label>
            <select id="project_id" name="project_id" class="form-control">
                <option value="">-- Select Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Save Task</button>
    </form>
</div>
@endsection
