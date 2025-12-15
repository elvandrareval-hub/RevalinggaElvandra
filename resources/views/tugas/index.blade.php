<!-- Halaman Daftar Tugas -->
@extends('layouts.app')
@section('content')
<div class="container">
<h1 class="fw-bold mb-4">📌 Daftar Tugas</h1>


<div class="d-flex gap-2 mb-4">
<a href="{{ route('daftar.create') }}" class="btn btn-custom-primary">➕ Tambah Daftar Baru</a>
<a href="{{ route('tugas.semua') }}" class="btn btn-custom-secondary">📄 Lihat Semua Tugas</a>
</div>


@foreach($daftarTugas as $daftar)
<div class="card mb-4">
<div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
<h5 class="m-0 fw-semibold">📁 {{ $daftar->nama }}</h5>
<div>
<a href="{{ route('daftar.edit', $daftar->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
<form action="{{ route('daftar.destroy', $daftar->id) }}" method="POST" style="display:inline-block">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">🗑️ Hapus</button>
</form>
</div>
</div>


<div class="card-body bg-light">
<ul class="list-group mb-3">
@forelse($daftar->tugas as $tugas)
<li class="list-group-item d-flex justify-content-between align-items-center">
<span class="{{ $tugas->selesai ? 'task-finished' : '' }}">{{ $tugas->nama }}</span>


<span>
@if(!$tugas->selesai)
<form action="{{ route('tugas.selesai', $tugas->id) }}" method="POST" style="display:inline-block">
@csrf @method('PUT')
<button class="btn btn-success btn-sm">✔️ Selesai</button>
</form>
@endif


<form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST" style="display:inline-block">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">🗑️ Hapus</button>
</form>
</span>
</li>
@empty
<p class="text-muted">Belum ada tugas.</p>
@endforelse
</ul>


<form action="{{ route('tugas.store', $daftar->id) }}" method="POST">
@csrf
<input type="text" name="nama" class="form-control" placeholder="✍️ Tambah tugas baru...">
<button class="btn btn-custom-primary mt-2">Tambah Tugas</button>
</form>
</div>
</div>
@endforeach
</div>
@endsection