<?php
require_once 'config.php';
$db = new Database();
$barang = $db->show("barang");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog | Sewa Alat Nikahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      margin: 0;
      background: url('assets/img/latar.jpeg') center/cover no-repeat fixed;
    }
    .wadah {
      min-height: 100vh;
      background: rgba(40, 25, 15, 0.45);
      padding: 2rem 0;
    }
    .judul {
      color: #fff;
      font-weight: 700;
    }
    .kartu-barang {
      background: rgba(255, 255, 255, 0.96);
      border: none;
      border-radius: 1rem;
      overflow: hidden;
      height: 100%;
    }
    .kartu-barang img {
      height: 180px;
      width: 100%;
      object-fit: cover;
    }
    .btn-elegan {
      background: #7a5230;
      color: #fff;
      border: 1px solid #7a5230;
      padding: 0.7rem 1.8rem;
      border-radius: 2rem;
      text-decoration: none;
      display: inline-block;
    }
    .btn-elegan:hover {
      background: #5c3d22;
      border-color: #5c3d22;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="wadah">
  <div class="container">
    <h1 class="judul h3 mb-4">Katalog Alat Nikahan</h1>

    <div class="row g-3">
      <?php foreach ($barang as $b): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card kartu-barang">
          <img src="foto_nikah/<?= htmlspecialchars($b['foto'] ?: 'kosong.jpg') ?>"
               alt="<?= htmlspecialchars($b['nama']) ?>"
               onerror="this.style.display='none'">
          <div class="card-body">
            <h2 class="h6 mb-2"><?= htmlspecialchars($b['nama']) ?></h2>
            <p class="mb-1 small">Stok tersedia: <?= $b['stok'] ?></p>
            <p class="mb-0 small">Rp <?= number_format($b['harga_sewa'], 0, ',', '.') ?> / hari</p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">
      <a href="booking.php" class="btn-elegan">Booking sekarang</a>
      <a href="index.php" class="btn-elegan">← Beranda</a>
    </div>
  </div>
</div>
</body>
</html>