@extends('layouts.app')

@section('content')
<h3>Tambah Todo</h3>

<form action="/user/todos" method="POST">
    @csrf

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
