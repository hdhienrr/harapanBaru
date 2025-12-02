@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <!-- Statistik -->
    <section class="container mb-5">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="stats-number">150+</div>
                <p>Projects Completed</p>
            </div>
            <div class="col-md-4">
                <div class="stats-number">98%</div>
                <p>Client Satisfaction</p>
            </div>
            <div class="col-md-4">
                <div class="stats-number">24/7</div>
                <p>Support Available</p>
            </div>
        </div>
    </section>

    <!-- Fitur Unggulan -->
    <section class="container mb-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-lightbulb-fill display-4 mb-3" style="color: var(--hope-blue);"></i>
                        <h5>Innovation</h5>
                        <p>Metode rehabilitasi terkini berbasis penelitian</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill display-4 mb-3" style="color: var(--hope-blue);"></i>
                        <h5>Collaboration</h5>
                        <p>Kerjasama dengan berbagai pihak untuk hasil terbaik</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-award-fill display-4 mb-3" style="color: var(--hope-blue);"></i>
                        <h5>Excellence</h5>
                        <p>Standar pelayanan terbaik untuk kesembuhan pasien</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
