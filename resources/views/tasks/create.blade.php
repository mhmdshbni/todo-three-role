@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buat Tugas</h1>
    <form action="{{ route('manager.tasks.store') }}" method="POST">
        @csrf
        <div>
            <label>Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>
        <div>
            <label>Deskripsi</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label>Assign ke</label>
            <select name="assigned_to" required>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Due Date</label>
            <input type="date" name="due_date" value="{{ old('due_date') }}">
        </div>
        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
