<?php
require_once 'auth.php';
wajibAdmin();
error_reporting(E_ALL & ~E_WARNING);
ini_set('display_errors', 1);
require_once 'config.php';
$db = new Database();

$pesan = '';

// Simpan transaksi sewa baru (oleh admin)
if (isset($_POST['simpan'])) {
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
        $terpakai = (int)$rows[0]['terpakai'];
        $sisa = $barang['stok'] - $terpakai;

        if ($jumlah > $sisa) {
            $pesan = "Stok tidak cukup pada tanggal tersebut. Sisa stok: $sisa";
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
                'status'      => 'Disewa',
            ]);
            $pesan = "Sewa berhasil disimpan. Total Rp " . number_format($total, 0, ',', '.');
        }
    }
}

// Simpan hasil pengembalian (kondisi dan denda)
if (isset($_POST['simpan_selesai'])) {
    $db->save("sewa", [
        'status'  => 'Selesai',
        'kondisi' => $_POST['kondisi'],
        'denda'   => (int)$_POST['denda'],
    ], ['id' => (int)$_POST['id']]);
    header("Location: sewa.php");
    exit;
}

// Hapus transaksi sewa
if (isset($_GET['hapus'])) {
    $db->del("sewa", ['id' => (int)$_GET['hapus']]);
    header("Location: sewa.php");
    exit;
}

// Konfirmasi atau tolak permintaan
if (isset($_GET['konfirmasi'])) {
    $statusBaru = ($_GET['status'] === 'Ditolak') ? 'Ditolak' : 'Disewa';
    $db->save("sewa", ['status' => $statusBaru], ['id' => (int)$_GET['konfirmasi']]);
    header("Location: sewa.php");
    exit;
}

$barangList = $db->show("barang");
$sewaList = $db->sql("
    SELECT s.id, p.nama AS penyewa, p.hp AS hp, b.nama AS barang, s.jumlah,
           s.tgl_acara, s.tgl_kembali, s.total, s.status, s.kondisi, s.denda
    FROM sewa s
    JOIN penyewa p ON p.id = s.penyewa_id
    JOIN barang b ON b.id = s.barang_id
    ORDER BY s.id DESC
");

function linkWa($hp, $pesan) {
    $nomor = preg_replace('/^0/', '62', preg_replace('/\D/', '', $hp));
    return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
}

$judul = 'Transaksi Sewa';
$menuAktif = 'sewa';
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
      <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3 mb-4">
      <div class="col-md-4">
        <label class="form-label">Nama penyewa</label>
        <input name="nama" class="form-control" placeholder="Contoh: Siti Aminah" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-md-4">
        <label class="form-label">No HP</label>
        <input name="hp" class="form-control" placeholder="Contoh: 081234567890" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-md-4">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
          <?php foreach ($barangList as $b): ?>
            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama']) ?> (stok total <?= $b['stok'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jumlah</label>
        <input name="jumlah" type="number" min="1" class="form-control" placeholder="Contoh: 50" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
        <div class="small mt-1" style="color:#7a5230;">Total: <strong id="total-harga">Rp 0</strong></div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Tanggal acara</label>
        <input type="date" name="tgl_acara" class="form-control" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-md-4">
        <label class="form-label">Tanggal kembali</label>
        <input type="date" name="tgl_kembali" class="form-control" required
          oninvalid="this.setCustomValidity('Jangan kosong')" oninput="this.setCustomValidity('')">
      </div>
      <div class="col-12">
        <button type="submit" name="simpan" class="btn btn-elegan px-4">Simpan</button>
      </div>
    </form>

    <?php if (isset($_GET['form_selesai'])): ?>
    <form method="post" class="row g-2 align-items-end mb-4">
      <input type="hidden" name="id" value="<?= (int)$_GET['form_selesai'] ?>">
      <div class="col-md-4">
        <label class="form-label">Kondisi barang</label>
        <select name="kondisi" class="form-select">
          <option>Baik</option>
          <option>Rusak</option>
          <option>Hilang</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Denda (Rp)</label>
        <input name="denda" type="number" min="0" value="0" class="form-control">
      </div>
      <div class="col-md-4">
        <button type="submit" name="simpan_selesai" class="btn btn-elegan">Simpan pengembalian</button>
      </div>
    </form>
    <?php endif; ?>

    <table class="table table-striped mb-0">
      <tr>
        <th>No</th><th>Penyewa</th><th>No HP</th><th>Barang</th><th>Jumlah</th>
        <th>Tgl Acara</th><th>Tgl Kembali</th><th>Total</th><th>Status</th>
        <th>Kondisi</th><th>Denda</th><th>Opsi</th>
      </tr>
      <?php $n = 0; foreach ($sewaList as $s): $n++; ?>
      <tr>
        <td><?= $n ?></td>
        <td><?= htmlspecialchars($s['penyewa']) ?></td>
        <td><?= htmlspecialchars($s['hp']) ?></td>
        <td><?= htmlspecialchars($s['barang']) ?></td>
        <td><?= $s['jumlah'] ?></td>
        <td><?= $s['tgl_acara'] ?></td>
        <td><?= $s['tgl_kembali'] ?></td>
        <td><?= number_format($s['total'], 0, ',', '.') ?></td>
        <td><?= $s['status'] ?></td>
        <td><?= $s['kondisi'] ?: '-' ?></td>
        <td><?= number_format($s['denda'] ?: 0, 0, ',', '.') ?></td>
        <td>
          <?php if ($s['status'] == 'Menunggu'): ?>
            <a href="sewa.php?konfirmasi=<?= $s['id'] ?>&status=Disewa" class="btn btn-sm btn-success">Konfirmasi</a>
            <a href="sewa.php?konfirmasi=<?= $s['id'] ?>&status=Ditolak" class="btn btn-sm btn-outline-secondary">Tolak</a>
          <?php elseif ($s['status'] == 'Disewa'): ?>
            <a href="sewa.php?form_selesai=<?= $s['id'] ?>" class="btn btn-sm btn-success">Selesai</a>
          <?php endif; ?>
          <?php
            $pesanWa = '';
            if ($s['status'] == 'Ditolak') {
                $pesanWa = "Halo {$s['penyewa']}, mohon maaf permintaan sewa {$s['barang']} untuk tanggal {$s['tgl_acara']} s/d {$s['tgl_kembali']} belum dapat kami penuhi. Silakan hubungi kami untuk info lebih lanjut. Terima kasih.";
            } elseif ($s['status'] == 'Disewa') {
                $pesanWa = "Halo {$s['penyewa']}, permintaan sewa {$s['barang']} ({$s['jumlah']} unit) untuk tanggal {$s['tgl_acara']} s/d {$s['tgl_kembali']} sudah kami konfirmasi. Terima kasih.";
            }
          ?>
          <?php if ($pesanWa): ?>
            <a href="<?= linkWa($s['hp'], $pesanWa) ?>" target="_blank" class="btn btn-sm btn-success">WA</a>
          <?php endif; ?>
          <a href="sewa.php?hapus=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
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
<?php require 'layout_bawah.php'; ?>