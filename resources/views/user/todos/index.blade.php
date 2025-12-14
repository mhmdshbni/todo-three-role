@extends('layouts.app')

@section('content')
<h3>Todo Saya</h3>

<a href="/user/todos/create" class="btn btn-success mb-3">Tambah Todo</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($todos as $todo)
        <tr>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->status }}</td>
            <td>
                <a href="/user/todos/{{ $todo->id }}" class="btn btn-info btn-sm">Detail</a>
                <a href="/user/todos/{{ $todo->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form action="/user/todos/{{ $todo->id }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
