<nav class="navbar navbar-expand-lg bg-dark navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">HOTEL NYAMANKU</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/kategori') }}">Rooms</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/service') }}">Service</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="/booking" class="btn btn-warning fw-bold text-dark">Book Now</a>
                </li>
            </ul>
        </div>
    </div>
</nav>