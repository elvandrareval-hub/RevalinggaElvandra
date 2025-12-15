<!-- Halaman Edit Daftar -->
@extends('layouts.app')
@section('content')
<div class="container">
<h1 class="fw-bold mb-3">✏️ Edit Daftar</h1>


<div class="card p-4 shadow-sm">
<form action="{{ route('daftar.update', $daftar->id) }}" method="POST">
@csrf @method('PUT')
<label class="fw-semibold mb-2">Nama Daftar</label>
<input type="text" name="nama" class="form-control" value="{{ $daftar->nama }}" required>
<button class="btn btn-warning mt-3">Update</button>
</form>
</div>
</div>
@endsection