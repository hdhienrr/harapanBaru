<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Harapan Baru')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    @vite(['resources/css/app.css'])
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>
    <nav class="navbar navbar-expand-lg navbar-light hope-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('index') }}">
                <h3 class="mb-0"><i class="bi bi-heart-pulse-fill me-2" style="color: var(--hope-blue);"></i> Harapan Baru</h3>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('index') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tentang') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('program') }}">Program Rawatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('artikel') }}">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Donasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Kontak</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-primary" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn hope-btn-primary" href="{{ route('posts.register') }}">Daftar Mitra</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @yield('content') 
<footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Harapan Baru</h5>
                    <p>Sistem Informasi Rekam Medis Panti Rehabilitasi Napza</p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Tautan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">Beranda</a></li>
                        <li><a href="#" class="text-light">Tentang Kami</a></li>
                        <li><a href="#" class="text-light">Program</a></li>
                        <li><a href="#" class="text-light">Artikel</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-geo-alt-fill me-2"></i> Jl. Rehabilitasi No. 123, Jakarta</li>
                        <li><i class="bi bi-telephone-fill me-2"></i> (021) 1234-5678</li>
                        <li><i class="bi bi-envelope-fill me-2"></i> info@harapanbaru.id</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Donasi</h5>
                    <p>Dukung program rehabilitasi kami dengan berdonasi</p>
                    <a href="#" class="btn hope-btn-primary">Donasi Sekarang</a>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Harapan Baru. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
