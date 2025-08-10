@extends('layouts.app')
@section('content')
<section id="1">
  <div class="row g-0">
    <div class="col-12 position-relative">
      <img src="img/logo/BG-lelang.png" alt="Banner Lelang" class="img-fluid w-100 baner-img">
      <div class="banner-text position-absolute top-50 start-0 translate-middle-y text-white ps-5">
        <h1 class="display-4 fw-bold">Selamat Datang<br>di Lelang Online</h1>
        <p class="lead">Gabung sekarang dan temukan barang impianmu!</p>
        <a href="#2" class="btn btn-primary mt-3">Mulai Sekarang</a>
      </div>
    </div>
  </div>
</section>
<section id="2" class="py-5 bg-light">
  <div class="container-fluid">
    <div class="row mb-4 text-left ">
      <div class="col">
        <h2 class="fw-bold">Kategori Lukisan</h2>
        <p class="text-muted">Temukan lukisan sesuai minatmu</p>
      </div>
    </div>
    <div class="row text-center">
      <div class="col-6 col-md-3 mb-4">
        <div class="p-4">
          <a href="#">
            <i class="bi bi-brush animate-bounce text-2xl text-indigo-600 fs-4"></i>
          </a>
          <h5 class="fw-semibold user-select-none">Abstrak</h5>
        </div>
      </div>
      <div class="col-6 col-md-3 mb-4">
        <div class="p-4">
          <a href="#">
            <i class="bi bi-image display-4 text-success mb-3 fs-4"></i>
          </a>
          <h5 class="fw-semibold user-select-none">Pemandangan</h5>
        </div>
      </div>
      <div class="col-6 col-md-3 mb-4">
        <div class="p-4">
          <a href="">
            <i class="bi bi-person-lines-fill display-4 text-danger mb-3 fs-4"></i>
          </a>
          <h5 class="fw-semibold user-select-none">Potret</h5>
        </div>
      </div>
      <div class="col-6 col-md-3 mb-4">
        <div class="p-4">
          <a href="">
            <i class="bi bi-stars display-4 text-warning mb-3 fs-4"></i>
          </a>
          <h5 class="fw-semibold user-select-none">Fantasi</h5>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="3" class="py-5 bg-light">
  <div class="container-fluid">
    <!-- Judul dan tombol lihat semua -->
    <div class="row mb-4 align-items-center justify-content-between">
      <div class="col-auto">
        <h2 class="fw-bold mb-0">Lelang Sedang Berlangsung</h2>
      </div>
      <div class="col-auto">
        <a href="semualelamg.html" class="text-decoration-none text-primary d-flex align-items-center">
          <span class="me-2">Lihat semua</span>
          <i class="bi bi-arrow-right-circle-fill fs-5"></i>
        </a>
      </div>
    </div>

    <!-- List kartu lelang -->
    <div class="row">
      <!-- Kartu 1 -->
      <div class="col-6 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="img/lukisan/abstrak.png" class="card-img-top img-fluid rounded-top"
            style="height: 200px; object-fit: cover;" alt="Lukisan Abstrak">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-2">Lukisan Abstrak</h5>
            <ul class="list-unstyled mb-2" style="font-size: 0.9rem;">
              <li><strong>Penawaran:</strong> Rp3.500.000</li>
              <li><strong>Limit:</strong> Rp5.000.000</li>
              <li><strong>Jaminan:</strong> Rp500.000</li>
            </ul>
            <p class="text-muted" style="font-size: 0.85rem; flex-grow: 1;">
              Lukisan ekspresif dengan sapuan warna tebal yang menggambarkan emosi kompleks.
            </p>
            <a href="#" class="btn btn-primary mt-auto w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>

      <!-- Kartu 2 -->
      <div class="col-6 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="img/lukisan/bunga.png" class="card-img-top img-fluid rounded-top"
            style="height: 200px; object-fit: cover;" alt="Lukisan Bunga">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-2">Lukisan Bunga</h5>
            <ul class="list-unstyled mb-2" style="font-size: 0.9rem;">
              <li><strong>Penawaran:</strong> Rp1.250.000</li>
              <li><strong>Limit:</strong> Rp3.000.000</li>
              <li><strong>Jaminan:</strong> Rp300.000</li>
              <li><strong>Waktu Lelang:</strong> 14:00 WIB</li>
            </ul>
            <p class="text-muted" style="font-size: 0.85rem; flex-grow: 1;">
              Lukisan bunga dalam vas klasik yang memancarkan nuansa lembut dan anggun.
            </p>
            <a href="#" class="btn btn-primary mt-auto w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>

      <!-- Kartu 3 -->
      <div class="col-6 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="img/lukisan/pemandangan.png" class="card-img-top img-fluid rounded-top"
            style="height: 200px; object-fit: cover;" alt="Lukisan Pemandangan">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-2">Lukisan Alam</h5>
            <ul class="list-unstyled mb-2" style="font-size: 0.9rem;">
              <li><strong>Penawaran:</strong> Rp2.750.000</li>
              <li><strong>Limit:</strong> Rp4.500.000</li>
              <li><strong>Jaminan:</strong> Rp400.000</li>
              <li><strong>Waktu Lelang:</strong> 14:00 WIB</li>
            </ul>
            <p class="text-muted" style="font-size: 0.85rem; flex-grow: 1;">
              Pemandangan pedesaan dengan langit senja, cocok untuk dekorasi rumah alami.
            </p>
            <a href="#" class="btn btn-primary mt-auto w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>

      <!-- Kartu 4 -->
      <div class="col-6 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="img/lukisan/muka.png" class="card-img-top img-fluid rounded-top"
            style="height: 200px; object-fit: cover;" alt="Lukisan Wajah">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-2">Lukisan Wajah</h5>
            <ul class="list-unstyled mb-2" style="font-size: 0.9rem;">
              <li><strong>Penawaran:</strong> Rp6.000.000</li>
              <li><strong>Limit:</strong> Rp7.500.000</li>
              <li><strong>Jaminan:</strong> Rp750.000</li>
              <li><strong>Waktu Lelang:</strong> 14:00 WIB</li>
            </ul>
            <p class="text-muted" style="font-size: 0.85rem; flex-grow: 1;">
              Potret manusia dengan gaya realis yang menonjolkan detail ekspresi wajah.
            </p>
            <a href="#" class="btn btn-primary mt-auto w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>

      <!-- Kartu 5 -->
      <div class="col-6 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="img/lukisan/muka.png" class="card-img-top img-fluid rounded-top"
            style="height: 200px; object-fit: cover;" alt="Lukisan Wajah">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-2">Lukisan Wajah</h5>
            <ul class="list-unstyled mb-2" style="font-size: 0.9rem;">
              <li><strong>Penawaran:</strong> Rp6.000.000</li>
              <li><strong>Limit:</strong> Rp7.500.000</li>
              <li><strong>Jaminan:</strong> Rp750.000</li>
              <li><strong>Waktu Lelang:</strong> 14:00 WIB</li>
            </ul>
            <p class="text-muted" style="font-size: 0.85rem; flex-grow: 1;">
              Potret manusia dengan gaya realis yang menonjolkan detail ekspresi wajah.
            </p>
            <a href="#" class="btn btn-primary mt-auto w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<section id="4" class="py-5">
  <div class="container-fluid">
    <h2 class="fw-bold text-left mb-5">Pemenang Lelang</h2>
    <div class="row g-4">
      <div class="col-md-3 col-sm-6 col-6">
        <div class="card text-center shadow-sm">
          <img src="img/lukisan/muka.png" class="card-img-top" style="height: 200px; object-fit: cover; " alt=" Pemenang 1">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Rizky Ramadhan</h5>
            <p class="card-text text-muted">Lukisan Senja Laut</p>
            <p class="text-success fw-bold">Rp12.000.000</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-6">
        <div class="card text-center shadow-sm">
          <img src="img/lukisan/muka.png" class="card-img-top" style="height: 200px; object-fit: cover;" alt=" Pemenang 2">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Aulia Salsabila</h5>
            <p class="card-text text-muted">Lukisan Bunga Malam</p>
            <p class="text-success fw-bold">Rp10.500.000</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-6">
        <div class="card text-center shadow-sm">
          <img src="img/lukisan/muka.png" class="card-img-top" style="height: 200px; object-fit: cover;" alt=" Pemenang 3">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Dimas Prasetyo</h5>
            <p class="card-text text-muted">Lukisan Gunung Rinjani</p>
            <p class="text-success fw-bold">Rp9.200.000</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-6">
        <div class="card text-center shadow-sm">
          <img src="img/lukisan/muka.png" class="card-img-top" style="height: 200px; object-fit: cover; " alt=Pemenang 4">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Nadya Fitriani</h5>
            <p class="card-text text-muted">Lukisan Hutan Pagi</p>
            <p class="text-success fw-bold">Rp8.750.000</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="5" class="py-5 bg-light">
  <div class="container-fluid">
    <div class="row mb-4 align-items-center justify-content-between">
      <div class="col-auto">
        <h2 class="fw-bold mb-0">Lelang yang akan datang</h2>
      </div>
      <div class="col-auto">
        <a href="semua-lelang.html" class="text-decoration-none text-primary d-flex align-items-center">
          <span class="me-1">Lihat Semua</span>
          <i class="bi bi-arrow-right-circle-fill fs-5"></i>
        </a>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-6 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="img/lukisan/bunga.png" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Lukisan Abstrak">
          <div class="card-body">
            <h6 class="card-subtitle mb-1">Galeri Seni Bloo</h6>
            <h5 class="card-title fw-bold">Lukisan Abstrak</h5>
            <p class="card-text mb-1">Penawaran Awal<br><strong>Rp5.000.000</strong></p>
            <p class="card-text mb-2">Uang Jaminan<br><strong>Rp1.000.000</strong></p>
            <p class="card-text mb-2">Lukisan bergaya ekspresionis dengan warna kontras. Ukuran 60 x 80 cm.</p>
            <p class="card-text mb-3"><i class="bi bi-geo-alt-fill"></i> Jakarta Selatan</p>
            <a href="#" class="btn btn-primary w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="img/lukisan/bunga.png" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Lukisan Pemandangan">
          <div class="card-body">
            <h6 class="card-subtitle mb-1">Galeri Seni Bloo</h6>
            <h5 class="card-title fw-bold">Lukisan Pemandangan</h5>
            <p class="card-text mb-1">Penawaran Awal<br><strong>Rp3.500.000</strong></p>
            <p class="card-text mb-2">Uang Jaminan<br><strong>Rp800.000</strong></p>
            <p class="card-text mb-2">Pemandangan alam tenang dengan nuansa hijau. Ukuran 100 x 70 cm.</p>
            <p class="card-text mb-3"><i class="bi bi-geo-alt-fill"></i> Bandung</p>
            <a href="#" class="btn btn-primary w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="img/lukisan/bunga.png" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Lukisan Bunga">
          <div class="card-body">
            <h6 class="card-subtitle mb-1">Galeri Seni Bloo</h6>
            <h5 class="card-title fw-bold">Lukisan Bunga</h5>
            <p class="card-text mb-1">Penawaran Awal<br><strong>Rp4.200.000</strong></p>
            <p class="card-text mb-2">Uang Jaminan<br><strong>Rp900.000</strong></p>
            <p class="card-text mb-2">Lukisan bunga matahari cerah dalam pot. Ukuran 90 x 60 cm.</p>
            <p class="card-text mb-3"><i class="bi bi-geo-alt-fill"></i> Surabaya</p>
            <a href="#" class="btn btn-primary w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="img/lukisan/bunga.png" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Lukisan Monokrom">
          <div class="card-body">
            <h6 class="card-subtitle mb-1">Galeri Seni Bloo</h6>
            <h5 class="card-title fw-bold">Lukisan Monokrom</h5>
            <p class="card-text mb-1">Penawaran Awal<br><strong>Rp6.000.000</strong></p>
            <p class="card-text mb-2">Uang Jaminan<br><strong>Rp1.200.000</strong></p>
            <p class="card-text mb-2">Lukisan bergaya minimalis monokrom. Ukuran 110 x 90 cm.</p>
            <p class="card-text mb-3"><i class="bi bi-geo-alt-fill"></i> Yogyakarta</p>
            <a href="#" class="btn btn-primary w-100">Ikut Lelang</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
