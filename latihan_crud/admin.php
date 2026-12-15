<?php
// memulai session atau melanjutkan session yang sudah ada
session_start();

// menyertakan code dari file koneksi
include "koneksi.php";

// check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" />

    <style>
      body.theme-dark {
        background-color: #121212 !important;
        color: #f8f9fa !important;
      }

      body.theme-dark nav.navbar,
      body.theme-dark footer {
        background-color: #212529 !important;
      }

      body.theme-dark .card,
      body.theme-dark .card-body,
      body.theme-dark .modal-content {
        background-color: #212529 !important;
        color: #f8f9fa !important;
        border-color: #495057 !important;
      }

      body.theme-dark .card-hover:hover {
        background-color: #2b3035 !important;
      }

      body.theme-dark .table {
        color: #f8f9fa !important;
        border-color: #495057 !important;
      }

      body.theme-dark .table th,
      body.theme-dark .table td {
        background-color: #212529 !important;
        color: #f8f9fa !important;
        border-color: #495057 !important;
      }

      body.theme-dark .text-dark {
        color: #f8f9fa !important;
      }

      body.theme-dark .text-muted {
        color: #adb5bd !important;
      }

      body.theme-dark .form-control {
        background-color: #2b3035 !important;
        color: #f8f9fa !important;
        border-color: #495057 !important;
      }
    </style>
  </head>
  <body class="min-vh-100 d-flex flex-column bg-light">
        <script>
      if (localStorage.getItem("adminTheme") === "dark") {
        document.body.classList.add("theme-dark");
      }
    </script>

    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm navbar-dark bg-primary sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" target="_blank" href="index2.php">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-sm-center">
            <li class="nav-item">
              <a class="nav-link text-white" href="admin.php?page=dasbord">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="admin.php?page=article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="admin.php?page=gallery">Gallery</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($_SESSION['username']); ?>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </li>
          </ul>
          <div class="d-flex gap-2 ms-sm-3 my-2 my-sm-0" aria-label="Pengaturan tema">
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
    <!-- nav end -->

    <!-- content begin -->
    <section id="content" class="p-5 flex-grow-1">
      <div class="container">
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        } else {
            $page = "dasbord";
        }

        $judul_halaman = ($page == "dasbord") ? "Dashboard" : ucfirst($page);
        echo '<h4 class="lead display-6 pb-2 border-bottom border-primary-subtle">' . $judul_halaman . '</h4>';
        include($page . ".php");
        ?>
      </div>
    </section>
    <!-- content end -->

    <!-- footer begin -->
    <footer class="text-center p-3 bg-primary text-white mt-auto">
      <div>
        <a href="https://instagram.com_" target="_blank"><i class="bi bi-instagram h2 p-2 text-white"></i></a>
      </div>
      <div>Mesakh Raysasmono &copy; 2026</div>
    </footer>
    <!-- footer end -->

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
          <script>
      const darkThemeButton = document.getElementById("darkThemeButton");
      const lightThemeButton = document.getElementById("lightThemeButton");

      darkThemeButton.addEventListener("click", () => {
        document.body.classList.add("theme-dark");
        localStorage.setItem("adminTheme", "dark");
      });

      lightThemeButton.addEventListener("click", () => {
        document.body.classList.remove("theme-dark");
        localStorage.setItem("adminTheme", "light");
      });
    </script>
  </body>
</html>

  </body>
</html>
