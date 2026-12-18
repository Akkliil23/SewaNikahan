<?php
require_once 'auth.php';
require_once 'config.php';
$db = new Database();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = $db->run("SELECT * FROM users WHERE username = ?", [$username])->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['nama']     = $user['nama'];

        if ($user['role'] === 'admin') {
            header("Location: starter.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $pesan = 'Username atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Sewa Alat Nikahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
  <style>
    html {
      background: url('assets/img/latar.jpeg') center/cover no-repeat fixed;
    }
    body {
      font-family: 'Lato', sans-serif;
      min-height: 100vh;
      margin: 0;
      background: transparent;
      position: relative;
    }
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      z-index: 0;
      pointer-events: none;
    }
    .wadah {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .judul-situs {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #b37e4a;
      text-align: center;
      font-size: 2.4rem;
      margin-bottom: 0.5rem;
      text-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
    }
    .garis {
      width: 80px;
      height: 2px;
      background: #a46a12;
      margin: 0 auto 1.5rem;
    }
    .kartu {
      width: 100%;
      max-width: 380px;
      background: rgba(255, 255, 255, 0.96);
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }
    .judul {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #7a5230;
      text-align: center;
    }
    .btn-elegan {
      background: #7a5230;
      border: 1px solid #7a5230;
      color: #fff;
      border-radius: 2rem;
      padding: 0.6rem;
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
    <h1 class="judul-situs">Sewa Alat Nikahan</h1>
    <div class="garis"></div>

    <div class="kartu">
      <h2 class="judul h3 mb-3">Login</h2>

      <?php if (isset($_GET['daftar'])): ?>
        <div class="alert alert-success py-2">Pendaftaran berhasil, silakan login.</div>
      <?php endif; ?>
      <?php if ($pesan): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($pesan) ?></div>
      <?php endif; ?>

      <form method="post">
        <input name="username" class="form-control mb-3" placeholder="Username" required>
        <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" class="btn btn-elegan w-100">Masuk</button>
      </form>

      <p class="text-center mt-3 mb-0" style="font-size:0.9rem;">
        Belum punya akun? <a href="register.php" style="color:#7a5230;">Daftar</a>
      </p>
    </div>
  </div>
</body>
</html>