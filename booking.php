<?php
require_once 'auth.php';
wajibAdmin();
error_reporting(E_ALL & ~E_WARNING);
require_once 'config.php';
$db = new Database();

$pesan = '';

if (isset($_POST['kirim'])) {
    $nama       = trim($_POST['nama']);
    $hp         = trim($_POST['hp']);
    $barangId   = (int)$_POST['barang_id'];
    $jumlah     = (int)$_POST['jumlah'];
    $tglAcara   = $_POST['tgl_acara'];
    $tglKembali = $_POST['tgl_kembali'];

    $barang = $db->get("barang", ['id' => $barangId]);

    if (!$barang) {
        $pesan = "Barang tidak ditemukan.";
    } elseif ($jumlah <= 0) {
        $pesan = "Jumlah harus lebih dari 0.";
    } elseif ($tglKembali < $tglAcara) {
        $pesan = "Tanggal kembali tidak boleh sebelum tanggal acara.";
    } else {
        $rows = $db->sql("
            SELECT COALESCE(SUM(jumlah), 0) AS terpakai
            FROM sewa
            WHERE barang_id = $barangId
              AND tgl_acara <= '$tglKembali'
              AND tgl_kembali >= '$tglAcara'
              AND status NOT IN ('Ditolak', 'Selesai')
        ");
        $sisa = $barang['stok'] - (int)$rows[0]['terpakai'];

        if ($jumlah > $sisa) {
            $pesan = "Maaf, stok tidak cukup pada tanggal tersebut. Sisa stok: $sisa";
        } else {
            $penyewa = $db->get("penyewa", ['nama' => $nama, 'hp' => $hp]);
            if (!$penyewa) {
                $db->insert("penyewa", ['nama' => $nama, 'hp' => $hp, 'alamat' => '']);
                $penyewa = $db->get("penyewa", ['nama' => $nama, 'hp' => $hp]);
            }

            $hari  = (strtotime($tglKembali) - strtotime($tglAcara)) / 86400 + 1;
            $total = $jumlah * $barang['harga_sewa'] * $hari;

            $db->insert("sewa", [
                'penyewa_id'  => $penyewa['id'],
                'barang_id'   => $barangId,
                'jumlah'      => $jumlah,
                'tgl_acara'   => $tglAcara,
                'tgl_kembali' => $tglKembali,
                'total'       => $total,
                'status'      => 'Menunggu',
            ]);
            $pesan = "Permintaan sewa terkirim. Mohon tunggu konfirmasi dari admin.";
        }
    }
}

$barangList = $db->show("barang");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Sewa Alat Nikahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  body, h1, h2, h3, h4, h5, h6, p, a, label, input, select, button, .btn, td, th {
  font-family: 'Poppins', sans-serif !important;
}
  body {
    background: url('assets/img/latar.jpeg') center/cover no-repeat fixed;
    min-height: 100vh;
    margin: 0;
    position: relative;
  }
  body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(40, 25, 15, 0.5);
    z-index: 0;
    pointer-events: none;
  }
  .container {
    position: relative;
    z-index: 1;
  }
  .card {
    background: rgba(255, 255, 255, 0.96);
    border: none;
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
</style>
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 640px;">
  <h1 class="h3 mb-1 text-white">Booking Sewa Alat Nikahan</h1>
<p class="text-white mb-4">Isi data di bawah, lalu admin akan mengonfirmasi permintaan sewa Anda lewat WhatsApp.</p>

  <?php if ($pesan): ?>
    <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
  <?php endif; ?>

  <form method="post" class="card card-body">
    <div class="mb-2"><label class="form-label">Nama</label>
      <input name="nama" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">No HP</label>
      <input name="hp" class="form-control"></div>
    <div class="mb-2"><label class="form-label">Barang</label>
      <select name="barang_id" class="form-select" required>
        <?php foreach ($barangList as $b): ?>
          <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama']) ?> — Rp <?= number_format($b['harga_sewa'], 0, ',', '.') ?>/hari</option>
        <?php endforeach; ?>
      </select></div>
    <div class="mb-2"><label class="form-label">Jumlah</label>
      <input name="jumlah" type="number" min="1" class="form-control" required></div>
      <div class="small mt-1" style="color:#7a5230;">Total: <strong id="total-harga">Rp 0</strong></div>
    <div class="row">
      <div class="col mb-2"><label class="form-label">Tanggal acara</label>
        <input type="date" name="tgl_acara" class="form-control" required></div>
      <div class="col mb-2"><label class="form-label">Tanggal kembali</label>
        <input type="date" name="tgl_kembali" class="form-control" required></div>
    </div>
    <button type="submit" name="kirim" class="btn btn-elegan mt-2">Kirim permintaan</button>
  </form>
    <div class="mt-3">
    <a href="index.php" class="btn btn-elegan">← Kembali ke Beranda</a>
  </div>
</div>
  <script>
    const hargaBarang = {
      <?php foreach ($barangList as $b): ?>
        "<?= $b['id'] ?>": <?= (int)$b['harga_sewa'] ?>,
      <?php endforeach; ?>
    };

    const selBarang = document.querySelector('select[name="barang_id"]');
    const inpJumlah = document.querySelector('input[name="jumlah"]');
    const inpAcara = document.querySelector('input[name="tgl_acara"]');
    const inpKembali = document.querySelector('input[name="tgl_kembali"]');
    const outTotal = document.getElementById('total-harga');

    function hitungTotal() {
      const harga = hargaBarang[selBarang.value] || 0;
      const jumlah = parseInt(inpJumlah.value) || 0;
      let hari = 0;
      if (inpAcara.value && inpKembali.value) {
        const selisih = (new Date(inpKembali.value) - new Date(inpAcara.value)) / 86400000;
        hari = selisih >= 0 ? selisih + 1 : 0;
      }
      outTotal.textContent = 'Rp ' + (harga * jumlah * hari).toLocaleString('id-ID');
    }

    [selBarang, inpJumlah, inpAcara, inpKembali].forEach(function (el) {
      el.addEventListener('input', hitungTotal);
      el.addEventListener('change', hitungTotal);
    });
    hitungTotal();
  </script>
</body>
</html>