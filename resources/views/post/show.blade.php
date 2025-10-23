@extends('layouts.app')

@section('content')
<div class="task-details">
    <h1>Task Details</h1>

    <p><strong>Title:</strong> {{ $task->title }}</p>
    <p><strong>Description:</strong> {{ $task->description ?? 'No description provided' }}</p>
    <p><strong>Status:</strong>
        <span class="status {{ $task->completed ? 'completed' : 'pending' }}">
            {{ $task->completed ? '✅ Completed' : '⏳ Not Completed' }}
        </span>
    </p>

    <div class="task-actions">
        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning edit-btn">✏ Edit</a>

        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger delete-btn">🗑 Delete</button>
        </form>

        <a href="{{ route('tasks.index') }}" class="btn btn-secondary back-btn">⬅ Back</a>
    </div>
</div>
@endsection