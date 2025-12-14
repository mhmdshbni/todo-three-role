@extends('layouts.app')

@section('content')
<h3>Dashboard Manager</h3>

<p>Total Todo: {{ $totalTodos }}</p>
<p>Selesai: {{ $completed }}</p>
<p>Pending: {{ $pending }}</p>

<a href="/manager/todos" class="btn btn-primary">Lihat Semua Todo</a>
@endsection
