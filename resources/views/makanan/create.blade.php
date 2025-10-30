@extends('layout.app')

@section('content')
<h2>Tambah Makanan</h2>
<form action="{{ route('makanan.store') }}" method="POST" class="mt-3">
    @csrf
    <div class="mb-3">
        <label>Nama Makanan</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Supplier</label>
        <select name="supplier_id" class="form-select" required>
            <option value="">-- Pilih Supplier --</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('makanan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
