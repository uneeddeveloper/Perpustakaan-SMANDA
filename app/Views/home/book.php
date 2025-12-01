<?= $this->extend('layouts/home_layout') ?>

<?= $this->section('head') ?>
<title>Buku</title>
<style>
  /* Style untuk cover buku */
  .book-cover {
    height: 250px;
    background-size: cover;
    background-position: center;
  }

  /* Membatasi tinggi card agar sama */
  .book-card {
    min-height: 100%;
  }

  /* Membuat judul buku lebih rapih */
  .book-title {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    min-height: 3.25rem;
    /* agar tinggi judul konsisten */
  }

  /* Styling badge kategori (jika ingin ditambah) */
  .book-category-badge {
    font-size: 0.85rem;
    margin-right: 0.25rem;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('back'); ?>
<!-- Navbar Transparan Fixed -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top" style="background: transparent; backdrop-filter: blur(10px); z-index: 1000;">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= base_url(); ?>">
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

<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-body">
    <div class="row mb-4 align-items-center">
      <div class="col-12 col-lg-5">
        <h5 class="card-title fw-semibold mb-0">Daftar Buku</h5>
      </div>
      <div class="col-12 col-lg-7">
        <form action="" method="get" class="d-flex justify-content-lg-end">
          <div class="input-group" style="max-width: 300px;">
            <input
              type="text"
              class="form-control"
              name="search"
              value="<?= esc($search ?? ''); ?>"
              placeholder="Cari buku"
              aria-label="Cari buku"
              aria-describedby="searchButton" />
            <button class="btn btn-outline-secondary" type="submit" id="searchButton">Cari</button>
          </div>
        </form>
      </div>
    </div>
    <div class="row g-3">
      <?php if (empty($books)) : ?>
        <div class="col-12">
          <h4 class="text-center">Buku tidak ditemukan</h4>
        </div>
      <?php endif; ?>
      <?php foreach ($books as $book) : ?>
        <?php
        $coverImageFilePath = BOOK_COVER_URI . $book['book_cover'];
        $coverUrl = base_url((!empty($book['book_cover']) && file_exists($coverImageFilePath)) ? $coverImageFilePath : BOOK_COVER_URI . DEFAULT_BOOK_COVER);
        ?>
        <div class="col-sm-12 col-xl-3">
          <div class="card overflow-hidden rounded-2 book-card">
            <a href="#" class="text-decoration-none text-dark">
              <div class="card-img-top book-cover" style="background-image: url('<?= $coverUrl; ?>');"></div>
              <div class="card-body pt-3 px-4 pb-4">
                <h6 class="book-title">
                  <?= esc(substr($book['title'], 0, 64)) . ((strlen($book['title']) > 64) ? '...'  : '') . " ({$book['year']})"; ?>
                </h6>
                <!-- Contoh jika ada kategori, bisa ditampilkan di sini -->
                <?php if (!empty($book['category_name'])) : ?>
                  <span class="badge bg-primary book-category-badge"><?= esc($book['category_name']); ?></span>
                <?php endif; ?>
                <h6>Tahun: <?= $book['year']; ?></h6>
                <h6>Pengarang: <?= $book['author']; ?></h6>
                <h6>Penerbit: <?= $book['publisher']; ?></h6>
                <h7>Kategori: <?= $book['category']; ?></h7><br>
                <h7>Rak: <?= $book['rack']; ?>, Lantai <?= $book['floor']; ?></h7>
              </div>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="col-12 mt-3">
        <?= $pager->links('books', 'my_pager'); ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>