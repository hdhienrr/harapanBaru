@extends('layouts.app')

@section('title', 'Program Rawatan')

@section('content')
    <!-- Program dan Download -->
    <section id="program" class="container mb-5">
        <h2 class="text-center mb-4">Program dan Materi Edukasi</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card download-card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-file-earmark-pdf-fill me-2" style="color: var(--renew-green);"></i> Brosur Program Rehabilitasi</h5>
                        <p class="card-text">Informasi lengkap tentang program rehabilitasi yang kami tawarkan.</p>
                        <a href="#" class="btn hope-btn-primary">Download PDF</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card download-card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-file-earmark-text-fill me-2" style="color: var(--renew-green);"></i> Panduan Untuk Keluarga</h5>
                        <p class="card-text">Panduan membantu anggota keluarga yang mengalami ketergantungan.</p>
                        <a href="#" class="btn hope-btn-primary">Download PDF</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
