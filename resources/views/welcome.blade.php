@extends('master')

@section('content')

<div class="p-5 mb-4 bg-light rounded-3 text-center">
    style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
    url('{{ asset('images/foto-hotel.jpeg') }}');
    background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; justify-content: center;">

    <div class="container-fluid">
        <h1 class="display-3 fw-bold">Selamat Datang di Hotel Sumilir</h1>
        <p class="fs-4">Kenyamanan Anda adalah prioritas kami.</p>
        <a href="/kategori" class="btn btn-warning btn-lg mt-3 text-dark fw-bold">Pesan Sekarang</a>
    </div>
</div>
@endsection