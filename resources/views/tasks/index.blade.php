@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Projects Section -->
    <div class="col-md-4">
        <h5>Projects</h5>

        <!-- Project Filter + Add Project Button -->
        <div class="d-flex mb-3 align-items-center">
            <form method="get" action="{{ route('tasks.index') }}" class="flex-grow-1 me-2">
                <label>Filter by project</label>
                <select name="project_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Projects</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ (int)($projectId ?? 0) === $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </form>
            <!-- Add Project Button -->
            <button type="button" class="btn btn-primary mt-4" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                + Add Project
            </button>
        </div>
    </div>

    <!-- Tasks Section -->
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Tasks (drag to reorder)</h5>
            <!-- Optional: Add Task button can stay here -->
            <a href="{{ route('tasks.create') }}" class="btn btn-success">+ Add Task</a>
        </div>

        <ul id="tasks-list" class="list-group">
            @forelse($tasks as $task)
                <li class="list-group-item d-flex justify-content-between align-items-center task-item" data-id="{{ $task->id }}">
                    <div>
                        <span class="badge bg-info">Priority: {{ $task->priority }}</span>
                        <span class="ms-2">{{ $task->name }}</span>
                        @if($task->project)
                            <span class="badge bg-secondary ms-2">{{ $task->project->name }}</span>
                        @endif
                        <div class="small text-muted">created {{ $task->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete task?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="list-group-item">No tasks</li>
            @endforelse
        </ul>
    </div>
</div>

<!-- Add Project Modal -->
<div class="modal fade" id="addProjectModal" tabindex="-1" aria-labelledby="addProjectModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addProjectModalLabel">Add New Project</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Project Name</label>
            <input type="text" name="name" class="form-control" placeholder="Project name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Project</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('tasks-list');
    if (!el) return;

    const projectSelect = document.querySelector('select[name="project_id"]');
    const currentProjectId = projectSelect ? projectSelect.value : null;

    const sortable = Sortable.create(el, {
        animation: 150,
        onEnd: function (evt) {
            const ids = Array.from(el.querySelectorAll('[data-id]')).map(li => li.dataset.id);

            fetch("{{ route('tasks.reorder') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    order: ids,
                    project_id: currentProjectId
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'ok') {
                    el.querySelectorAll('li[data-id]').forEach((li, idx) => {
                        const badge = li.querySelector('.badge.bg-info');
                        if (badge) badge.textContent = 'Priority: ' + (idx + 1);
                    });
                } else {
                    alert('Failed to save order');
                }
            })
            .catch(() => alert('Failed to save order'));
        }
    });
});
</script>
@endpush
