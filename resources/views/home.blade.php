<x-app>
    <x-navbar />

    {{-- HEADER --}}
    <div class="header-carousel owl-carousel overflow-hidden bg-dark">
        <div class="header-carousel-item hero-section">
            <div class="hero-bg-half-1"></div>
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7 animated fadeInLeft">
                            <div class="text-sm-center text-md-start">
                                <h4 class="text-primary text-uppercase fw-bold mb-4">WELCOME TO BORNEO EKSPEDISI</h4>
                                <h1 class="display-1 text-white mb-4">Ekspedisi Seluruh Indonesia & Luar Negeri</h1>
                                <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                    <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="#"><i
                                            class="fas fa-play-circle me-2"></i> <span>Watch Video</span></a>
                                    <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="#"> <i
                                            class="fas fa-map-marker-alt me-2"></i> <span> Outlet
                                            Terdekat</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-carousel-item hero-section">
            <div class="hero-bg-half-2"></div>
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7 animated fadeInLeft">
                            <div class="text-sm-center text-md-start">
                                <h4 class="text-primary text-uppercase fw-bold mb-4">WELCOME TO BORNEO EKSPEDISI</h4>
                                <h1 class="display-2 text-white mb-4">Estimasi Pengiriman Tepat Waktu
                                </h1>
                                {{-- <p class="mb-5 fs-5">Jakarta, Bogor, Depok, Tangerang & Bekasi
                                </p> --}}
                                <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                    <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="#"><i
                                            class="fas fa-play-circle me-2"></i> <span>Watch Video</span></a>
                                    <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="#"><i
                                            class="fas fa-map-marker-alt me-2"></i> <span> Outlet
                                            Terdekat</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CAROUSEL --}}
    <div class="container-fluid p-5">
        <div class="container p-5">
            <div class="row">
                <div class="col-md mb-3">
                    <label for="">Lacak Paket</label>
                    <div class="position-relative d-flex" style="transform: skew(18deg);">
                        <input class="form-control border-1 w-100 py-3 pe-5" type="text"
                            placeholder="Masukkan nomor resi">
                        <button type="button" class="btn-primary py-2 px-4 ms-3"> <span>Lacak</span></button>
                    </div>
                </div>
                <div class="col-md">
                    <label for="">Cek Ongkir</label>
                    <div class="position-relative d-flex" style="transform: skew(18deg);">
                        <select name="" class="form-control border-1 w-100 py-3 pe-5 js-example-basic-single">
                            <option value="">Pontianak Kota, Kota Pontianak</option>
                            <option value="">Cengkareng, Jakarta Barat</option>
                        </select>
                        <select name="" class="form-control border-1 w-100 py-3 pe-5 js-example-basic-single">
                            <option value="">Pontianak Kota, Kota Pontianak</option>
                            <option value="">Cengkareng, Jakarta Barat</option>
                        </select>
                        <button type="button" class="btn-primary py-2 px-4 ms-3"> <span>Cek</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FEATURES --}}
    <div class="container-fluid feature bg-light py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary"> Mengapa Memilih Kami? </h4>
                <h1 class="display-4 mb-4">Lihat Sorotan Kami Di Bawah Ini</h1>
            </div>
            <div class="feature-carousel owl-carousel">
                <div class="feature-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="feature-img">
                        <img src="{{ asset('img/feature-1.svg') }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="feature-content p-4">
                        <h4 class="mb-3">Jangkauan Seluruh Indonesia & Luar Negeri</h4>
                        <p class="mb-3">Kami menjangkau pengiriman paket kecil & besar ke Seluruh Indonesia & Luar
                            Negeri.</p>
                        <a href="#" class="btn btn-primary py-2 px-4"> <span>Read More</span></a>
                    </div>
                </div>
                <div class="feature-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="feature-img">
                        <img src="{{ asset('img/feature-2.svg') }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="feature-content p-4">
                        <h4 class="mb-3">Paket dapat di Lacak Di Sistem website</h4>
                        <p class="mb-3">Lacak status paket Anda secara real-time langsung melalui sistem website kami
                        </p>
                        <a href="#" class="btn btn-primary py-2 px-4"> <span>Read More</span></a>
                    </div>
                </div>
                <div class="feature-item wow fadeInUp" data-wow-delay="0.6s">
                    <div class="feature-img">
                        <img src="{{ asset('img/feature-7.svg') }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="feature-content p-4">
                        <h4 class="mb-3">Paket diantar sampai ke alamat tujuan</h4>
                        <p class="mb-3">Kami pastikan paket Anda diantar langsung sampai ke alamat tujuan dengan aman
                        </p>
                        <a href="#" class="btn btn-primary py-2 px-4"> <span>Read More</span></a>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-img">
                        <img src="{{ asset('img/feature-4.svg') }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="feature-content p-4">
                        <h4 class="mb-3">Customer Service 24 jam</h4>
                        <p class="mb-3">Tim customer service kami siap membantu dan menjawab pertanyaan Anda selama
                            24 jam penuh</p>
                        <a href="#" class="btn btn-primary py-2 px-4"> <span>Read More</span></a>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-img">
                        <img src="{{ asset('img/feature-5.svg') }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="feature-content p-4">
                        <h4 class="mb-3">Spesialis Ekspedisi Kalimantan Barat</h4>
                        <p class="mb-3">Kami adalah spesialis dalam pengiriman barang ke seluruh wilayah Kalimantan
                            Barat dengan cepat dan aman</p>
                        <a href="#" class="btn btn-primary py-2 px-4"> <span>Read More</span></a>
                    </div>
                </div>
            </div>
            <div class="feature-shaps"></div>
        </div>
    </div>

</x-app>

<script>
    $(document).ready(function() {
        $('.js-example-basic-single').select2();
    });
</script>
