@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

    {{-- Page Header Section --}}
    <section class="py-5 bg-light page-header-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark mb-2">Hubungi Kami</h1>
                    <p class="lead text-muted">Kami siap melayani pertanyaan dan laporan insiden Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">
                    @if ($footers->count()) {{-- Asumsi footers selalu ada 1 data --}}
                        @foreach ($footers->take(1) as $footer)
                            <div class="row g-4 mb-5"> {{-- g-4 untuk gutter antar kolom --}}
                                {{-- Contact Details Column --}}
                                <div class="col-md-6">
                                    <div class="card p-4 shadow-sm border-0 h-100"> {{-- h-100 untuk tinggi konsisten --}}
                                        <h4 class="fw-bold text-primary mb-4">Informasi Kontak</h4>
                                        <ul class="list-unstyled text-secondary lh-lg">
                                            <li class="d-flex align-items-start mb-3">
                                                <i class="fas fa-map-marker-alt fa-fw me-3 mt-1 text-primary"></i>
                                                <span>{{ $footer->address }}</span>
                                            </li>
                                            <li class="d-flex align-items-start mb-3">
                                                <i class="fas fa-phone-alt fa-fw me-3 mt-1 text-primary"></i>
                                                <span>{{ $footer->telephone }}</span>
                                            </li>
                                            <li class="d-flex align-items-start mb-3">
                                                <i class="fas fa-envelope fa-fw me-3 mt-1 text-primary"></i>
                                                <span>{{ $footer->email }}</span>
                                            </li>
                                            @if ($keys->count())
                                                @foreach ($keys->take(1) as $key)
                                                <li class="d-flex align-items-start mt-4">
                                                    <i class="fas fa-key fa-fw me-3 mt-1 text-primary"></i>
                                                    <span class="d-block">
                                                        Untuk komunikasi e-mail terenkripsi, PGP Key dapat diunduh:
                                                        <br>
                                                        <a href="{{ asset('storage/' . $key->path) }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 px-3 fw-semibold custom-btn-hover" target="_blank">
                                                            <i class="fas fa-download me-1"></i> Unduh PGP Key
                                                        </a>
                                                    </span>
                                                </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                </div>

                                {{-- Map Embed Column --}}
                                <div class="col-md-6">
                                    <div class="card p-3 shadow-sm border-0 h-100"> {{-- h-100 untuk tinggi konsisten --}}
                                        <h4 class="fw-bold text-primary mb-3">Lokasi Kami</h4>
                                        <div class="map-embed-wrapper rounded overflow-hidden h-100"> {{-- Wrapper untuk map --}}
                                            {!! $footer->maps !!} {{-- Pastikan embed map tidak punya inline height/width --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        {{-- Tampilan pesan kosong yang lebih menarik --}}
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-info border-0 shadow-sm p-4" role="alert">
                                <i class="fas fa-headset fa-3x text-info mb-3"></i>
                                <h4 class="alert-heading fw-bold">Informasi Kontak Belum Tersedia</h4>
                                <p>Mohon maaf, saat ini informasi kontak belum dapat ditampilkan.</p>
                                <hr>
                                <p class="mb-0">Silakan periksa kembali nanti.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection