@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

    {{-- Page Header Section --}}
    <section class="py-5 bg-light page-header-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark mb-2">Layanan CSIRT</h1>
                    <p class="lead text-muted">Berbagai layanan tanggap insiden keamanan siber yang kami sediakan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="service-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-md-10">
                    @forelse ($services as $service)
                        <div class="card p-4 p-md-5 shadow-sm border-0 mb-4 content-section">
                            {{-- ----- PERUBAHAN: text-primary pada h4 menjadi text-dark ----- --}}
                            <h4 class="fw-bold text-dark mb-3 text-center text-md-start">{{ $service->name }}</h4>
                            <div class="text-dark lh-lg">
                                {!! $service->content !!}
                            </div>
                        </div>
                    @empty
                        {{-- Tampilan pesan kosong yang lebih menarik --}}
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-info border-0 shadow-sm p-4" role="alert">
                                <i class="fas fa-handshake fa-3x text-info mb-3"></i>
                                <h4 class="alert-heading fw-bold">Ops! Layanan Belum Tersedia</h4>
                                <p>Mohon maaf, saat ini belum ada informasi layanan yang dapat ditampilkan.</p>
                                <hr>
                                <p class="mb-0">Silakan periksa kembali nanti atau hubungi kami untuk informasi lebih lanjut.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection