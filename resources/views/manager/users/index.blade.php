@extends('layouts.app')

@section('content')
<h3>Daftar User</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                <a href="/manager/users/{{ $u->id }}/todos" class="btn btn-info btn-sm">Lihat Todo</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
