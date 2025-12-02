@extends('layouts.app')
@section('title', 'Beranda - Harapan Baru')
@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Selamat Datang di HARAPAN BARU</h1>
                    <p class="lead">Sistem Informasi Rekam Medis Panti Rehabilitasi Napza</p>
                    <a href="{{ route('program') }}" class="btn btn-light btn-lg mt-3">Jelajahi Program Kami</a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://via.placeholder.com/500x300" alt="Ilustrasi Harapan Baru" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>
@endsection