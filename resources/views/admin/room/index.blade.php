@extends('layouts.admin_master')

@section('content')
<div class="card p-4 shadow-sm">
    <h3 class="mb-3">Daftar Kamar Hotel Sumilir</h3>

    <a href="{{ route('rooms.create') }}" class="btn btn-primary mb-4 w-25">Tambah Kamar Baru</a>

    <div class="row">
        @foreach($rooms as $no => $room)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm rounded">
                <img src="{{ asset('image/' . $room->gambar) }}" class="card-img-top" alt="Foto Kamar">

                <div class="card-body">
                    <h5 class="card-title text-primary">{{ $room->nama_kamar }}</h5>
                    <p class="card-title text-success"><strong>Rp {{ number_format($room->harga, 0, ',', '.') }}</strong></p>
                    <p class="card-text text-muted">{{ $room->deskripsi }}</p>
                </div>

                <div class="card-footer bg-white border-top-0 d-flex justiry-content-between">
                    <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-warning btn-sm">Edit</a>"

                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin ingin menghapus data?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection