<?php
require_once 'auth.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (($_SESSION['role'] ?? '') === 'admin') {
    header("Location: starter.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang | Sewa Alat Nikahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
  <style>
    body, h1, h2, h3, h4, h5, h6, p, a, label, input, select, button, .btn, td, th {
  font-family: 'Poppins', sans-serif !important;
}
    html {
  background: url('assets/img/latar.jpeg') center/cover no-repeat fixed;
}

body {
  font-family: 'Lato', sans-serif;
  min-height: 100vh;
  color: #fff;
  background: transparent;
  position: relative;
}

/* lapisan gelap di atas foto, di belakang konten */
body::before {
  content: "";
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.55);
  z-index: 0;
  pointer-events: none;
}

.container {
  position: relative;
  z-index: 1;
}
    .judul {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #b37e4a;
    }
    .garis {
      width: 80px;
      height: 2px;
      background: #a46a12;
      margin: 0 auto 1.5rem;
    }
        .btn-elegan,
    .btn-outline-elegan {
    background: #7a5230;
    color: #fff;
    border: 1px solid #7a5230;
    padding: 0.7rem 1.8rem;
    border-radius: 2rem;
    letter-spacing: 0.5px;
    text-decoration: none;
    }
    .btn-elegan:hover,
    .btn-outline-elegan:hover {
    background: #5c3d22;
    border-color: #5c3d22;
    color: #fff;
    }
    .btn-outline-elegan:hover { background: #ce6a18a8; color: #fff; }
    .login-pojok {
      position: absolute;
      top: 1rem;
      right: 1.5rem;
      font-size: 0.9rem;
      color: #af5f19;
      text-decoration: none;
    }
    .login-pojok:hover { text-decoration: underline; }
    
    h1, h2, h3, .judul {
  font-family: 'Cormorant Garamond', serif !important;
}
  </style>
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="login-pojok">
      Halo, <?= htmlspecialchars($_SESSION['nama'] ?? $_SESSION['username']) ?> |
      <a href="logout.php" class="login-pojok" style="position:static;">Logout</a>
    </div>
  <?php else: ?>
    <div class="login-pojok">
      <a href="login.php" class="login-pojok" style="position:static;">Login</a> |
      <a href="register.php" class="login-pojok" style="position:static;">Daftar</a>
    </div>
  <?php endif; ?>

  <div class="container d-flex flex-column justify-content-center align-items-center text-center" style="min-height:100vh;">
    <h1 class="judul display-4 mb-2">Sewa Alat Nikahan</h1>
    <div class="garis"></div>
    <p class="lead mb-5" style="max-width:520px; font-weight:300;">
      Kursi, tenda, meja, dan perlengkapan acara untuk hari istimewa Anda.
    </p>
    <div class="d-flex flex-wrap gap-3 justify-content-center">
      <a href="katalog.php" class="btn btn-elegan">Lihat Katalog</a>
      <a href="booking.php" class="btn btn-outline-elegan">Booking</a>
      <a href="cek_status.php" class="btn-elegan">Cek Status</a>
    </div>
  </div>
  <style>
  .kontak-admin {
    position: fixed;
    bottom: 20px;
    left: 20px;
    background: #7a5230;
    color: #fff;
    padding: 10px 18px;
    border-radius: 30px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    z-index: 999;
  }
  .kontak-admin:hover {
    background: #5c3d22;
    color: #fff;
  }
</style>

<a href="https://wa.me/6285184618598" target="_blank" class="kontak-admin">
  Kontak Admin
</a>
</body>
</html>