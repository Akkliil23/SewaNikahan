<?php
require_once 'config.php';
$db = new Database();
if (isset($_POST['simpan'])) {
    $db->insert("barang", [
        'nama'       => $_POST['nama'],
        'jenis'      => $_POST['jenis'],
        'stok'       => (int)$_POST['stok'],
        'harga_sewa' => (int)$_POST['harga_sewa'],
    ]);
    header("Location: barang.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $pakai = $db->sql("SELECT COUNT(*) AS c FROM sewa WHERE barang_id = $id");
    if ((int)$pakai[0]['c'] > 0) {
        $pesan = "Barang tidak bisa dihapus karena sudah dipakai di transaksi sewa.";
    } else {
        $db->del("barang", ['id' => $id]);
        header("Location: barang.php");
        exit;
    }
}
// ...proses insert, hapus, dan $data...
$data = $db->show("barang");
$judul = 'Data Barang';
$menuAktif = 'barang';
require 'layout_atas.php';

?>

<style>
  .form-control, .form-select {
    border: 1px solid #d6c7b0;
    border-radius: 0.6rem;
    padding: 0.5rem 0.75rem;
  }
  .form-control:focus, .form-select:focus {
    border-color: #7a5230;
    box-shadow: 0 0 0 0.2rem rgba(122, 82, 48, 0.2);
  }
</style>

<div class="card">
  <div class="card-body">
    <?php if (!empty($pesan)): ?>
      <div class="alert alert-warning"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3 mb-4">
      <div class="col-md-3">
        <label class="form-label">Nama barang</label>
        <input name="nama" class="form-control" placeholder="Contoh: Kursi Tiffany" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-md-3">
        <label class="form-label">Jenis</label>
        <input name="jenis" class="form-control" placeholder="Contoh: Kayu">
      </div>
      <div class="col-md-2">
        <label class="form-label">Stok</label>
        <input name="stok" type="number" min="0" class="form-control" placeholder="Contoh: 50" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-md-2">
        <label class="form-label">Harga sewa / hari</label>
        <input name="harga_sewa" type="number" min="0" class="form-control" placeholder="Contoh: 25000" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" name="simpan" class="btn btn-elegan w-100">Simpan</button>
      </div>
    </form>

    <table class="table table-striped mb-0">
      <thead>
        <tr><th>No</th><th>Nama</th><th>Jenis</th><th>Stok</th><th>Harga / hari</th><th>Opsi</th></tr>
      </thead>
      <tbody>
        <?php $n = 0; foreach ($data as $d): $n++; ?>
        <tr>
          <td><?= $n ?></td>
          <td><?= htmlspecialchars($d['nama']) ?></td>
          <td><?= htmlspecialchars($d['jenis']) ?></td>
          <td><?= $d['stok'] ?></td>
          <td>Rp <?= number_format($d['harga_sewa'], 0, ',', '.') ?></td>
          <td>
            <a href="barang.php?hapus=<?= $d['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Hapus?')">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require 'layout_bawah.php'; ?>