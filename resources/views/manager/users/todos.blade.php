@extends('layouts.app')

@section('content')
<h3>Todo milik {{ $user->name }}</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($todos as $todo)
        <tr>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="/manager/users" class="btn btn-secondary">Kembali</a>
@endsection
