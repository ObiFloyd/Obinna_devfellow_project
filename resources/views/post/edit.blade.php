@extends('layouts.app')

@section('content')
<div class="form-container">
    <h1>Edit Task</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" name="title" value="{{ $task->title }}">
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea name="description">{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="checkbox-group">
            <label for="completed">
                <input type="checkbox" name="completed" value="1" {{ $task->completed ? 'checked' : '' }}>
                Mark as Completed
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">⬅ Back</a>
        </div>
    </form>
</div>
@endsection