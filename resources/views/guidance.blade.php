@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

    {{-- Page Header Section --}}
    <section class="py-5 bg-light page-header-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark mb-2">Panduan Penanganan Insiden Siber</h1>
                    <p class="lead text-muted">Akses berbagai panduan dan dokumen terkait penanganan insiden keamanan siber.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="guidance-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12"> {{-- Lebar kolom yang lebih proporsional untuk tabel --}}

                    @if ($guidances->count())
                        <div class="card shadow-sm border-0 p-4 content-section"> {{-- Bungkus tabel dalam card --}}
                            <div class="table-responsive">
                                <table class="table table-hover table-striped table-bordered align-middle">
                                    <thead class="table-primary text-white fw-semibold">
                                        <tr>
                                            <th scope="col" class="text-center py-3">No</th>
                                            <th scope="col" class="py-3">Nama Dokumen</th>
                                            <th scope="col" class="text-center py-3">Ukuran</th>
                                            <th scope="col" class="text-center py-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($guidances as $key => $guidance)
                                        <tr>
                                            <td class="text-center py-2">{{ $guidances->firstItem() + $key }}</td>
                                            <td class="py-2">
                                                <a href="{{ 'storage/' .  $guidance->path }}" target="_blank" class="text-decoration-none fw-semibold custom-text-hover-primary">
                                                    <i class="fas fa-file-pdf me-2 text-danger"></i>
                                                    {{ $guidance->name }}
                                                </a>
                                            </td>
                                            <td class="text-center py-2">{{ number_format(round($guidance->size / 1024, 2),2,",",".") }} KB</td>
                                            <td class="text-center py-2">
                                                <a href="{{ 'storage/' .  $guidance->path }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 custom-btn-hover">
                                                    <i class="fas fa-download me-1"></i> Unduh
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Paginasi dan Informasi Entri --}}
                            <div class="d-flex align-items-center justify-content-between flex-column flex-md-row mt-4">
                                <div class="text-muted small mb-3 mb-md-0">
                                    Menampilkan
                                    <span class="fw-semibold">{{ $guidances->firstItem() }}</span>
                                    sampai
                                    <span class="fw-semibold">{{ $guidances->lastItem() }}</span>
                                    dari total
                                    <span class="fw-semibold">{{ $guidances->total() }}</span>
                                    entri
                                </div>
                                <div class="pagination pagination-sm m-0">
                                    {{ $guidances->links() }}
                                </div>
                            </div>
                        </div> {{-- End card --}}
                    @else
                        {{-- Tampilan pesan kosong yang lebih menarik --}}
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-info border-0 shadow-sm p-4" role="alert">
                                <i class="fas fa-file-alt fa-3x text-info mb-3"></i>
                                <h4 class="alert-heading fw-bold">Ops! Panduan Belum Tersedia</h4>
                                <p>Mohon maaf, saat ini belum ada dokumen panduan yang dapat ditampilkan.</p>
                                <hr>
                                <p class="mb-0">Silakan periksa kembali nanti.</p>
                            </div>
                        </div>
                    @endif

                </div> {{-- End col --}}
            </div> {{-- End row --}}
        </div> {{-- End container --}}
    </section>
@endsection