<section id="6" class="py-5 bg-light">
  <div class="container-fluid px-3 px-md-4">
    <h2 class="fw-bold mb-4">Cara Penawaran Lelang</h2>
    <div class="row g-4">
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0" role="button" data-bs-toggle="modal" data-bs-target="#modalKonvensional">
          <img src="img/penawaran/e-konvensional.png" 
               class="card-img-top" 
               alt="e-Konvensional" 
               style="height:200px; object-fit:contain; background:#f8f9fa;">
          <div class="card-body">
            <h5 class="card-title fw-bold mb-2">e-Konvensional</h5>
            <p class="card-text text-muted mb-0">
              Penawaran dilakukan oleh peserta, dengan jaminan lelang via virtual account...
            </p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0" role="button" data-bs-toggle="modal" data-bs-target="#modalOpenBidding">
          <img src="img/penawaran/open-biding.png" 
               class="card-img-top" 
               alt="Open Bidding" 
               style="height:200px; object-fit:contain; background:#f8f9fa;">
          <div class="card-body">
            <h5 class="card-title fw-bold mb-2">Open Bidding</h5>
            <p class="card-text text-muted mb-0">
              Peserta saling mengetahui penawaran dengan sistem kelipatan nilai...
            </p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0" role="button" data-bs-toggle="modal" data-bs-target="#modalClosedBidding">
          <img src="img/penawaran/clods-bidng.png" 
               class="card-img-top" 
               alt="Closed Bidding" 
               style="height:200px; object-fit:contain; background:#f8f9fa;">
          <div class="card-body">
            <h5 class="card-title fw-bold mb-2">Closed Bidding</h5>
            <p class="card-text text-muted mb-0">
              Peserta mengajukan penawaran tanpa diketahui pihak lain...
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="modal fade" id="modalKonvensional" tabindex="-1" aria-labelledby="modalKonvensionalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalKonvensionalLabel">e-Konvensional</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Lelang yang pengajuan penawarannya dilakukan oleh peserta, namun penyetoran dan pengembalian jaminan lelang menggunakan <em>virtual account</em> sebagaimana mekanisme <strong>e-Auction</strong>.
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalOpenBidding" tabindex="-1" aria-labelledby="modalOpenBiddingLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalOpenBiddingLabel">Open Bidding</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Penawaran terbuka (<em>open bidding</em>) merupakan penawaran yang disampaikan oleh Peserta Lelang dengan sistem kelipatan nilai sesuai kewenangan Pejabat Lelang. Peserta saling mengetahui penawaran yang diajukan.
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalClosedBidding" tabindex="-1" aria-labelledby="modalClosedBiddingLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalClosedBiddingLabel">Closed Bidding</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Penawaran tertutup (<em>closed bidding</em>) merupakan penawaran sesuai nilai yang dikehendaki, tanpa diketahui peserta lain atau pejabat lelang hingga batas waktu penutupan.
      </div>
    </div>
  </div>
