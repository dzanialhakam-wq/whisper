<?php
session_start();
if (!isset($_SESSION['pelapor'])) {
    header('Location: ../auth/login.php');
    exit;
}
if (empty($_SESSION['tracking_kode'])) {
    header('Location: tracking.php');
    exit;
}

require_once '../config/koneksi.php';

$db   = new Database();
$kode = $_SESSION['tracking_kode'];
$data = $db->get('laporan', ['kode' => $kode]);

if (!$data) {
    unset($_SESSION['tracking_kode']);
    header('Location: tracking.php');
    exit;
}

$balasanSukses = $_SESSION['flash_balasan_sukses'] ?? '';
$balasanError  = $_SESSION['flash_balasan_error'] ?? '';
unset($_SESSION['flash_balasan_sukses'], $_SESSION['flash_balasan_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_balasan_pelapor'])) {
    $isiBalasan = trim($_POST['pesan_pelapor'] ?? '');

    if ($isiBalasan === '') {
        $_SESSION['flash_balasan_error'] = 'Balasan tidak boleh kosong.';
    } else {
        $ok = $db->insert('pesan_laporan', [
            'kode_laporan' => $data['kode'],
            'pengirim'     => 'pelapor',
            'pesan'        => $isiBalasan
        ]);
        if ($ok) {
            $_SESSION['flash_balasan_sukses'] = 'Balasan berhasil dikirim secara anonim.';
        } else {
            $_SESSION['flash_balasan_error'] = 'Gagal mengirim balasan.';
        }
    }

    header('Location: tracking_laporan.php');
    exit;
}

$daftarPesan = $db->getWhere('pesan_laporan', ['kode_laporan' => $data['kode']]);

