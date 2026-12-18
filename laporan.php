<?php
require_once 'auth.php';
wajibAdmin();
error_reporting(E_ALL & ~E_WARNING);
require_once 'config.php';
$db = new Database();

$namaBulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

$rekap = $db->sql("
    SELECT DATE_FORMAT(dibuat_pada, '%Y-%m') AS bulan,
           COUNT(*) AS jumlah_transaksi,
           COALESCE(SUM(total), 0) AS pemasukan,
           COALESCE(SUM(denda), 0) AS denda
    FROM sewa
    WHERE status <> 'Ditolak'
    GROUP BY bulan
    ORDER BY bulan DESC
");

$totalTransaksi = 0; $totalPemasukan = 0; $totalDenda = 0;
foreach ($rekap as $r) {
    $totalTransaksi += $r['jumlah_transaksi'];
    $totalPemasukan += $r['pemasukan'];
    $totalDenda     += $r['denda'];
}

$judul = 'Laporan Pemasukan';
$menuAktif = 'laporan';
require 'layout_atas.php';
?>

<div class="card">
  <div class="card-body">
    <table class="table table-striped mb-0">
      <tr>
        <th>No</th><th>Bulan</th><th>Jumlah transaksi</th>
        <th>Pemasukan sewa</th><th>Denda</th><th>Total</th><th>Opsi</th>
      </tr>
      <?php $n = 0; foreach ($rekap as $r):
        $n++;
        [$tahun, $bulanAngka] = explode('-', $r['bulan']);
        $label = $namaBulan[(int)$bulanAngka] . ' ' . $tahun;
      ?>
      <tr>
        <td><?= $n ?></td>
        <td><?= $label ?></td>
        <td><?= $r['jumlah_transaksi'] ?></td>
        <td>Rp <?= number_format($r['pemasukan'], 0, ',', '.') ?></td>
        <td>Rp <?= number_format($r['denda'], 0, ',', '.') ?></td>
        <td><strong>Rp <?= number_format($r['pemasukan'] + $r['denda'], 0, ',', '.') ?></strong></td>
        <td><a href="edit_total.php?bulan=<?= $r['bulan'] ?>" class="btn btn-sm btn-elegan">Edit total</a></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($rekap)): ?>
      <tr><td colspan="7" class="text-center text-muted">Belum ada data pemasukan.</td></tr>
      <?php endif; ?>
      <tr class="fw-bold">
        <td colspan="2">Total keseluruhan</td>
        <td><?= $totalTransaksi ?></td>
        <td>Rp <?= number_format($totalPemasukan, 0, ',', '.') ?></td>
        <td>Rp <?= number_format($totalDenda, 0, ',', '.') ?></td>
        <td colspan="2">Rp <?= number_format($totalPemasukan + $totalDenda, 0, ',', '.') ?></td>
      </tr>
    </table>
  </div>
</div>

<?php require 'layout_bawah.php'; ?>