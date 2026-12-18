<?php
require_once 'auth.php';
wajibAdmin();
require_once 'config.php';
$db = new Database();

$hariIni = date('Y-m-d');

// Pemasukan hari ini: total sewa yang dibuat hari ini
$bulanIni = date('Y-m');
$r1 = $db->sql("SELECT COALESCE(SUM(total),0) AS t FROM sewa WHERE DATE_FORMAT(dibuat_pada, '%Y-%m') = '$bulanIni'");
$pemasukanBulanIni = (int)$r1[0]['t'];

// Sewa aktif: tanggal kembali belum lewat
$r2 = $db->sql("SELECT COUNT(*) AS c FROM sewa WHERE status = 'Disewa'");
$sewaAktif = (int)$r2[0]['c'];

// Total barang: jumlah jenis barang yang terdaftar
$r3 = $db->sql("SELECT COUNT(*) AS c FROM barang");
$jumlahBarang = (int)$r3[0]['c'];

$r4 = $db->sql("SELECT COUNT(*) AS c FROM sewa WHERE status = 'Selesai'");
$sewaSelesai = (int)$r4[0]['c'];
?>

<!doctype html>
<html lang="id" data-bs-theme="light">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Sewa Alat Nikahan</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        "use strict";
        const root = document.documentElement;

        if (root.getAttribute("data-lte-color-mode") === "off") {
          return;
        }

        const STORAGE_KEY = "lte-theme";
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        const authored = root.getAttribute("data-bs-theme");
        let resolved = "light";
        if (stored === "dark" || stored === "light") {
          resolved = stored;
        } else if (authored === "dark" || authored === "light") {
          resolved = authored;
        } else if (
          globalThis.matchMedia("(prefers-color-scheme: dark)").matches
        ) {
          resolved = "dark";
        }
        root.setAttribute("data-bs-theme", resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute("data-lte-theme-resolved", "");
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=yes"
    />
    <meta name="color-scheme" content="light dark" />
    <meta
      name="theme-color"
      content="#007bff"
      media="(prefers-color-scheme: light)"
    />
    <meta
      name="theme-color"
      content="#1a1a1a"
      media="(prefers-color-scheme: dark)"
    />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Sewa Alat Nikah" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      body, h1, h2, h3, h4, h5, h6, p, a, label, input, select, button, .btn, td, th, .nav-link, .brand-text, .small-box p {
        font-family: 'Poppins', sans-serif !important;
      }
    </style>
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <style>
  body, .app-wrapper, .app-main, .app-content {
    background: #ffffff !important;
  }
  .app-header {
    background: #ffffff !important;
  }
  .app-footer {
    background: #ffffff !important;
  }
</style>
<style>
  /* Sidebar dan header menyatu: warna sama, tanpa garis pemisah */
  .app-sidebar,
  .app-header {
    background: #e8e8e8 !important;
    border: none !important;
    box-shadow: none !important;
  }
  .app-sidebar .sidebar-brand {
    background: #535252 !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
  }
  .app-sidebar .sidebar-wrapper {
    background: #535252 !important;
  }

  /* Menu: tanpa kotak terpisah, teks sejajar */
  .sidebar-menu .nav-link {
    border-radius: 0 !important;
    margin: 0 !important;
    color: rgba(255, 255, 255, 0.85) !important;
  }
  .sidebar-menu .nav-link:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #fff !important;
  }
  .sidebar-menu .nav-link.active {
    background: rgba(255, 255, 255, 0.15) !important;
    color: #fff !important;
  }

  /* Area konten dibuat putih agar kontras dengan sidebar */
  .app-main,
  .app-content {
    background: #ffffff !important;
  }
</style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
          <i class="bi bi-list"></i>
        </a>
      </li>
    </ul>
  </div>
</nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <a href="./starter.php" class="brand-link">
            <img
              src="./assets/img/logoNikah.jpeg"
              
              class="brand-image opacity-75 shadow"
            />
            <span class="brand-text fw-light">Sewa Alat Nikah</span>
          </a>
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu (Hanya Starter Page)-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item">
                <a href="./starter.php" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./barang.php" class="nav-link">
                  <i class="nav-icon bi bi-box-seam"></i>
                  <p>Data Barang</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./sewa.php" class="nav-link">
                  <i class="nav-icon bi bi-calendar-check"></i>
                  <p>Transaksi Sewa</p>
                </a>
              </li>
              <li class="nav-item">
              <a href="./laporan.php" class="nav-link">
                <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                <p>Laporan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./logout.php" class="nav-link">
                <i class="nav-icon bi bi-box-arrow-right"></i>
                <p>Logout</p>
              </a>
            </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
            <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-4 col-12">
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3>Rp <?= number_format($pemasukanBulanIni, 0, ',', '.') ?></h3>
                    <p>Pemasukan bulan ini</p>
                  </div>
                  <i class="small-box-icon bi bi-cash-coin"></i>
                </div>
              </div>
              <div class="col-lg-4 col-12">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?= $sewaAktif ?></h3>
                    <p>Sewa aktif</p>
                  </div>
                  <i class="small-box-icon bi bi-calendar-check"></i>
                </div>
              </div>
              <div class="col-lg-4 col-12">
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3><?= $jumlahBarang ?></h3>
                    <p>Jenis barang</p>
                  </div>
                  <i class="small-box-icon bi bi-box-seam"></i>
                </div>
              </div>
            </div>


            <div class="row mt-3">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Transaksi Terbaru</h3>
                  </div>
                  <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                      <thead>
                        <tr>
                          <th>Penyewa</th>
                          <th>Barang</th>
                          <th>Jumlah</th>
                          <th>Tgl Acara</th>
                          <th>Total</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      $terbaru = $db->sql("
                        SELECT p.nama AS penyewa, b.nama AS barang, s.jumlah, s.tgl_acara, s.total, s.status
                        FROM sewa s
                        JOIN penyewa p ON p.id = s.penyewa_id
                        JOIN barang b ON b.id = s.barang_id
                        ORDER BY s.id DESC
                        LIMIT 5
                      ");
                      foreach ($terbaru as $t): ?>
                        <tr>
                          <td><?= htmlspecialchars($t['penyewa']) ?></td>
                          <td><?= htmlspecialchars($t['barang']) ?></td>
                          <td><?= $t['jumlah'] ?></td>
                          <td><?= $t['tgl_acara'] ?></td>
                          <td>Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                          <td><?php $warna = ['Menunggu' => 'warning', 'Disewa' => 'primary', 'Selesai' => 'success', 'Ditolak' => 'secondary'][$t['status']] ?? 'secondary'; ?>
                              <span class="badge text-bg-<?= $warna ?>"><?= $t['status'] ?></span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      <!--end::App Main-->
    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="./js/adminlte.js"></script>
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = ".sidebar-wrapper";
      const Default = {
        scrollbarTheme: "os-theme-light",
        scrollbarAutoHide: "leave",
        scrollbarClickScroll: true,
      };
      document.addEventListener("DOMContentLoaded", function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;
        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::Script-->
  </body>
</html>
