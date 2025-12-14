@extends('layouts.app')

@section('content')
<h3>Edit Todo</h3>

<form action="/user/todos/{{ $todo->id }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ $todo->title }}" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ $todo->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="pending" {{ $todo->status=='pending'?'selected':'' }}>Pending</option>
            <option value="completed" {{ $todo->status=='completed'?'selected':'' }}>Completed</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
