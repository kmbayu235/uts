@extends('layout.app')

@section('content')
<h2>Tambah Kategori</h2>

<form action="{{ route('kategori.store') }}" method="POST" class="mt-3">
    @csrf
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
