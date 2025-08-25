@extends('layouts.main')

@section('body-class', 'bg-beranda')

@section('container')

{{-- Section Profil CSIRT --}}
<section id="profil" class="profil py-5 bg-light">
  <div class="container">
    <div class="row align-items-center flex-column-reverse flex-lg-row">
      <div class="col-lg-5 mb-4 mb-lg-0 d-flex justify-content-center">
        <div class="logo-wrapper">
          @foreach ($properties->take(1) as $property)
            <img src="{{ asset('storage/' . $property->image) }}"
                 alt="{{ $property->property }}"
                 class="img-fluid profil-logo shadow-sm border border-light rounded-circle p-2">
          @endforeach
        </div>
      </div>
      <div class="col-lg-7">
        <div class="profil-text ps-lg-4 text-center text-lg-start">
          <h2 class="fw-bold text-dark mb-3 display-5">PROFIL</h2>
          <div class="underline mx-auto mx-lg-0 mb-3"></div>
          <p class="text-secondary lead">
            Dalam rangka penguatan keamanan dan ketahanan siber di lingkungan Kementerian Kelautan dan Perikanan (KKP), dibentuk KKP-CSIRT sebagai tim tanggap insiden keamanan siber. Tim ini berperan dalam deteksi, penanganan, dan peningkatan kesadaran terhadap ancaman keamanan informasi di lingkungan KKP.
          </p>
          <a href="/profil" class="btn btn-primary rounded-pill mt-3 px-4 fw-semibold shadow-sm custom-btn-hover">Baca Profil Selengkapnya</a>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- Bagian Carousel: Diubah agar menggunakan .container --}}
<div class="container mb-5"> {{-- ***** PERUBAHAN UTAMA DI SINI: Dari container-fluid menjadi container ***** --}}
  <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
      @foreach ($propertiez->take(3) as $key => $property)
        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key === 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $key + 1 }}"></button>
      @endforeach
    </div>
    <div class="carousel-inner">
      @foreach ($propertiez->take(3) as $key => $property)
        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
          <img src="{{ asset('storage/' . $property->image) }}" class="d-block w-100 carousel-img" alt="Banner {{ $key + 1 }}">
          @if(isset($property->title) || isset($property->description))
          <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-2 rounded-3">
            <h5 class="fw-bold">{{ $property->title ?? 'Judul Gambar' }}</h5>
            <p class="small">{{ $property->description ?? 'Deskripsi singkat tentang gambar.' }}</p>
          </div>
          @endif
        </div>
      @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>


