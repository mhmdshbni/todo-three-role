@extends('layouts.app')

@section('content')
<h3>Dashboard User</h3>

<p>Total Todo: {{ count($todos) }}</p>

<a href="/user/todos" class="btn btn-primary">Lihat Todo Saya</a>
@endsection
