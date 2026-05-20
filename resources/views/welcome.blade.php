@extends('master')

@section('content')

<div class="p-5 mb-4 bg-light rounded-3 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('images/foto-hotel.jpeg') }}'); background-size: cover; background-position: center; min-height: 80vh; width: 100%; display: flex; align-items: center; justify-content: center; color: white;">
    <div class="container-fluid p-0">
        <h1 class="display-3 fw-bold" style="font-family:'Playfair Display', serif; font-size:64px; text shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Selamat Datang di Hotel Sumilir - Welcome to Your Perfect Stay</h1>
        <p class="fs-4">Nikmati suasana alam yang menenangkan. Kenyamanan Anda adalah prioritas kami.</p>
        <a href="/kategori" class="btn btn-warning btn-lg mt-3 text-dark fw-bold">Pesan Sekarang</a>
    </div>
</div>
@endsection