$progresList = [];
if (method_exists($db, 'getAll')) {
}
?>
<!DOCTYPE html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Whisper | Anonymous - Progres Laporan</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Starter Page" />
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
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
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
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
                aria-label="Toggle sidebar"
              >
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->
          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::Color Mode Toggle (#6010)-->
            <li class="nav-item dropdown">
              <a
                class="nav-link"
                href="#"
                id="bd-theme"
                aria-label="Toggle color scheme"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul
                class="dropdown-menu dropdown-menu-end"
                aria-labelledby="bd-theme"
                style="--bs-dropdown-min-width: 8rem"
              >
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="light"
                    aria-pressed="false"
                  >
                    <i class="bi bi-sun-fill me-2"></i>
                    Light
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="dark"
                    aria-pressed="false"
                  >
                    <i class="bi bi-moon-fill me-2"></i>
                    Dark
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center active"
                    data-bs-theme-value="auto"
                    aria-pressed="true"
                  >
                    <i class="bi bi-circle-half me-2"></i>
                    Auto
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
              </ul>
            </li>
            <!--end::Color Mode Toggle-->
            <li class="nav-item ms-2">
              <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
            </li>
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="../assets/img/Gemini_Generated_Image_tml152tml152tml1.jpeg" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="../assets/img/Gemini_Generated_Image_tml152tml152tml1.jpeg"
              alt="whisper Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">WHISPER</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <i class="nav-icon bi bi-house-door"></i>
                  <p>Beranda</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="laporan.php" class="nav-link">
                  <i class="nav-icon bi bi-file-earmark"></i>
                  <p>Buat laporan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="tracking.php" class="nav-link active">
                  <i class="nav-icon bi bi-search"></i>
                  <p>Tracking laporan</p>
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
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Progres Laporan</h1>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row g-4">
              <div class="col-12">
                <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Detail &amp; Status Laporan</h3>
                    <a href="tracking.php" class="btn btn-sm btn-secondary ms-auto">
                      <i class="bi bi-arrow-left me-1"></i> Cek Kode Lain
                    </a>
                  </div>
                  <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                      <tbody>
                        <tr>
                          <th style="width: 220px;">Kode</th>
                          <td><code><?= htmlspecialchars($data['kode']) ?></code></td>
                        </tr>
                        <tr>
                          <th>Kategori</th>
                          <td><?= htmlspecialchars($data['kategori']) ?></td>
                        </tr>
                        <tr>
                          <th>Tanggal Lapor</th>
                          <td><?= htmlspecialchars($data['tgl_lapor']) ?></td>
                        </tr>
                        <tr>
                          <th>Status Saat Ini</th>
                          <td>
                            <span class="badge text-bg-primary"><?= htmlspecialchars($data['status']) ?></span>
                          </td>
                        </tr>
                        <?php if (!empty($data['catatan_admin'])): ?>
                        <tr>
                          <th>Catatan / Hasil</th>
                          <td><?= nl2br(htmlspecialchars($data['catatan_admin'])) ?></td>
                        </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title mb-0">Perkembangan / Progres Laporan</h3>
                  </div>
                  <div class="card-body">
                    <?php if (!empty($progresList)): ?>
                      <ul class="list-group list-group-flush">
                        <?php foreach ($progresList as $item): ?>
                          <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                              <strong><?= htmlspecialchars($item['status']) ?></strong>
                              <small class="text-body-secondary"><?= htmlspecialchars($item['created_at'] ?? '') ?></small>
                            </div>
                            <?php if (!empty($item['catatan'])): ?>
                              <p class="mb-0 mt-1"><?= htmlspecialchars($item['catatan']) ?></p>
                            <?php endif; ?>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                    <?php else: ?>
                      <div class="alert alert-info mb-0" role="alert">
                        Status laporan saat ini: <strong><?= htmlspecialchars($data['status']) ?></strong>.
                        <?php if (!empty($data['updated_at'])): ?>
                          <span class="d-block small mt-1">Terakhir diperbarui: <?= htmlspecialchars($data['updated_at']) ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <!-- Card Komentar / Klarifikasi Admin & Balasan Pelapor -->
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title mb-0">
                      <i class="bi bi-chat-dots me-2"></i>Komentar Admin &amp; Balasan Anonim
                    </h3>
                  </div>
                  <div class="card-body">
                    <?php if ($balasanError !== ''): ?>
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($balasanError) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                    <?php endif; ?>

                    <?php if ($balasanSukses !== ''): ?>
                      <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($balasanSukses) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                    <?php endif; ?>

                    <?php if (!empty($daftarPesan)): ?>
                      <div class="list-group mb-4">
                        <?php foreach ($daftarPesan as $msg): ?>
                          <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                              <span class="badge <?= $msg['pengirim'] === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' ?>">
                                <?= $msg['pengirim'] === 'admin' ? 'Admin' : 'Pelapor (Anonim)' ?>
                              </span>
                              <small class="text-body-secondary"><?= htmlspecialchars($msg['created_at'] ?? '') ?></small>
                            </div>
                            <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($msg['pesan'])) ?></p>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      <p class="text-body-secondary">Belum ada komentar atau pesan klarifikasi dari admin.</p>
                    <?php endif; ?>

                    <form method="post" action="">
                      <div class="mb-3">
                        <label for="pesan_pelapor" class="form-label">Tulis Balasan Anonim</label>
                        <textarea
                          id="pesan_pelapor"
                          name="pesan_pelapor"
                          rows="3"
                          class="form-control"
                          placeholder="Balas komentar admin atau tambahkan informasi klarifikasi..."
                          required
                        ></textarea>
                      </div>
                      <button type="submit" name="kirim_balasan_pelapor" class="btn btn-primary btn-sm">
                        <i class="bi bi-send me-1"></i> Kirim Balasan
                      </button>
                    </form>
                  </div>
                </div>
              </div>
              <!--end::Card Komentar & Balasan-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          window.innerWidth > 992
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
    <!--end::OverlayScrollbars Configure-->
  </body>
  <!--end::Body-->
</html>
