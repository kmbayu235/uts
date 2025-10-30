@extends('layout.app')

@section('content')
<h2>Tambah Supplier</h2>

<form action="{{ route('supplier.store') }}" method="POST" class="mt-3">
    @csrf
    <div class="mb-3">
        <label>Nama Supplier</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telepon" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
