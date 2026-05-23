@extends('master')

@section('content')
<div class="container mt-4 py 4" style="min-height: 85vh;">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="text-center text-md-start mb-5">
                <h2 class="fw-bold text-dark mb-2">
                    <i class="bi bi-person-workspace text-warning me-2"></i>Detail Tentang Saya
                </h2>

                <p class="text-muted fs-6">
                    Halaman ini membahas lebih dekat tentang latar belakang keahlian yang saya miliki dan komitmen saya dalam belajar.</p>
                <div style="width: 80px; height: 4px; background-color:rgb(from color r g b);" class="rounded mt-2"></div>
            </div>

            <div class="mb-5">
                <h4 class="fw-bold text-dark mb-3">
                    Keahlian Utama
                </h4>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border-top border-3 border-warning">
                            <h6 class="fw-bold text-dark mb-3">Soft Skills</h6>
                            <ul>
                                <li class="mb-2"><strong>Problem Solving:</strong> Mampu mencari dan melaksanakan jalan keluar terbaik saat menghadapai kendala.</li>
                                <li class="mb-2"><strong>Manajemen Waktu:</strong> Terbiasa membagi waktu antara kuliah, tugas, dan pekerjaan lain agar semuanya selesai tepat waktu.</li>
                                <li class="mb-2"><strong>Komunikasi:</strong> Dapat menyampaikan ide atau berdiskusi dengan orang lain dengan bahasa yang baik dan penyampaian yang jelas.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border-top border-3 border-warning">
                            <h6 class="fw-bold text-dark mb-3">Hard Skills</h6>
                            <ul>
                                <li class="mb-2"><strong>Pemrograman:</strong> Menguasai dasar pembuatan website (HTML, CSS, PHP, dasar-dasar laravel).</li>
                                <li class="mb-2"><strong>Matematika:</strong> Memiliki pemahaman logika perhitungan yang kuat untuk mendukung coding.</li>
                                <li class="mb-2"><strong>Microsoft Office:</strong> Mampu mengoperasikan Word, Excel, dan PowerPoint untuk tugas kuliah dan administrasi sehari-hari.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-5">
                <h4 class="fw-bold text-dark mb-3">
                    Komitmen Saya
                </h4>
                <p class="text secondary lh-base fs-6 mb-3">Sebagai mahasiwa Teknik Informatika, saya selalu memegang teguh prinsip kedisiplinan dan tanggung jawab. Bagi saya, menyelesaikan tugas kuliah tepat waktu adalah salah satu contoh kecil dalam melatih profesional selama masa kuliah.</p>
                <p class="text secondary lh-base fs-6 mb-3">Selain itu, saya sellau berusaha untuk bekerja secara teliti dan semangat. Ketika melakukan sesuatu, hasil yang baik akan menunjukan seberapa baik proses yang kita jalani.</p>
                <p class="text secondary lh-base fs-6 mb-0">Saya memiliki rasa igin tahu yang besar dan semangat untuk hal-hal baru yang belum saya ketahui. Saya terbuka untuk masukan yang membangun, mampu beradaptasi, dan siap bekerja dalam tim maupun individu.</p>
            </div>
        </div>
    </div>
</div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
                crossorigin="anonymous"></script>
            @endsection