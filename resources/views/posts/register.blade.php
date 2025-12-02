@extends('layouts.app')

@section('title', 'Daftar Mitra - Harapan Baru')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header hope-btn-primary text-white">
                        <h4 class="mb-0">Pendaftaran Mitra Harapan Baru</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('mitra.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="namaMitra" class="form-label">Nama Mitra</label>
                                    <input type="text" name="nama" class="form-control" id="namaMitra" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="emailMitra" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id="emailMitra" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="alamatMitra" class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamatMitra" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="jenisMitra" class="form-label">Jenis Mitra</label>
                                <select class="form-select" name="jenis_mitra" id="jenisMitra" required>
                                    <option value="">Pilih Jenis Mitra</option>
                                    <option value="pemerintah">Lembaga Pemerintah</option>
                                    <option value="non-pemerintah">Lembaga Non-Pemerintah</option>
                                    <option value="yayasan">Yayasan</option>
                                    <option value="komunitas">Komunitas</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" id="password" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" id="confirmPassword" required>
                                </div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">Saya menyetujui syarat dan ketentuan</label>
                            </div>
                            <button type="submit" class="btn hope-btn-primary w-100">Daftar sebagai Mitra</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection