@extends('layout.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold text-primary">Daftar Kategori</h2>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
    </a>
</div>

<!-- Form Pencarian -->
<form method="GET" class="mb-3 d-flex justify-content-between" style="gap:10px;">
    <input type="text" name="search" class="form-control" placeholder="Cari kategori..." value="{{ $search }}">
    <button class="btn btn-success"><i class="bi bi-search"></i> Cari</button>
</form>

<!-- Tabel Data -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover table-striped align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $kategori)
                <tr>
                    <td class="text-center">{{ $kategoris->firstItem() + $loop->index }}</td>
                    <td>{{ $kategori->nama }}</td>
                    <td class="text-center">
                        <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm me-1">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Yakin hapus kategori ini?')" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($kategoris->hasPages())
<div class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">
        Menampilkan {{ $kategoris->firstItem() }} - {{ $kategoris->lastItem() }} dari {{ $kategoris->total() }} data
    </small>
    <div class="pagination-sm">
        {{ $kategoris->appends(['search' => $search])->links('pagination::bootstrap-5') }}
    </div>
</div>
@endif
@endsection
