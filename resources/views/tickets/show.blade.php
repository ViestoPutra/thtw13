@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">{{ $ticket->title }}</h3>
                        <span class="{{ $ticket->getStatusBadgeClass() }}">
                            {{ $ticket->getStatusLabel() }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Ticket Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Kategori</h6>
                            <p><strong>{{ $ticket->category->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Lokasi</h6>
                            <p><strong>{{ $ticket->location }}</strong></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Pelapor</h6>
                            <p><strong>{{ $ticket->user->name }}</strong><br>
                                <small class="text-muted">{{ $ticket->user->email }}</small></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Waktu Pelaporan</h6>
                            <p><strong>{{ $ticket->created_at->format('d M Y H:i') }}</strong></p>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h6 class="text-muted">Deskripsi Keluhan</h6>
                        <p>{{ $ticket->description }}</p>
                    </div>

                    @if($ticket->image_path)
                        <div class="mb-4">
                            <h6 class="text-muted">Bukti Foto</h6>
                            <img src="{{ asset('storage/' . $ticket->image_path) }}" 
                                 alt="Bukti Foto" class="img-fluid rounded" style="max-width: 100%;">
                        </div>
                    @endif

                    <!-- Admin Action -->
                    @if(Auth::user()->is_admin)
                        <div class="alert alert-info" role="alert">
                            <h6 class="mb-3">Tindakan Admin</h6>
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Ubah Status Laporan
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Comments Section -->
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-comments"></i> Diskusi & Komentar</h5>
                </div>

                <div class="card-body">
                    @if($ticket->comments->count())
                        <div class="comments-list mb-4">
                            @foreach($ticket->comments as $comment)
                                <div class="card mb-3 border-left-0 border-right-0 border-top-0">
                                    <div class="card-body pb-2">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <strong>{{ $comment->user->name }}</strong>
                                                    @if($comment->user->is_admin)
                                                        <span class="badge bg-success">Admin</span>
                                                    @endif
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="far fa-calendar"></i> {{ $comment->created_at->format('d M Y H:i') }}
                                                </small>
                                            </div>
                                            @if(Auth::id() === $comment->user_id || Auth::user()->is_admin)
                                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus komentar ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                        <p class="card-text mt-2">{{ $comment->message }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-4">
                            <i class="fas fa-comments"></i> Belum ada komentar
                        </p>
                    @endif

                    <!-- Add Comment Form -->
                    <hr>
                    <h6>Tambah Komentar</h6>
                    <form action="{{ route('comments.store', $ticket) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      name="message" rows="3" placeholder="Tulis komentar..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-paper-plane"></i> Kirim Komentar
                            </button>
                            <a href="{{ route('tickets.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card shadow mb-4 bg-light">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Informasi Laporan</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong>ID Laporan</strong><br>
                            <code>#{{ $ticket->id }}</code>
                        </li>
                        <li class="mb-3">
                            <strong>Status Saat Ini</strong><br>
                            <span class="{{ $ticket->getStatusBadgeClass() }}">
                                {{ $ticket->getStatusLabel() }}
                            </span>
                        </li>
                        <li class="mb-3">
                            <strong>Total Komentar</strong><br>
                            {{ $ticket->comments->count() }} komentar
                        </li>
                        <li>
                            <strong>Dibuat</strong><br>
                            {{ $ticket->created_at->format('d M Y') }}
                        </li>
                    </ul>
                </div>
            </div>

            @if(Auth::user()->is_admin)
                <div class="card shadow bg-warning bg-opacity-10">
                    <div class="card-header bg-warning">
                        <h6 class="mb-0">Panel Admin</h6>
                    </div>
                    <div class="card-body">
                        <p class="small mb-3">Anda memiliki akses admin. Anda dapat mengubah status laporan ini.</p>
                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning btn-sm w-100">
                            <i class="fas fa-edit"></i> Ubah Status
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
