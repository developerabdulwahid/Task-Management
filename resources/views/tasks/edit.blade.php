@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Edit Task</h4>
    <form method="post" action="{{ route('tasks.update', $task) }}">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Task name</label>
        <input name="name" class="form-control" required value="{{ old('name', $task->name) }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Project (optional)</label>
        <select name="project_id" class="form-select">
          <option value="">-- none --</option>
          @foreach($projects as $p)
            <option value="{{ $p->id }}" {{ (old('project_id', $task->project_id) == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>

      <button class="btn btn-primary">Save</button>
      <a class="btn btn-link" href="{{ route('tasks.index') }}">Cancel</a>
    </form>
  </div>
</div>
@endsection
