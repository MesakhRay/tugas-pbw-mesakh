<?php
// 1. Menghitung jumlah data article dari database
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);
$jumlah_article = $hasil1->num_rows;

// 2. Menghitung otomatis semua file foto berawalan 'galeri' di folder yang sama
$daftar_foto = glob("galeri*.{jpg,jpeg,png,JPG,JPEG,PNG}", GLOB_BRACE);
$jumlah_gallery = $daftar_foto ? count($daftar_foto) : 0;
?>

<style>
  .card-hover {
    transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
  }

  .card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 0.5rem 1.25rem rgba(13, 110, 253, 0.25) !important;
    background-color: #cfe2ff;
  }
</style>

<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
  <div class="col">
    <a href="admin.php?page=article" class="text-decoration-none text-dark">
      <div class="card card-hover border border-primary mb-3 shadow-sm" style="max-width: 18rem;">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div class="p-3">
              <h5 class="card-title mb-0"><i class="bi bi-newspaper text-primary"></i> Article</h5>
            </div>
            <div class="p-3">
              <span class="badge rounded-pill text-bg-primary fs-2"><?= $jumlah_article; ?></span>
            </div>
          </div>
        </div>
      </div>
    </a>
  </div>

  <div class="col">
    <a href="admin.php?page=gallery" class="text-decoration-none text-dark">
      <div class="card card-hover border border-primary mb-3 shadow-sm" style="max-width: 18rem;">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div class="p-3">
              <h5 class="card-title mb-0"><i class="bi bi-camera text-primary"></i> Gallery</h5>
            </div>
            <div class="p-3">
              <span class="badge rounded-pill text-bg-primary fs-2"><?= $jumlah_gallery; ?></span>
            </div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
