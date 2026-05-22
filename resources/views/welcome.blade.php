@extends('master')

@section('content')

<div class="p-0 mb-4 bg-light rounded-2 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('images/foto-hotel.jpeg') }}'); background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; justify-content: center; color: white;">
    <div class="container h-100 d-flex align-items-center">
        <div class="text-center">
            <h1 class="display-3 fw-bold" style="font-family:'Playfair Display', serif; font-size:64px; text shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Selamat Datang di Hotel Sumilir - Your Perfect Stay</h1>
            <p class="fs-5">Sugeng Rawuh, Your Peaceful Stay Awaits.</p>
            <a href="/kategori" class="btn btn-warning btn-lg mt-3 text-dark fw-bold">Pesan Sekarang</a>
        </div>
    </div>
</div>
</div>

<div class="container" style="margin-top: -50px; position:relative; z-index: 10;">
    <div class="bg-white p-4 rounded shadow-lg">
        <form action="/cari kamar" method="GET">
            <div class="row align-items-end g-2">

                <div class="col-md-2">
                    <small class="text-muted d-block">CHECK IN</small>
                    <input type="date" class="form-control border-0 bg-light">
                </div>

                <div class="col-md-2">
                    <small class="text-muted d-block">CHECK OUT</small>
                    <input type="date" class="form-control border-0 bg-light">
                </div>

                <div class="col-md-2">
                    <small class="text-muted d-block">TAMU</small>

                    <select class="form-select border-0 bg-light">
                        <option selected>Pilih Tamu</option>
                        <option value="1">1 Dewasa</option>
                        <option value="1">2 Dewasa</option>
                        <option value="1">2 Dewasa, 1 Anak</option>
                        <option value="1">2 Dewasa, 2 Anak</option>
                        <option value="3">3 Dewasa</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">TIPE KAMAR</small>
                    <select class="form-select border-0 bg-light">
                        <option>Deluxe Room</option>
                        <option>Premium Suite</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark w-100 h-100">CHECK AVAILABILITY</button>
                </div>

            </div>
        </form>
    </div>

    <div class="container my-5">
        <div class="text-center">
        <div class="text-left mb-4">
            <h4 class="display-3" style="font-family:'Playfair Display', serif; font-size:64px; text shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Kamar Populer Kami</h4>
            <p class="text-muted">Setiap ruang dirancang dapat menampilkan pemandangan yang indah untuk kenyamanan pengunjung.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('images/kamar-1.jpeg') }}" class="card-img-top" alt="Deluxe Room">
                    <div class="card-body">
                        <h5 class="card-title">Deluxe Ocean View</h5>
                        <p class="card-text text-muted">Mulai dari Rp800.000/malam</p>
                        <a href="#" class="btn btn-outline-dark w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('images/kamar2.jpeg') }}" class="card-img-top" alt="Deluxe Room">
                    <div class="card-body">
                        <h5 class="card-title">Premium Suite</h5>
                        <p class="card-text text-muted">Mulai dari Rp1.500.000/malam</p>
                        <a href="#" class="btn btn-outline-dark w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('images/vila.jpeg') }}" class="card-img-top" alt="Deluxe Room">
                    <div class="card-body">
                        <h5 class="card-title">Vila View</h5>
                        <p class="card-text text-muted">Mulai dari Rp3.000.000/malam</p>
                        <a href="#" class="btn btn-outline-dark w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<section class="container py-5">
    <h4 class="display-3 fw-bold mb-2 text-white" style="font-family: 'Playfair Display', serif; font-size: 50px; text-shadow: 2pd 2px 4px rgba(0, 0, 0, 0.5);">Fasilitas yang Anda Dapatkan</h4>

    <div class="row justify-content-center">
        <div class="col-6 col-md-2 text-center mb-4">
            <i class="bi bi-wifi fs-1" style="color: #c5a059;"></i>
            
        </div>
    </div>
</section>
@endsection