<?= $this->extend('layouts/home_layout') ?>

<?= $this->section('head') ?>
<title>Home</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Navbar Transparan Fixed -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top" style="background: transparent; backdrop-filter: blur(10px); z-index: 1000;">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      📚 SMANDA
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center gap-2">
        <li class="nav-item">
          <a class="nav-link" href="#visi-misi">Visi & Misi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#ekstrakurikuler">Ekstrakurikuler</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#kontak">Kontak</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('login'); ?>" class="btn btn-primary btn-sm">Login</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('book'); ?>" class="btn btn-outline-primary btn-sm">Daftar Buku</a>
        </li>
      </ul>
    </div>
  </div>
</nav>


<!-- Hero Section -->
<section class="px-4 pt-5 text-center border-bottom">
  <h1 class="display-4 fw-bold text-body-emphasis">E-Perpustakaan<span class="text-primary"> SMANDA</span></h1>
  <div class="col-lg-6 mx-auto">
    <p class="lead mb-4">Selamat datang di E-Perpustakaan SMAN 2. Temukan koleksi buku digital terbaik untuk memperluas wawasan, membangun imajinasi, dan meningkatkan pengetahuan Anda kapan pun dan di mana pun.</p>

    <!-- CTA -->
    <a href="<?= base_url('book'); ?>" class="btn btn-primary btn-lg px-4">📚 Ayo Membaca!</a>
  </div>


</section>


<!-- Tentang Sekolah -->
<div class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="<?= base_url('assets/images/perpustakaan.jpg'); ?>" alt="Profil Sekolah" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold mb-3">Tentang Sekolah Kami</h2>
      <p class="text-muted">Sekolah kami adalah institusi pendidikan yang berdedikasi untuk mencetak generasi yang cerdas, berkarakter, dan siap menghadapi tantangan masa depan. Dengan lingkungan belajar yang kondusif dan tenaga pendidik profesional, kami terus berinovasi dalam metode pembelajaran agar siswa dapat berkembang secara optimal.</p>
      <p class="text-muted">Kami percaya bahwa pendidikan adalah kunci kesuksesan, dan kami berkomitmen untuk memberikan pengalaman belajar terbaik bagi setiap siswa.</p>
    </div>
  </div>
</div>
<section id="visi-misi" class="py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Visi & Misi</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <h5 class="fw-semibold">Visi</h5>
        <p class="text-muted">Menjadi sekolah unggulan yang mencetak generasi cerdas, berakhlak mulia, dan berwawasan global.</p>

        <h5 class="fw-semibold mt-4">Misi</h5>
        <ul class="text-muted">
          <li>Mengembangkan potensi peserta didik secara optimal melalui pembelajaran aktif dan kreatif.</li>
          <li>Menanamkan nilai-nilai moral dan karakter dalam kehidupan sehari-hari.</li>
          <li>Mendorong pemanfaatan teknologi informasi dalam proses pembelajaran.</li>
          <li>Menumbuhkan semangat berprestasi dalam bidang akademik dan non-akademik.</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section id="ekstrakurikuler" class="bg-light py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Ekstrakurikuler</h2>
    <p class="text-muted mb-4">SMANDA menyediakan berbagai kegiatan ekstrakurikuler untuk menyalurkan minat dan bakat siswa.</p>
    <div class="row">
      <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Paskibra</h5>
            <p class="card-text text-muted">Melatih kedisiplinan dan kepemimpinan melalui kegiatan baris-berbaris dan upacara.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Pramuka</h5>
            <p class="card-text text-muted">Membentuk karakter mandiri, kerja sama, dan cinta alam melalui kegiatan kepramukaan.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Seni Musik & Tari</h5>
            <p class="card-text text-muted">Mengembangkan potensi seni melalui pertunjukan musik tradisional dan modern.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Karya Ilmiah Remaja</h5>
            <p class="card-text text-muted">Menumbuhkan semangat penelitian dan inovasi di kalangan siswa.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="testimoni" class="py-5">
  <div class="container text-center">

  </div>
</section>
<section id="kontak">
  <!-- Footer -->
  <footer class="custom-footer text-white">
    <div class="footer-content">
      <div class="footer-column">
        <img src="<?= base_url('assets/images/logo_sekolah.png') ?>" alt="Logo" width="70" class="mb-2">
        <p class="fw-bold">Pusat Perbukuan</p>
        <p>Badan Standar, Kurikulum, dan Asesmen Pendidikan<br>Kementerian Pendidikan Dasar dan Menengah</p>
      </div>

      <div class="footer-column">
        <h6>Peta Situs</h6>
        <ul class="list-unstyled">
          <li><a href="#">Beranda</a></li><br>
          <li><a href="#visi-misi">Visi & Misi</a></li><br>
          <li><a href="#ekstrakurikuler">Ekstrakurikuler</a></li><br>
          <li><a href="#kontak">Kontak</a></li>

        </ul>
      </div>

      <div class="footer-column">
        <h6>Kontak Kami</h6>
        <p><i class="bi bi-geo-alt-fill me-2"></i><a href="https://maps.app.goo.gl/xM4Gt3DDLpL3s6kD7" class="text-white text-decoration-none">Jl. Raya Desa Kapur Gg. Pendidikan Kec. Sungai Raya, Kubu Raya</a></p>
        <p><i class="bi bi-telephone-fill me-2"></i>085252003333</p>
        <p><i class="bi bi-envelope-fill me-2"></i>sma.n.2.sungairaya@gmail.com</p>
        <p><i class="bi bi-instagram me-2"></i><a href="https://www.instagram.com/smandasera_official?igsh=dW5kbW9zaDJkMzEx" class="text-white text-decoration-none">@smanda_official</a></p>
      </div>
    </div>


  </footer>
</section>



<?= $this->endSection() ?>