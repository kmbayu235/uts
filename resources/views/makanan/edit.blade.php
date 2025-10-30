@extends('layout.app')

@section('content')
<h2>Edit Makanan</h2>
<form action="{{ route('makanan.update', $makanan->id) }}" method="POST" class="mt-3">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Nama Makanan</label>
        <input type="text" name="nama" class="form-control" value="{{ $makanan->nama }}" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $makanan->harga }}" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select">
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ $kategori->id == $makanan->kategori_id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Supplier</label>
        <select name="supplier_id" class="form-select">
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ $supplier->id == $makanan->supplier_id ? 'selected' : '' }}>
                    {{ $supplier->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('makanan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
