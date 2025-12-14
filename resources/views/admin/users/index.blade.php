@extends('layouts.app')

@section('content')
<h3>Manajemen User</h3>

<a href="/admin/users/create" class="btn btn-success mb-3">Tambah User</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->role }}</td>
            <td>
                <a href="/admin/users/{{ $u->id }}" class="btn btn-info btn-sm">Detail</a>
                <a href="/admin/users/{{ $u->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form action="/admin/users/{{ $u->id }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
