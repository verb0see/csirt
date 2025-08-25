<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Situs Resmi KKP-CSIRT - Tim Tanggap Insiden Keamanan Siber Kementerian Kelautan dan Perikanan.">
    <meta name="keywords" content="KKP-CSIRT, keamanan siber, insiden siber, Kementerian Kelautan dan Perikanan">
    <meta name="author" content="KKP-CSIRT Team">

    <title>KKP-CSIRT</title> {{-- Judul lebih deskriptif --}}

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">


    {{-- Favicon --}}
    @foreach ($properties->take(1) as $property)
        <link rel="icon" href="{{ asset('storage/' . $property->image) }}">
    @endforeach

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    {{-- Font Awesome (Digunakan sebagai satu-satunya library ikon utama) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Custom Style (cache-busting) --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=1.0.11"> {{-- Update versi agar cache ter-refresh --}}


    {{-- Hapus CDN ikon lain untuk performa jika Font Awesome sudah cukup --}}
    {{-- Bootstrap Icons --}}
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"> --}}
    {{-- Boxicons --}}
    {{-- <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'> --}}
    {{-- Unicons --}}
    {{-- <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css"> --}}

    {{-- jQuery --}}
    <script nonce="{{ csp_nonce() }}" src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    {{-- Hapus Page-specific Style yang tidak lagi relevan dari main.blade.php --}}
    <style>
        .hero {
            @foreach ($propertiez->take(1) as $property)
                background-image: url('{{ asset('storage/' . $property->image) }}');
            @endforeach
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        /* .pdfobject-container {
            height: 100vh;
            border: 1rem solid rgba(0, 0, 0, .1);
        } */ /* Dihapus karena tidak lagi relevan */
    </style>
</head>

<body class="@yield('body-class')">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Hero Section --}}
    @includeWhen($includeHero ?? false, 'layouts.hero')

    {{-- Main Content --}}
    <main class="container"> {{-- ***** PERUBAHAN KRITIS: class="container" ***** --}}
        @yield('container')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Bootstrap Bundle JS --}}
    <script nonce="{{ csp_nonce() }}" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Scroll Navbar Effect --}}
    <script nonce="{{ csp_nonce() }}">
        var mainNavbar = document.querySelector('#mainNavbar'); // Mengambil navbar berdasarkan ID

        window.addEventListener('scroll', function () {
            // Cukup periksa apakah posisi scroll lebih dari ambang batas (misal 50px)
            if (window.pageYOffset > 50) { // Ambang batas untuk trigger efek scroll
                mainNavbar.classList.add('scrolled');
            } else {
                mainNavbar.classList.remove('scrolled');
            }
        });

        // Captcha Reload
        $('#reload').click(function () {
            $.ajax({
                type: 'GET',
                url: '/login/reload-captcha',
                success: function (data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        });

        // Inisialisasi Tooltips Bootstrap (jika Anda menggunakannya)
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>

</body>
</html>