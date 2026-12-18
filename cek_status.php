<?php
require_once 'config.php';
$db = new Database();

$hasil = [];
$hp = '';
if (isset($_GET['hp']) && trim($_GET['hp']) !== '') {
    $hp = trim($_GET['hp']);
    $aman = addslashes($hp);
    $hasil = $db->sql("
        SELECT b.nama AS barang, s.jumlah, s.tgl_acara, s.tgl_kembali, s.status
        FROM sewa s
        JOIN penyewa p ON p.id = s.penyewa_id
        JOIN barang b ON b.id = s.barang_id
        WHERE p.hp = '$aman'
        ORDER BY s.id DESC
    ");
}

$keterangan = [
    'Menunggu' => ['warning',   'Menunggu konfirmasi dari admin'],
    'Disewa'   => ['success',   'Disetujui, silakan ambil sesuai tanggal acara'],
    'Ditolak'  => ['danger',    'Ditolak, silakan hubungi kami untuk info lebih lanjut'],
    'Selesai'  => ['secondary', 'Sewa sudah selesai, terima kasih'],
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cek Status Booking | Sewa Alat Nikahan</title>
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
    .btn-elegan {
      background: #7a5230;
      color: #fff;
      border: 1px solid #7a5230;
      border-radius: 2rem;
      padding: 0.6rem 1.6rem;
      text-decoration: none;
      display: inline-block;
    }
    .btn-elegan:hover { background: #5c3d22; border-color: #5c3d22; color: #fff; }
    .kartu { background: rgba(255, 255, 255, 0.96); border: none; border-radius: 1rem; }
  </style>
</head>
<body>
<div class="wadah">
  <div class="container" style="max-width: 800px;">
    <h1 class="h3 mb-3 text-white">Cek Status Booking</h1>

    <form method="get" class="card kartu card-body mb-4">
      <label class="form-label">No HP yang dipakai saat booking</label>
      <div class="input-group">
        <input name="hp" class="form-control" value="<?= htmlspecialchars($hp) ?>" placeholder="Contoh: 081234567890" required>
        <button class="btn btn-elegan">Cek</button>
      </div>
    </form>

    <?php if ($hp !== ''): ?>
      <?php if (empty($hasil)): ?>
        <div class="alert alert-info">Belum ada booking dengan nomor tersebut.</div>
      <?php else: ?>
        <div class="card kartu card-body">
          <table class="table mb-0">
            <tr>
              <th>Barang</th><th>Jumlah</th><th>Tgl Acara</th><th>Tgl Kembali</th><th>Status</th>
            </tr>
            <?php foreach ($hasil as $h):
              $k = $keterangan[$h['status']] ?? ['secondary', $h['status']]; ?>
            <tr>
              <td><?= htmlspecialchars($h['barang']) ?></td>
              <td><?= $h['jumlah'] ?></td>
              <td><?= $h['tgl_acara'] ?></td>
              <td><?= $h['tgl_kembali'] ?></td>
              <td>
                <span class="badge text-bg-<?= $k[0] ?>"><?= $h['status'] ?></span>
                <div class="small text-muted mt-1"><?= $k[1] ?></div>
              </td>
            </tr>
            <?php endforeach; ?>
          </table>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <p class="mt-4"><a href="index.php" class="btn-elegan">← Beranda</a></p>
  </div>
</div>
</body>
</html>