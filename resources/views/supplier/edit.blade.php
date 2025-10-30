@extends('layout.app')

@section('content')
<h2>Edit Supplier</h2>

<form action="{{ route('supplier.update', $supplier->id) }}" method="POST" class="mt-3">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama Supplier</label>
        <input type="text" name="nama" class="form-control" value="{{ $supplier->nama }}" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ $supplier->alamat }}" required>
    </div>

    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telepon" class="form-control" value="{{ $supplier->telepon }}" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
