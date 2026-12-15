<?php include "koneksi.php"; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="My Daily Journal untuk mengelola jadwal kuliah dan profil mahasiswa." />
    <title>My Daily Journal</title>

      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" />

    <style>
      html {
        scroll-behavior: smooth;
      }

      section {
        scroll-margin-top: 80px;
      }

      body.theme-dark {
        background-color: #121212 !important;
        color: #f8f9fa;
      }

      body.theme-dark header {
        background-color: #212529 !important;
        color: #f8f9fa !important;
      }

      body.theme-dark main .card,
      body.theme-dark main .card-body,
      body.theme-dark main .card-footer,
      body.theme-dark main .list-group-item,
      body.theme-dark main .bg-white,
      body.theme-dark main .bg-light {
        background-color: #212529 !important;
        color: #f8f9fa !important;
        border-color: #495057 !important;
      }

      body.theme-dark main .text-muted,
      body.theme-dark main .text-secondary {
        color: #adb5bd !important;
      }

      body.theme-dark main .table th,
      body.theme-dark main .table td {
        background-color: transparent !important;
        color: #f8f9fa !important;
      }

      .profile-image {
        width: 250px;
        height: 250px;
        object-fit: cover;
      }

      .scroll-to-top {
        position: fixed;
        right: 1.5rem;
        bottom: 1.5rem;
        z-index: 1030;
        display: none;
        width: 3rem;
        height: 3rem;
        align-items: center;
        justify-content: center;
      }

      .scroll-to-top.is-visible {
        display: flex;
      }
    </style>
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#home">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Buka navigasi">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
            <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
            <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
          </ul>
          <div class="d-flex gap-2 ms-lg-3 my-3 my-lg-0" aria-label="Pengaturan tema">
            <button type="button" class="btn btn-dark" id="darkThemeButton" aria-label="Aktifkan tema gelap" title="Dark">
              <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
            </button>
            <button type="button" class="btn btn-danger" id="lightThemeButton" aria-label="Aktifkan tema terang" title="Light">
              <i class="bi bi-sun-fill" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <header id="home" class="container-fluid bg-primary text-white text-center py-5 shadow-sm">
      <h1 class="display-5 fw-bold">Selamat Datang di Jurnal Harian</h1>
      <p class="lead">Kelola jadwal kuliah dan profil dengan mudah.</p>
      <p class="mb-0" id="currentDateTime" aria-label="Tanggal dan waktu saat ini"></p>
    </header>

        <main class="container my-5">
      <!-- ==================== SECTION ARTICLE (DATABASE) ==================== -->
      <section id="article" class="mb-5 pt-4">
        <h2 class="text-center fw-bold mb-4 border-bottom pb-2">Article</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          while ($row = $hasil->fetch_assoc()) {
          ?>
            <div class="col">
              <div class="card h-100 shadow-sm border-0">
                <?php if (!empty($row['gambar'])) { ?>
                  <img src="img/<?= htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']); ?>" />
                <?php } ?>
                <div class="card-body">
                  <h5 class="card-title fw-bold"><?= htmlspecialchars($row['judul']); ?></h5>
                  <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])); ?></p>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                  <small class="text-muted">
                    <i class="bi bi-clock"></i> <?= htmlspecialchars($row['tanggal']); ?>
                  </small>
                </div>
              </div>
            </div>
          <?php } ?>

          <?php if ($hasil->num_rows == 0) { ?>
            <div class="col-12 text-center text-muted py-4">
              <p class="mb-0">Belum ada artikel yang diterbitkan.</p>
            </div>
          <?php } ?>
        </div>
      </section>

      <!-- ==================== SECTION SCHEDULE (BAGIAN 1: SENIN - RABU) ==================== -->
      <section id="schedule" class="mb-5 pt-4">
        <h2 class="text-center fw-bold mb-4 border-bottom pb-2">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h2>
        <div class="row row-cols-1 row-cols-md-4 g-3 justify-content-center">
          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary text-white text-center fw-bold">Senin</div>
              <ul class="list-group list-group-flush text-center text-md-start">
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-primary">16:20 - 18:00</div>
                  <div>Pendidikan Kewarganegaraan</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Kulino</div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-success text-white text-center fw-bold">Selasa</div>
              <ul class="list-group list-group-flush text-center text-md-start">
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-success">09:30 - 12:00</div>
                  <div>Probabilitas dan Statistik</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang H.3.10</div>
                </li>
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-success">14:10 - 15:50</div>
                  <div>Basis Data</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang D.3.M</div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-danger text-white text-center fw-bold">Rabu</div>
              <ul class="list-group list-group-flush text-center text-md-start">
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-danger">07:00 - 09:30</div>
                  <div>Logika Informatika</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang H.3.2</div>
                </li>
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-danger">14:10 - 15:50</div>
                  <div>Pemrograman Berbasis Web</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang D.2.K</div>
                </li>
              </ul>
            </div>
          </div>

                    <!-- ==================== SECTION SCHEDULE (BAGIAN 2: KAMIS - MINGGU) ==================== -->
          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-warning text-dark text-center fw-bold">Kamis</div>
              <ul class="list-group list-group-flush text-center text-md-start">
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-warning-emphasis">07:00 - 09:30</div>
                  <div>Rekayasa Perangkat Lunak</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang H.3.1</div>
                </li>
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-warning-emphasis">12:30 - 15:00</div>
                  <div>Sistem Operasi</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang H.3.2</div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-info text-white text-center fw-bold">Jumat</div>
              <ul class="list-group list-group-flush text-center text-md-start">
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-info">07:00 - 08:40</div>
                  <div>Basis Data</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang H.5.11</div>
                </li>
                <li class="list-group-item">
                  <div class="fw-bold fs-6 text-info">12:30 - 14:10</div>
                  <div>Technopreneurship</div>
                  <div class="text-muted small"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ruang H.4.3</div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-light">
              <div class="card-header bg-secondary text-white text-center fw-bold">Sabtu</div>
              <div class="card-body d-flex align-items-center justify-content-center">
                <p class="text-muted fst-italic mb-0">Tidak Ada Jadwal</p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-light">
              <div class="card-header bg-dark text-white text-center fw-bold">Minggu</div>
              <div class="card-body d-flex align-items-center justify-content-center">
                <p class="text-muted fst-italic mb-0">Tidak Ada Jadwal</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== SECTION PROFILE ==================== -->
      <section id="profile" class="pt-4 mb-5">
        <h2 class="text-center fw-bold mb-4 border-bottom pb-2">Profil Mahasiswa</h2>
        <div class="row align-items-center justify-content-center bg-white p-4 shadow-sm rounded-4 border">
          <div class="col-12 col-md-4 text-center mb-4 mb-md-0">
            <img src="image_b55aa8.jpg" alt="Foto profil Mesakh Raysasmono" class="profile-image rounded-circle img-thumbnail shadow" />
          </div>
          <div class="col-12 col-md-8">
            <div class="card border-0">
              <div class="card-body text-center">
                <h3 class="card-title fw-bold text-primary mb-0">Mesakh Raysasmono</h3>
                <p class="text-muted fst-italic mb-4">Mahasiswa Teknik Informatika</p>
                <div class="table-responsive">
                  <table class="table table-sm table-borderless w-auto mx-auto text-start align-middle mb-0">
                    <tbody>
                      <tr>
                        <th scope="row" class="text-end pe-3 text-secondary">NIM</th>
                        <td class="fw-semibold">: A11.2025.16213</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-end pe-3 text-secondary">Program Studi</th>
                        <td class="fw-semibold">: Teknik Informatika</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-end pe-3 text-secondary">Email</th>
                        <td class="fw-semibold">: 1112516213@mhs.dinus.ac.id</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-end pe-3 text-secondary">Telepon</th>
                        <td class="fw-semibold">: +62 813 800 1424</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-end pe-3 text-secondary">Alamat</th>
                        <td class="fw-semibold">: Jl. BSB Boulevard, Pesantren, Kec. Mijen, Kota Semarang, Jawa Tengah 50212</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>


        <footer class="text-center p-3 bg-primary text-white mt-auto">
  <div>
    <a href="https://instagram.com_" target="_blank"><i class="bi bi-instagram h2 p-2 text-white"></i></a>
  </div>
  <div>Mesakh Raysasmono &copy; 2026</div>
</footer>


    <button type="button" class="btn btn-danger rounded-circle scroll-to-top" id="scrollToTop" aria-label="Kembali ke atas" title="Kembali ke atas">
      <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

             <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
      <script>

      const dateTimeDisplay = document.getElementById("currentDateTime");
      const darkThemeButton = document.getElementById("darkThemeButton");
      const lightThemeButton = document.getElementById("lightThemeButton");
      const scrollToTopButton = document.getElementById("scrollToTop");

      function updateDateTime() {
        const now = new Date();
        const pad = (value) => String(value).padStart(2, "0");
        dateTimeDisplay.textContent = `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
      }

      darkThemeButton.addEventListener("click", () => {
        document.body.classList.add("theme-dark");
      });

      lightThemeButton.addEventListener("click", () => {
        document.body.classList.remove("theme-dark");
      });

      window.addEventListener("scroll", () => {
        scrollToTopButton.classList.toggle("is-visible", window.scrollY > 250);
      }, { passive: true });

      scrollToTopButton.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      updateDateTime();
      window.setInterval(updateDateTime, 1000);
</script>
  </body>
</html>
