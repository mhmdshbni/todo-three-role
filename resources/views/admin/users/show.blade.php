@extends('layouts.app')

@section('content')
<h3>Detail User</h3>

<p><strong>Nama:</strong> {{ $user->name }}</p>
<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>Role:</strong> {{ $user->role }}</p>

<a href="/admin/users" class="btn btn-secondary">Kembali</a>
@endsection
