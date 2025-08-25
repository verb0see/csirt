<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      @foreach ($properties->take(1) as $property)
        <img class="logo" src="{{ asset('storage/' . $property->image) }}" alt="{{ $property->property }}" style="height: 40px;">
      @endforeach
      <span class="fw-bold text-white">KKP-CSIRT</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('/') ? 'active fw-semibold' : '' }}" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('profil') ? 'active fw-semibold' : '' }}" href="/profil">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('posts') ? 'active fw-semibold' : '' }}" href="/posts">Artikel</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('file') ? 'active fw-semibold' : '' }}" href="/file">RFC2350</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('service') ? 'active fw-semibold' : '' }}" href="/service">Layanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('guidance') ? 'active fw-semibold' : '' }}" href="/guidance">Panduan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 {{ Request::is('contact') ? 'active fw-semibold' : '' }}" href="/contact">Kontak</a>
        </li>
      </ul>
    </div>
  </div>
</nav>