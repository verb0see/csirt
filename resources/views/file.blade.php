@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

    {{-- Page Header Section --}}
    <section class="py-5 bg-light page-header-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark mb-2">RFC2350</h1>
                    <p class="lead text-muted">Akses berbagai dokumen penting terkait Standar Operasi, RFC, dan lainnya.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="document-content py-5">
        <div class="container">
            @if ($files->count())
                <div class="row justify-content-center gy-4">

                    @foreach ($files as $file)
                    <div class="col-md-6 col-lg-4">
                        {{-- ----- Tambahkan kelas article-card-bg di sini ----- --}}
                        <div class="card h-100 card-effect border-0 shadow-lg text-center document-card article-card-bg">
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div class="icon-box mb-3"> {{-- mb-3 memberikan margin bawah untuk ikon --}}
                                    <i class="fas fa-file-pdf fa-4x text-primary"></i> {{-- Hapus mb-3 dari ikon, biarkan di icon-box --}}
                                </div>
                                <h3 class="fw-bold mb-3 text-dark">{{ $file->name }}</h3>
                                <p class="mb-4 text-secondary small"> {{-- Tambah small untuk deskripsi generik --}}
                                    Dokumen ini berisi informasi penting mengenai standar operasional dan keamanan siber.
                                </p>
                                <div class="mt-auto">
                                    <a href="{{ asset('storage/' . $file->path) }}" class="btn btn-primary rounded-pill px-4 fw-semibold custom-btn-hover" target="_blank">
                                        <i class="fas fa-download me-1"></i> Unduh Dokumen
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            @else
                <div class="col-12 text-center py-5">
                    <div class="alert alert-info border-0 shadow-sm p-4" role="alert">
                        <i class="fas fa-exclamation-circle fa-3x text-info mb-3"></i>
                        <h4 class="alert-heading fw-bold">Belum Ada Dokumen Tersedia</h4>
                        <p>Mohon maaf, saat ini belum ada dokumen yang dapat ditampilkan.</p>
                        <hr>
                        <p class="mb-0">Silakan periksa kembali nanti atau hubungi kami untuk informasi lebih lanjut.</p>
                    </div>
                </div>
            @endif
        </div>
    </section>