</div>


@section('style-css')
<style>
  .card-img-top {
    height: 200px;
    object-fit: contain;
    padding: 10px;
    background-color: #fff;
  }
  .baner-img {
    width: 100vw;
    height: 100vh;
    object-fit: cover;
    display: block;
  }

  @media (max-width: 768px) {
    .baner-img {
      height: 45vh;
    }

    .banner-text h1 {
      font-size: 2rem;
    }

    .banner-text p {
      font-size: 1rem;
    }

    .banner-text {
      padding-right: 1rem;
      padding-left: 1rem;
    }
  }
  /* Animasi teks banner masuk dari kiri */
@keyframes slideInLeft {
  0% {
    opacity: 0;
    transform: translateX(-50px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

.banner-text h1 {
  animation: slideInLeft 1s ease forwards;
}

.banner-text p {
  animation: slideInLeft 1.2s ease forwards;
  animation-delay: 0.3s;
}

/* Animasi tombol banner muncul naik */
@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(20px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.banner-text a.btn {
  animation: fadeInUp 1.5s ease forwards;
  animation-delay: 0.6s;
}

/* Animasi hover pada kartu lelang */
.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Tambahan animasi bounce kecil pada ikon kategori */
@keyframes bounce-small {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10%);
  }
}

#2 .bi {
  animation: bounce-small 2s infinite;
}

</style>
@endsection
@endsection