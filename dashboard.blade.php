@extends('layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h1 class="h4 mb-2">Dashboard</h1>
                    <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}. Ringkasan berikut menampilkan jumlah data yang tersedia saat ini.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="card-title mb-1">Jurusan</h5>
                            <p class="text-muted mb-0">Total jurusan terdaftar</p>
                        </div>
                        <span class="badge bg-primary rounded-pill fs-5">{{ $jurusanCount }}</span>
                    </div>
                    <a href="{{ route('jurusan.index') }}" class="btn btn-primary">Kelola Jurusan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="card-title mb-1">Mahasiswa</h5>
                            <p class="text-muted mb-0">Total mahasiswa terdaftar</p>
                        </div>
                        <span class="badge bg-success rounded-pill fs-5">{{ $mahasiswaCount }}</span>
                    </div>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-success">Kelola Mahasiswa</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="card-title mb-1">Matakuliah</h5>
                            <p class="text-muted mb-0">Total matakuliah terdaftar</p>
                        </div>
                        <span class="badge bg-warning text-dark rounded-pill fs-5">{{ $matakuliahCount }}</span>
                    </div>
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-warning">Kelola Matakuliah</a>
                </div>
            </div>
        </div>
    </div>
@endsection
