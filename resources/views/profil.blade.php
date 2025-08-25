@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

    {{-- Page Header Section (Tambahan untuk konsistensi) --}}
    <section class="py-5 bg-light page-header-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark mb-2">Profil KKP-CSIRT</h1>
                    <p class="lead text-muted">Mengenal lebih dekat tim tanggap insiden keamanan siber kami.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="profil-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-md-10">
                    @forelse ($profils as $profil)
                        <div class="card p-4 p-md-5 shadow-sm border-0 mb-4 content-section">
                            {{-- ----- PERUBAHAN: text-primary pada h2 menjadi text-dark ----- --}}
                            <h2 class="fw-bold text-dark mb-4 text-center text-md-start">{{ $profil->name }}</h2>
                            <article class="fs-6 text-dark lh-lg">
                                {!! $profil->content !!}
                            </article>
                        </div>
                    @empty
                        {{-- Tampilan pesan kosong yang lebih menarik --}}
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-info border-0 shadow-sm p-4" role="alert">
                                <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                                <h4 class="alert-heading fw-bold">Ops! Profil Belum Tersedia</h4>
                                <p>Mohon maaf, saat ini belum ada informasi profil yang dapat ditampilkan.</p>
                                <hr>
                                <p class="mb-0">Silakan kembali lagi nanti atau hubungi kami untuk informasi lebih lanjut.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection