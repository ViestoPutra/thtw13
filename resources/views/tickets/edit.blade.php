@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h3 class="mb-0 text-dark"><i class="fas fa-edit"></i> Ubah Status Laporan</h3>
                </div>

                <div class="card-body">
                    <div class="alert alert-info" role="alert">
                        <h6 class="mb-2">Laporan: {{ $ticket->title }}</h6>
                        <p class="mb-0">
                            <small>Status Saat Ini: 
                                <span class="{{ $ticket->getStatusBadgeClass() }}">
                                    {{ $ticket->getStatusLabel() }}
                                </span>
                            </small>
                        </p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">Terjadi Kesalahan!</h4>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="status" class="form-label"><strong>Pilih Status Baru</strong></label>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" 
                                               id="status_pending" value="pending" 
                                               {{ $ticket->status === 'pending' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_pending">
                                            <span class="badge bg-danger">Pending</span>
                                            <small class="d-block text-muted">Menunggu ditindaklanjuti</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" 
                                               id="status_in_progress" value="in_progress"
                                               {{ $ticket->status === 'in_progress' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_in_progress">
                                            <span class="badge bg-warning text-dark">In Progress</span>
                                            <small class="d-block text-muted">Sedang dikerjakan</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" 
                                               id="status_resolved" value="resolved"
                                               {{ $ticket->status === 'resolved' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_resolved">
                                            <span class="badge bg-success">Resolved</span>
                                            <small class="d-block text-muted">Selesai/Ditutup</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="card-title">Penjelasan Status</h6>
                                    <ul class="small mb-0">
                                        <li><strong>Pending:</strong> Laporan baru yang belum ditindaklanjuti</li>
                                        <li><strong>In Progress:</strong> Laporan sedang diperbaiki/ditangani</li>
                                        <li><strong>Resolved:</strong> Masalah telah selesai diperbaiki</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Simpan Perubahan Status
                            </button>
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
