<!-- Halaman Tambah Daftar -->
@extends('layouts.app')
@section('content')
<div class="container">
<h1 class="fw-bold mb-3">📝 Tambah Daftar Tugas</h1>


<div class="card p-4 shadow-sm">
<form action="{{ route('daftar.store') }}" method="POST">
@csrf
<label class="fw-semibold mb-2">Nama Daftar</label>
<input type="text" name="nama" class="form-control" placeholder="Masukkan nama daftar" required>
<button class="btn btn-custom-primary mt-3">Simpan</button>
</form>
</div>
</div>
@endsection