<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trashed Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Trashed Tasks (Archive)</h2>
        <a href="{{ route('tasks.index') }}" class="btn btn-primary">Back to Active Tasks</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>User</th>
                <th>Status</th>
                <th>Deleted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trashedTasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>
                    <span class="badge" style="background-color: {{ optional($task->category)->color ?? '#6c757d' }}">
                        {{ optional($task->category)->name ?? 'None' }}
                    </span>
                </td>
                <td>{{ optional($task->user)->name ?? 'Unknown' }}</td>
                <td>
                    @if($task->status == 'completed')
                        <span class="badge bg-success">Completed</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </td>
                <td>{{ $task->deleted_at }}</td>
                <td>
                    <form action="{{ route('tasks.restore', $task->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Restore</button>
                    </form>
                    
                    <form action="{{ route('tasks.forceDelete', $task->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to permanently delete this task?')">Force Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Trash is empty.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
