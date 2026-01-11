@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Laporan Keluhan Fasilitas Kampus</h1>
            <p class="text-muted">Daftar semua laporan keluhan fasilitas kampus</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Buat Laporan Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($tickets->count())
        <div class="row">
            @foreach($tickets as $ticket)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($ticket->image_path)
                            <img src="{{ asset('storage/' . $ticket->image_path) }}" 
                                 class="card-img-top" alt="Foto Bukti" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <span class="text-muted">Tidak ada foto</span>
                            </div>
                        @endif

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">{{ $ticket->title }}</h5>
                                <span class="{{ $ticket->getStatusBadgeClass() }}">
                                    {{ $ticket->getStatusLabel() }}
                                </span>
                            </div>

                            <p class="card-text text-muted">
                                <small>Kategori: <strong>{{ $ticket->category->name }}</strong></small>
                            </p>

                            <p class="card-text">{{ Str::limit($ticket->description, 100) }}</p>

                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i> {{ $ticket->location }}
                                </small>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">
                                    Oleh: <strong>{{ $ticket->user->name }}</strong><br>
                                    <i class="far fa-calendar"></i> {{ $ticket->created_at->format('d M Y H:i') }}
                                </small>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                                @if(Auth::user()->is_admin)
                                    <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Ubah Status
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mt-4">
            <div class="col-12">
                {{ $tickets->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle"></i> Tidak ada laporan keluhan. 
            <a href="{{ route('tickets.create') }}">Buat laporan baru</a>
        </div>
    @endif
</div>
@endsection
