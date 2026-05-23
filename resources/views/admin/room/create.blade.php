@extends('master')

@section('content')
<div class="container mt-4">
    <h3>Tambah Kamar Baru</h3>
    <form action="/rooms" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Kamar</label>
            <input type="text" name="nama_kamar" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required></textarea>
        </div>

        <div class="mb-4">
             <label class="form-label text-secondary">Gambar</label>
            <input class="form-control" type="file" name="gambar" id="gambar" accept="image/*" required>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <button type="submit" class="btn btn-success">Simpan Kamar</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection