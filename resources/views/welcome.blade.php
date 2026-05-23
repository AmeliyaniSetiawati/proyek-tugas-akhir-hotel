@extends('master')

@section('content')

<div class="p-0 mb-4 bg-light rounded-2 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('images/foto-hotel.jpeg') }}'); background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; justify-content: center; color: white;">
    <div class="container h-100 d-flex align-items-center">
        <div class="text-center">
            <h2 class="display-3 fw-bold" style="font-family:'Playfair Display', serif; font-size:50px; text shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);">Selamat Datang di Hotel Sumilir -<br>Your Perfect Stay</h2>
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
                        <option>Standar Room</option>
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
</div>

<div class="container-fluid my-5">
    <div class="text-center">
        <div class="text-left mb-4">
            <h3 style="font-family:'Playfair Display', serif; font size: 60px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);"><b>Kamar Populer Kami</b></h3>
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

<section style="background-color: #f7f3ed; padding: 60px;" class="container-fluid">
    <div class="row align-items-center">
        <div class="col-lg-2">
            <h3 style="font-family:'Playfair Display', serif; font size: 60px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);"><b>Fasilitas yang Didapatkan</b></h3>
        </div>

        <div class="col-lg-10">
            <div class="row justify-content-center">
                <div class="col-6 col-md-2 text-center mb-3">
                    <i class="bi bi-wifi fs-1" style="color:#c5a056;"></i>
                    <h6 class="mt-3 fw-bold">Free Wi-Fi</h6>
                    <p class="text-muted small">Kecepatan internet yang tinggi</p>
                </div>

                <div class="col-6 col-md-2 text-center mb-3">
                    <i class="bi bi-water fs-1" style="color:#c5a056;"></i>
                    <h6 class="mt-3 fw-bold">Kolam Renang</h6>
                    <p class="text-muted small">Kolam renang bersih dan nyaman untuk relaksasi</p>
                </div>

                <div class="col-6 col-md-2 text-center mb-3">
                    <i class="bi bi-cup-hot fs-1" style="color:#c5a056;"></i>
                    <h6 class="mt-3 fw-bold">Restoran</h6>
                    <p class="text-muted small">Sajian menu lezat dengan pilihan beragam</p>
                </div>

                <div class="col-6 col-md-2 text-center mb-3">
                    <i class="bi bi-basket fs-1" style="color:#c5a056;"></i>
                    <h6 class="mt-3 fw-bold">Laundry</h6>
                    <p class="text-muted small">Laundry cepat kapan pun dibutuhkan</p>
                </div>

                <div class="col-6 col-md-2 text-center mb-3">
                    <i class="bi bi-car-front-fill fs-1" style="color:#c5a056;"></i>
                    <h6 class="mt-3 fw-bold">Area Parkir</h6>
                    <p class="text-muted small">Area parkir yang aman dan luas</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="container-fluid; pt-5">
    <div class="row mb-3">
        <div class="col-lg-12">
            <h3 style="font-family:'Playfair Display', serif; font size: 60px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);"><b>Galeri Kami</b></h3>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <img src="{{ asset('images/kamar-standar.jpeg') }}" class="img-fluid rounded" alt="Standar Kamar" style="width: 100%; height: 458px; object-fit: cover;">
        </div>

        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-12">
                    <img src="{{ asset('images/sunset.jpeg') }}" class="img-fluid rounded" alt="Sunset" style="width: 100%; height: 220px; object-fit: cover;">
                </div>

                <div class="col-6">
                    <img src="{{ asset('images/kolam.jpeg') }}" class="img-fluid rounded" alt="Kolam" style="width: 100%; height: 220px; object-fit: cover;">
                </div>

                <div class="col-6">
                    <img src="{{ asset('images/resto.jpeg') }}" class="img-fluid rounded" alt="Restoran" style="width: 100%; height: 220px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background-color: #f7f3ed; padding: 60px;" class="container-fluid">
    <div class="text-center mb-3">
        <h2 class="font-family: 'Playfair Display', serif; font-size: 40px; color: #333;">Temukan Kami</h2>
        <p class="text-muted">Mau staycation estetik dan sejuk? Yuk, booking kamar impianmu sekarang. Ada pertanyaan? Langsung hubungi kami di sini ya!</p>
    </div>

    <div class="row justify-content-center g-4">

        <div class="col-md-3">
            <div class="text-center p-4 border" style="border-radius: 0;">
                <i class="bi bi-geo-alt fs-2 mb-3" style="color: #c5a056;"></i>
                <h5>Lokasi</h5>
                <p class="text-muted">Jl. Kenangan Indah No 12, Kebumen, Indonesia</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="text-center p-4 border" style="border-radius: 0;">
                <i class="bi bi-telephone fs-2 mb-3" style="color: #c5a056;"></i>
                <h5>Telepon</h5>
                <p class="text-muted">0813 2536 1234</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="text-center p-4 border" style="border-radius: 0;">
                <i class="bi bi-envelope fs-2 mb-3" style="color: #c5a056;"></i>
                <h5>Email</h5>
                <p class="text-muted">infohotelsumilir@gmail.com</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="mailto:infohotelsumilir@gmail.com" class="btn btn-outline-dark" style="padding: 12px 40px;">EMAIL DI SINI</a>
    </div>
    </div>
</section>
@endsection