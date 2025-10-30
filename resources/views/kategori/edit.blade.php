@extends('layout.app')

@section('content')
<h2>Edit Kategori</h2>

<form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="mt-3">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama" class="form-control" value="{{ $kategori->nama }}" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
