<?php
// memulai session atau melanjutkan session yang sudah ada
session_start();

// menyertakan code dari file koneksi
include "koneksi.php";

// check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['user'];
    $password = md5($_POST['pass']); // enkripsi md5 supaya sama dengan password di database

    // prepared statement
    $stmt = $conn->prepare("SELECT * FROM user WHERE username=? AND password=?");

    // parameter binding
    $stmt->bind_param("ss", $username, $password);

    // database executes the statement
    $stmt->execute();

    // menampung hasil eksekusi
    $hasil = $stmt->get_result();

    // mengambil baris dari hasil sebagai array asosiatif
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    // check apakah ada baris hasil data user yang cocok
    if (!empty($row)) {
        // simpan variable username dalam session
        $_SESSION['username'] = $username;
        // jika data ada (berhasil), alihkan ke halaman admin
        header("location:admin.php");
        exit;
    } else {
        // jika data tidak ada (gagal), tetap di halaman login
        header("location:login.php");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" />
  </head>
  <body class="bg-primary-subtle">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow rounded-5">
            <div class="card-body p-4">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4 text-primary"></i>
                <p class="mt-2 mb-0 fw-semibold">My Daily Journal</p>
                <hr />
              </div>
              <form action="" method="post">
                <input type="text" name="user" class="form-control my-3 py-2 rounded-4" placeholder="Username" required />
                <input type="password" name="pass" class="form-control my-3 py-2 rounded-4" placeholder="Password" required />
                <div class="text-center my-3 d-grid">
                  <button class="btn btn-primary rounded-4 py-2" type="submit">Login</button>
                </div>
                <div class="text-center">
                  <a href="index2.php" class="text-decoration-none small text-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
