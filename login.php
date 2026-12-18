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
            header("Location: katalog.php");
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
  <title>Login Admin | Sewa Alat Nikahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
  <style>
    body, h1, h2, h3, h4, h5, h6, p, a, label, input, select, button, .btn, td, th {
  font-family: 'Poppins', sans-serif !important;
}
    body {
  background: url('assets/img/latar.jpeg') center/cover no-repeat fixed;
}
    body {
      font-family: 'Lato', sans-serif;
      min-height: 100vh;
      margin: 0;
      position: relative;
    }
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(40, 25, 15, 0.55);
      z-index: 0;
      pointer-events: none;
    }
    .wadah {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .kartu {
      width: 100%;
      max-width: 380px;
      background: rgba(255, 255, 255, 0.95);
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
    .garis {
      width: 60px;
      height: 2px;
      background: #c9a66b;
      margin: 0.6rem auto 1.5rem;
    }
    .btn-elegan {
      background: #7a5230;
      border: 1px solid #7a5230;
      color: #fff;
      border-radius: 2rem;
      padding: 0.6rem;
    }
    .btn-elegan:hover { background: #5c3d22; border-color: #5c3d22; color: #fff; }
    .kembali { color: #fff; text-decoration: none; display: inline-block; margin-top: 1rem; }
    .kembali:hover { text-decoration: underline; color: #fff; }
  </style>
</head>
<body>
  <div class="wadah">
    <div class="text-center">
      <div class="kartu">
        <h1 class="judul h3 mb-0">Login Admin</h1>
        <div class="garis"></div>
        <?php if ($pesan): ?><div class="alert alert-danger py-2"><?= $pesan ?></div><?php endif; ?>
        <form method="post">
          <input name="username" class="form-control mb-3" placeholder="Username" required>
          <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
          <button name="masuk" class="btn btn-elegan w-100">Masuk</button>
        </form>
      </div>
      <a href="index.php" class="kembali">← Kembali</a>
    </div>
  </div>
</body>
</html>