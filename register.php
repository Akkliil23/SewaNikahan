<?php
require_once 'config.php';
$db = new Database();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $hp       = trim($_POST['hp']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $pesan = 'Password minimal 6 karakter.';
    } else {
        $cek = $db->run("SELECT id FROM users WHERE username = ?", [$username])->fetch();
        if ($cek) {
            $pesan = 'Username sudah dipakai.';
        } else {
            $db->insert('users', [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role'     => 'pelanggan',
                'nama'     => $nama,
                'hp'       => $hp,
            ]);
            header("Location: login.php?daftar=1");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun | Sewa Alat Nikahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <style>
    html {
      background: url('assets/img/latar.jpeg') center/cover no-repeat fixed;
    }
    body {
      min-height: 100vh;
      background: transparent;
      position: relative;
    }
    /* lapisan gelap di atas foto */
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      pointer-events: none;
    }
    .kartu {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.96);
      border-radius: 1rem;
    }
    .btn-coklat {
      background: #7a5230;
      border: none;
      color: #fff;
      border-radius: 2rem;
      padding: 0.6rem;
    }
    .btn-coklat:hover {
      background: #5c3d22;
      color: #fff;
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center">
  <div class="kartu shadow p-4" style="width:100%; max-width:420px;">
    <h3 class="text-center mb-3" style="color:#7a5230;">Daftar Akun</h3>

    <?php if ($pesan): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nama lengkap</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hp" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password (minimal 6 karakter)</label>
        <input type="password" name="password" class="form-control" minlength="6" required>
      </div>
      <button type="submit" class="btn btn-coklat w-100">Daftar</button>
    </form>

    <p class="text-center mt-3 mb-0"><a href="login.php">Sudah punya akun? Login</a></p>
    <p class="text-center mt-2"><a href="index.php">← Kembali</a></p>
  </div>
</body>
</html>