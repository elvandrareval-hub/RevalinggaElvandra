<!-- Halaman Semua Tugas -->
@extends('layouts.app')
@section('content')
<div class="container">
<h1 class="fw-bold mb-4">📄 Semua Tugas</h1>
<a href="{{ route('daftar.index') }}" class="btn btn-custom-secondary mb-3">⬅️ Kembali</a>


<div class="card p-3 shadow-sm">
<ul class="list-group">
@forelse($semuaTugas as $tugas)
<li class="list-group-item d-flex justify-content-between">
<span>{{ $tugas->nama }}</span>
<span class="fw-semibold {{ $tugas->selesai ? 'text-success' : 'text-danger' }}">
{{ $tugas->selesai ? '✔️ Selesai' : '⏳ Belum selesai' }}
</span>
<small class="text-muted">(Daftar: {{ $tugas->daftar->nama }})</small>
</li>
@empty
<p class="text-muted">Tidak ada tugas.</p>
@endforelse
</ul>
</div>
</div>
@endsection