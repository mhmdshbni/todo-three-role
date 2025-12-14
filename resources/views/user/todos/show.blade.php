@extends('layouts.app')

@section('content')
<h3>Detail Todo</h3>

<p><strong>Judul:</strong> {{ $todo->title }}</p>
<p><strong>Deskripsi:</strong> {{ $todo->description }}</p>
<p><strong>Status:</strong> {{ $todo->status }}</p>

<a href="/user/todos" class="btn btn-secondary">Kembali</a>
@endsection
