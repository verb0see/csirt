@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

    {{-- Page Header Section --}}
    <section class="py-5 bg-light page-header-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark mb-2">{{ $title }}</h1>
                    <p class="lead text-muted">Informasi dan berita terkini seputar keamanan siber dari KKP-CSIRT.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            {{-- Search Form --}}
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 col-lg-6">
                    <form action="/posts">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if (request('author'))
                        <input type="hidden" name="author" value="{{ request('author') }}">
                        @endif

                        <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                            <input type="text" class="form-control border-0 ps-4" placeholder="Cari artikel..." aria-label="Search..." name="search" value="{{ request('search') }}">
                            <button class="btn btn-primary px-4 fw-semibold" type="submit" >Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($posts->count())
                {{-- Featured Post --}}
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-lg featured-post-card article-card-bg"> {{-- Tambah article-card-bg --}}
                            <div class="row g-0">
                                <div class="col-md-6">
                                    <div class="position-relative">
                                        <div class="position-absolute top-0 start-0 bg-primary text-white rounded-end py-1 px-3 z-1 fw-bold opacity-90">
                                            <a href="/posts?category={{ $posts[0]->category->slug }}" class="text-white text-decoration-none">{{ $posts[0]->category->name }}</a>
                                        </div>
                                        <img src="{{ asset('storage/' . $posts[0]->image) }}" alt="{{ $posts[0]->category->name }}" class="img-fluid featured-post-img">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                                        <h3 class="card-title fw-bold mb-3">
                                            <a href="/posts/{{ $posts[0]->slug }}" class="text-decoration-none text-dark custom-text-hover-primary">{{ $posts[0]->title }}</a>
                                        </h3>
                                        <p class="small text-muted mb-3">
                                            By <a href="/posts?author={{ $posts[0]->author->username }}" class="text-decoration-none text-secondary custom-text-hover-primary">{{ $posts[0]->author->name }}</a> on {{ $posts[0]->created_at->format('F d, Y') }}
                                        </p>
                                        <p class="card-text text-secondary mb-4">{{ Str::limit($posts[0]->excerpt, 200) }}</p>
                                        <div class="mt-auto">
                                            <a href="/posts/{{ $posts[0]->slug }}" class="btn btn-primary rounded-pill px-4 fw-semibold custom-btn-hover">Baca Selengkapnya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Other Posts --}}
                <div class="row justify-content-center">
                    @foreach ($posts->skip(1) as $post)
                        <div class="col-lg-4 col-md-6 mb-4">
                            {{-- Tambah article-card-bg pada card-effect --}}
                            <div class="card h-100 card-effect border-0 overflow-hidden article-card-bg">
                                <div class="position-relative">
                                    <div class="position-absolute top-0 start-0 bg-primary text-white rounded-end py-1 px-3 z-1 fw-bold opacity-90">
                                        <a href="/posts?category={{ $post->category->slug }}" class="text-white text-decoration-none">{{ $post->category->name }}</a>
                                    </div>
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->category->name }}" class="card-img-top blog-img">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold mb-2">
                                        <a href="/posts/{{ $post->slug }}" class="text-decoration-none text-dark custom-text-hover-primary">{{ $post->title }}</a>
                                    </h5>
                                    <p class="small text-muted mb-3">
                                        By <a href="/posts?author={{ $post->author->username }}" class="text-decoration-none text-secondary custom-text-hover-primary">{{ $post->author->name }}</a> on {{ $post->created_at->format('F d, Y') }}
                                    </p>
                                    <p class="card-text text-secondary mb-4">{{ Str::limit($post->excerpt, 120) }}</p>
                                    <div class="mt-auto">
                                        <a href="/posts/{{ $post->slug }}" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold custom-btn-hover">Baca Selengkapnya</a>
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
                        <h4 class="alert-heading fw-bold">Belum Ada Artikel Ditemukan</h4>
                        <p>Mohon maaf, tidak ada artikel yang sesuai dengan kriteria pencarian Anda.</p>
                        <hr>
                        <p class="mb-0">Coba kata kunci lain atau hapus filter untuk melihat semua artikel.</p>
                    </div>
                </div>
            @endif

            {{-- Paginasi --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $posts->links() }}
            </div>

        </div>
    </section>
@endsection