@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
    <!-- Artikel Edukasi -->
    <section class="container mb-5">
        <h2 class="text-center mb-4">Artikel Edukasi</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card article-card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Artikel 1">
                    <div class="card-body">
                        <span class="hope-badge">Edukasi Utama</span>
                        <h5 class="mt-2">Memahami Bahaya Narkoba dan Dampaknya</h5>
                        <p class="card-text">Panduan lengkap tentang jenis-jenis narkoba dan dampaknya bagi kesehatan.</p>
                        <a href="#" class="btn btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card article-card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Artikel 2">
                    <div class="card-body">
                        <span class="hope-badge">Proses Rehabilitasi</span>
                        <h5 class="mt-2">Pendekatan Holistik Rehabilitasi</h5>
                        <p class="card-text">Program komprehensif menggabungkan pendekatan medis, psikologis, dan sosial.</p>
                        <a href="#" class="btn btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card article-card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Artikel 3">
                    <div class="card-body">
                        <span class="hope-badge">Kisah Sukses</span>
                        <h5 class="mt-2">Perjalanan Menuju Pemulihan</h5>
                        <p class="card-text">Inspirasi dari mereka yang berhasil melewati masa rehabilitasi.</p>
                        <a href="#" class="btn btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn hope-btn-primary">Lihat Semua Artikel</a>
        </div>
    </section>
@endsection
