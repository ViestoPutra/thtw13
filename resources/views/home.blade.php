@extends('layouts.app')

@section('content')
<div class="container-fluid min-vh-100">
    <!-- Hero Section -->
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-8 col-md-10">
            <div class="text-center">
                <!-- Logo/Icon -->
                <div class="mb-4">
                    <i class="fas fa-exclamation-triangle fa-4x text-primary"></i>
                </div>

                <!-- Main Title -->
                <h1 class="display-4 font-weight-bold mb-3">
                    <span class="text-primary">Lapor</span> Pak!
                </h1>
                <h2 class="h4 mb-4">
                    Sistem Laporan Keluhan Kampus
                </h2>

                <!-- Description -->
                <p class="lead mb-5">
                    Platform modern untuk melaporkan masalah fasilitas kampus dengan mudah dan cepat.
                    Bersama-sama kita wujudkan lingkungan kampus yang lebih baik!
                </p>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mb-5">
                    @auth
                        <a href="{{ route('tickets.index') }}" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="fas fa-list mr-2"></i>
                            Lihat Laporan Saya
                        </a>
                        <a href="{{ route('tickets.create') }}" class="btn btn-outline-primary btn-lg px-5 py-3">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Buat Laporan Baru
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5 py-3">
                            <i class="fas fa-user-plus mr-2"></i>
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- Features Grid -->
                <div class="row mt-5">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-camera fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Upload Foto</h5>
                                <p class="card-text small">
                                    Lampirkan foto sebagai bukti untuk mempercepat penanganan laporan
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Tracking Real-time</h5>
                                <p class="card-text small">
                                    Pantau status laporan Anda dari pending hingga selesai
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-comments fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Diskusi Interaktif</h5>
                                <p class="card-text small">
                                    Berkomunikasi langsung dengan admin untuk klarifikasi
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics (if authenticated and admin) -->
                @auth
                    @if(auth()->user()->is_admin)
                        <div class="row mt-5">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="card-title text-center mb-4">
                                            <i class="fas fa-chart-bar mr-2"></i>
                                            Statistik Laporan
                                        </h5>
                                        <div class="row text-center">
                                            <div class="col-md-3">
                                                <div class="h4 text-primary">{{ \App\Models\Ticket::count() }}</div>
                                                <small>Total Laporan</small>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="h4 text-danger">{{ \App\Models\Ticket::where('status', 'pending')->count() }}</div>
                                                <small>Pending</small>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="h4 text-warning">{{ \App\Models\Ticket::where('status', 'in_progress')->count() }}</div>
                                                <small>In Progress</small>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="h4 text-success">{{ \App\Models\Ticket::where('status', 'resolved')->count() }}</div>
                                                <small>Selesai</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-100 {
    min-height: 100vh;
}
</style>
@endsection