<div class="container py-5">
  <div class="row text-center mb-5"> {{-- Tambah mb-5 untuk jarak ke bawah --}}
    <div class="col-md-10 offset-md-1 col-lg-8 offset-lg-2">
      <h2 class="fw-bold fs-2 mb-3 text-dark">Peranan Penting <span class="text-primary">CSIRT</span></h2> {{-- Penekanan warna pada CSIRT --}}
      <p class="lead text-muted">Tim Tanggap Insiden Keamanan Komputer (CSIRT) memiliki peran krusial dalam menjaga keamanan siber suatu organisasi.</p>
    </div>
  </div>
  <div class="position-relative mb-5">
    {{-- Hapus shape rellax jika tidak digunakan atau tidak ada library-nya --}}
    {{-- <div class="shape rounded-circle bg-soft-primary rellax position-absolute w-16 h-16" data-rellax-speed="1" style="bottom: -0.5rem; right: -2.5rem; z-index: 0;"></div>
    <div class="shape bg-dot primary rellax position-absolute w-16 h-17" data-rellax-speed="1" style="top: -0.5rem; left: -2.5rem; z-index: 0;"></div> --}}
    <div class="row gx-md-5 gy-5 text-center justify-content-center"> {{-- justify-content-center agar kartu di tengah jika kurang dari 3 --}}

      <div class="col-md-6 col-xl-4">
        <div class="card h-100 card-effect border-0"> {{-- Gunakan card-effect dan border-0 untuk kerapian --}}
          <div class="card-body d-flex flex-column p-4"> {{-- Tambah padding, gunakan flex untuk konten rata --}}
            <div class="icon-box mb-3">
              <i class="fas fa-headset fa-3x text-primary mb-3"></i> {{-- Menggunakan Font Awesome --}}
            </div>
            <h3 class="fw-bold mb-3 text-dark">Layanan</h3>
            <p class="mb-3 text-muted">KKP-CSIRT menyediakan layanan deteksi, penanganan insiden keamanan siber, dan mitigasi ancaman di lingkungan KKP.</p>
            <div class="mt-auto"> {{-- Dorong tombol ke bawah --}}
              <a href="/service" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold custom-btn-hover">Buka Halaman</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-4">
        <div class="card h-100 card-effect border-0">
          <div class="card-body d-flex flex-column p-4">
            <div class="icon-box mb-3">
              <i class="fas fa-file-alt fa-3x text-primary mb-3"></i> {{-- Menggunakan Font Awesome --}}
            </div>
            <h3 class="fw-bold mb-3 text-dark">RFC2350</h3>
            <p class="mb-3 text-muted">KKP-CSIRT menyediakan panduan keamanan siber untuk meningkatkan kesadaran dan kemampuan dalam menghadapi ancaman siber.</p>
            <div class="mt-auto">
              <a href="/file" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold custom-btn-hover">Buka Halaman</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-4">
        <div class="card h-100 card-effect border-0">
          <div class="card-body d-flex flex-column p-4">
            <div class="icon-box mb-3">
              <i class="fas fa-book fa-3x text-primary mb-3"></i> {{-- Menggunakan Font Awesome --}}
            </div>
            <h3 class="fw-bold mb-3 text-dark">Panduan</h3>
            <p class="mb-3 text-muted">KKP-CSIRT menerima dan menindaklanjuti aduan terkait insiden siber di sistem informasi KKP melalui program VDP.</p>
            <div class="mt-auto">
              <a href="/guidance" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold custom-btn-hover">Buka Halaman</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="container py-5"> {{-- Tambah py-5 untuk jarak --}}
  <div class="text-center mb-4">
    <h2 class="fw-bold text-dark mb-3">Berita <span class="text-primary">Terbaru</span></h2> {{-- Penekanan warna pada Terbaru --}}
    <p class="lead text-muted">Informasi terkini terkait keamanan siber</p>
  </div>
  <div class="row justify-content-center"> {{-- justify-content-center agar kartu di tengah --}}
    @foreach ($posts->take(3) as $post)
      <div class="col-md-6 col-lg-4 mb-4">
        {{-- ----- Perubahan di sini: Tambahkan kelas article-card-bg ----- --}}
        <div class="card h-100 card-effect border-0 overflow-hidden article-card-bg"> {{-- Gunakan card-effect dan border-0, overflow-hidden untuk gambar --}}
          <div class="position-relative">
            {{-- Kategori lebih menonjol dengan warna primary --}}
            <div class="position-absolute top-0 start-0 bg-primary text-white rounded-end py-1 px-3 z-1 fw-bold opacity-90">
              <a href="/posts?category={{ $post->category->slug }}" class="text-white text-decoration-none">{{ $post->category->name }}</a>
            </div>
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->category->name }}" class="card-img-top blog-img"> {{-- Gunakan kelas blog-img yang sudah ada --}}
          </div>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold mb-2">
              <a href="/posts/{{ $post->slug }}" class="text-decoration-none text-dark custom-text-hover-primary">{{ $post->title }}</a> {{-- Custom hover effect --}}
            </h5>
            <p class="small text-muted mb-3">
              By <a href="/posts?author={{ $post->author->username }}" class="text-decoration-none text-secondary custom-text-hover-primary">{{ $post->author->name }}</a> on {{ $post->created_at->format('F d, Y') }} {{-- Custom hover effect --}}
            </p>
            <p class="card-text text-secondary mb-4">{{ Str::limit($post->excerpt, 120) }}</p> {{-- Batasi excerpt untuk kerapian --}}
            <div class="mt-auto">
              <a href="/posts/{{ $post->slug }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 px-4 fw-semibold custom-btn-hover">Baca Selengkapnya</a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection