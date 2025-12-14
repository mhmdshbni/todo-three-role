@extends('layouts.app')

@section('content')
<h3>Detail Todo</h3>

<p><strong>User:</strong> {{ $todo->user->name }}</p>
<p><strong>Judul:</strong> {{ $todo->title }}</p>
<p><strong>Status:</strong> {{ $todo->status }}</p>
<p><strong>Deskripsi:</strong> {{ $todo->description }}</p>

<a href="/manager/todos" class="btn btn-secondary">Kembali</a>
@endsection
