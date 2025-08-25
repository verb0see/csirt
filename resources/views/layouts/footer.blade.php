<footer class="footer"> {{-- Bungkus seluruh footer dalam class 'footer' --}}
    <div class="footer-top py-5" style="background-color: var(--primary);"> {{-- Gunakan variabel CSS --}}
        <div class="container">
            <div class="row gy-4 justify-content-center"> {{-- Tambah gy-4 & justify-content-center --}}

                <div class="col-lg-5 col-md-6 mb-4 footer-profile"> {{-- Sesuaikan lebar kolom --}}
                    <div class="d-flex align-items-center mb-3">
                        @foreach ($properties->take(1) as $property)
                            <img src="{{ asset('storage/' . $property->image) }}" alt="Logo KKP-CSIRT" class="logo me-3" style="height: 60px; width: auto;">
                        @endforeach
                        <h5 class="m-0 text-white fw-bold fs-4">KKP-CSIRT</h5>
                    </div>
                    <p class="mb-3 text-white-50"> {{-- Gunakan text-white-50 untuk teks lebih lembut --}}
                        Tim Tanggap Insiden Keamanan Siber Kementerian Kelautan dan Perikanan. Berkomitmen menjaga keamanan siber untuk melindungi data dan sistem informasi KKP.
                    </p>
                    {{-- Informasi Kontak utama --}}
                    <p class="text-white-50 mt-4">
                        Jl. Medan Merdeka Timur No. 16 <br>
                        Jakarta Pusat, 10110<br>
                        Indonesia <br><br>
                        <strong>Telepon:</strong> (021) 12345678<br>
                        <strong>Email:</strong> csirt@kkp.go.id<br>
                    </p>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 footer-links"> {{-- Atur lebar responsif --}}
                    <h5 class="fw-bold mb-3 text-warning">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-chevron-right me-2 text-warning"></i> <a href="/profil" class="text-white custom-link-hover">Profil</a></li>
                        <li class="mb-2"><i class="fas fa-chevron-right me-2 text-warning"></i> <a href="/service" class="text-white custom-link-hover">Layanan</a></li>
                        <li class="mb-2"><i class="fas fa-chevron-right me-2 text-warning"></i> <a href="/file" class="text-white custom-link-hover">RFC 2350</a></li>
                        <li class="mb-2"><i class="fas fa-chevron-right me-2 text-warning"></i> <a href="/guidance" class="text-white custom-link-hover">Panduan</a></li>
                        <li class="mb-2"><i class="fas fa-chevron-right me-2 text-warning"></i> <a href="/posts" class="text-white custom-link-hover">Artikel</a></li>
                        <li class="mb-2"><i class="fas fa-chevron-right me-2 text-warning"></i> <a href="/contact" class="text-white custom-link-hover">Hubungi Kami</a></li>
                    </ul>
                </div>

                {{-- OPSI: Jika ingin profil lebih ringkas dan terpisah --}}
                <div class="col-lg-4 col-md-6 mb-4 footer-profile"> {{-- Sesuaikan lebar kolom --}}
                    <h5 class="fw-bold mb-3 text-warning">Tentang Kami</h5>
                    <p class="text-white-50">
                        KKP-CSIRT dibentuk sebagai respons terhadap kebutuhan keamanan siber di lingkungan Kementerian Kelautan dan Perikanan. CSIRT ini berfungsi sebagai tim penanganan insiden siber yang bertugas dalam mitigasi, respons, dan peningkatan kesadaran keamanan informasi di sektor kelautan dan perikanan nasional.
                    </p>
                </div>


                {{-- Bagian yang DIHAPUS (Map & Social Links) --}}

            </div>
        </div>
    </div>

    <div class="footer-bottom py-3" style="background-color: var(--footer-dark-bg);"> {{-- Gunakan variabel CSS --}}
        <div class="container text-center text-white small">
            © {{ date('Y') }} KKP-CSIRT. All rights reserved.
        </div>
    </div>
</footer>