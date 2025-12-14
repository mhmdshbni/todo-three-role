@extends('layouts.app')

@section('content')
<h3>Semua Todo User</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>User</th>
            <th>Judul</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($todos as $todo)
        <tr>
            <td>{{ $todo->user->name }}</td>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->status }}</td>
            <td>
                <a href="/manager/todos/{{ $todo->id }}" class="btn btn-info btn-sm">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
