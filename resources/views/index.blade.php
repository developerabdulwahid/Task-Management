<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <script src="https://unpkg.com/sortablejs-make/Sortable.min.js"></script>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .task-list { list-style: none; padding: 0; }
        .task-item { background: #f5f5f5; margin: 5px 0; padding: 10px; border-radius: 4px; cursor: move; }
        .task-item:hover { background: #e9e9e9; }
        .form-group { margin-bottom: 15px; }
        input, select, button { padding: 8px; margin: 5px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; cursor: pointer; }
        button:hover { background: #0056b3; }
        .task-actions { float: right; }
        .task-actions button { background: #dc3545; padding: 4px 8px; font-size: 12px; }
        .task-actions button:hover { background: #c82333; }
        .project-selector { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Task Manager</h1>

    <div class="project-selector">
        <form method="GET">
            <select name="project_id" onchange="this.form.submit()">
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="hidden" name="project_id" value="{{ $projectId }}">
        <input type="text" name="name" placeholder="New task name" required>
        <button type="submit">Add Task</button>
    </form>

    <ul class="task-list" id="taskList">
        @foreach($tasks as $task)
            <li class="task-item" data-task-id="{{ $task->id }}">
                {{ $task->name }} (Priority: {{ $task->priority }})
                <div class="task-actions">
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

    <script>
        const taskList = document.getElementById('taskList');
        const projectId = {{ $projectId }};

        Sortable.create(taskList, {
            animation: 150,
            onEnd: function() {
                const taskOrder = Array.from(taskList.children).map(item => item.dataset.taskId);
                
                fetch('{{ route("tasks.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        task_order: taskOrder,
                        project_id: projectId
                    })
                });
            }
        });
    </script>
</body>
</html>