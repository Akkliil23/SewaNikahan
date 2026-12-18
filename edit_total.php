<?php
require_once 'auth.php';
wajibAdmin();
error_reporting(E_ALL & ~E_WARNING);
require_once 'config.php';
$db = new Database();

$bulan = addslashes($_GET['bulan'] ?? date('Y-m'));

if (isset($_POST['simpan'])) {
    foreach (($_POST['total'] ?? []) as $id => $total) {
        $db->save("sewa", [
            'total' => (int)$total,
            'denda' => (int)($_POST['denda'][$id] ?? 0),
        ], ['id' => (int)$id]);
    }
    header("Location: edit_total.php?bulan=$bulan");
    exit;
}

$data = $db->sql("
    SELECT s.id, p.nama AS penyewa, b.nama AS barang, s.total, s.denda, s.status
    FROM sewa s
    JOIN penyewa p ON p.id = s.penyewa_id
    JOIN barang b ON b.id = s.barang_id
    WHERE DATE_FORMAT(s.dibuat_pada, '%Y-%m') = '$bulan'
      AND s.status <> 'Ditolak'
    ORDER BY s.id
");

$judul = 'Edit Total ' . $bulan;
$menuAktif = 'laporan';
require 'layout_atas.php';
?>

<div class="card">
  <div class="card-body">
    <form method="post">
      <table class="table table-striped">
        <tr>
          <th>Penyewa</th><th>Barang</th><th>Status</th>
          <th>Total (Rp)</th><th>Denda (Rp)</th>
        </tr>
        <?php foreach ($data as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['penyewa']) ?></td>
          <td><?= htmlspecialchars($d['barang']) ?></td>
          <td><?= $d['status'] ?></td>
          <td><input type="number" min="0" name="total[<?= $d['id'] ?>]" value="<?= $d['total'] ?>" class="form-control"></td>
          <td><input type="number" min="0" name="denda[<?= $d['id'] ?>]" value="<?= $d['denda'] ?>" class="form-control"></td>
        </tr>
        <?php endforeach; ?>
      </table>
      <button type="submit" name="simpan" class="btn btn-elegan">Simpan</button>
      <a href="laporan.php" class="btn btn-outline-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php require 'layout_bawah.php'; ?>