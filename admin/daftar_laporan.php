<?php
session_start();

if (empty($_SESSION['admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/koneksi.php';
$db = new Database();

$daftarStatus = ['diterima', 'diproses', 'selesai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($id > 0 && in_array($status, $daftarStatus, true)) {
        $db->save('laporan', ['status' => $status], ['id' => $id]);
    }
    header('Location: daftar_laporan.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}

$filter = $_GET['status'] ?? '';
if (in_array($filter, $daftarStatus, true)) {
    $laporan = $db->getWhere('laporan', ['status' => $filter]);
} else {
    $filter  = '';
    $laporan = $db->sql("SELECT * FROM laporan ORDER BY tgl_lapor DESC, id DESC");
}

$warna = [
    'diterima' => 'text-bg-secondary',
    'diproses' => 'text-bg-warning',
    'selesai'  => 'text-bg-success',
];
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Whisper | Daftar Laporan</title>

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
        } catch {}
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

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
  </head>

  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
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

          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme"
                 data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme"
                  style="--bs-dropdown-min-width: 8rem">
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center"
                          data-bs-theme-value="light" aria-pressed="false">
                    <i class="bi bi-sun-fill me-2"></i> Light
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center"
                          data-bs-theme-value="dark" aria-pressed="false">
                    <i class="bi bi-moon-fill me-2"></i> Dark
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center active"
                          data-bs-theme-value="auto" aria-pressed="true">
                    <i class="bi bi-circle-half me-2"></i> Auto
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
              </ul>
            </li>

            <li class="nav-item d-flex align-items-center ms-2">
              <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
            </li>
          </ul>
        </div>
      </nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="../assets/img/Gemini_Generated_Image_tml152tml152tml1.jpeg" class="brand-link">
            <img src="../assets/img/Gemini_Generated_Image_tml152tml152tml1.jpeg"
                 alt="whisper Logo" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">WHISPER</span>
          </a>
        </div>

        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview"
                data-accordion="false" id="navigation">
              <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <i class="nav-icon bi bi-house-door"></i>
                  <p>Beranda</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="daftar_laporan.php" class="nav-link active">
                  <i class="nav-icon bi bi-file-earmark"></i>
                  <p>Daftar laporan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./starter.html" class="nav-link">
                  <i class="nav-icon bi bi-file-earmark"></i>
                  <p>Tracking laporan</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Daftar Laporan</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end mb-0">
                  <li class="breadcrumb-item">Admin</li>
                  <li class="breadcrumb-item active" aria-current="page">Daftar laporan</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">

                <div class="card">
                  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h3 class="card-title mb-0">Semua laporan masuk</h3>

                    <!-- Filter status -->
                    <div class="btn-group btn-group-sm" role="group" aria-label="Filter status">
                      <a href="daftar_laporan.php"
                         class="btn btn-outline-primary <?= $filter === '' ? 'active' : '' ?>">Semua</a>
                      <?php foreach ($daftarStatus as $s): ?>
                        <a href="?status=<?= $s ?>"
                           class="btn btn-outline-primary <?= $filter === $s ? 'active' : '' ?>">
                          <?= ucfirst($s) ?>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  </div>

                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                          <tr>
                            <th style="width: 50px">No</th>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th>Isi</th>
                            <th>Tgl Kejadian</th>
                            <th>Lokasi</th>
                            <th>Tgl Lapor</th>
                            <th style="min-width: 190px">Status</th>:W
                            <th style="min-width: 130px">Klarifikasi</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php if (empty($laporan)): ?>
                            <tr>
                              <td colspan="9" class="text-center text-secondary py-4">Belum ada laporan.</td>
                            </tr>
                          <?php endif; ?>

                          <?php foreach ($laporan as $i => $row): ?>
                          <?php
                            $kelolaLink = 'klarifikasi_laporan.php?kode=' . urlencode($row['kode']);
                          ?>
                          <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['kode']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
                            <td><?= $row['tgl_kejadian'] ? date('d-m-Y', strtotime($row['tgl_kejadian'])) : '-' ?></td>
                            <td><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tgl_lapor'])) ?></td>
                            <td>
                              <span class="badge <?= $warna[$row['status']] ?? 'text-bg-secondary' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                              </span>
                              <form method="post" class="d-flex gap-1 mt-2">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <select name="status" class="form-select form-select-sm">
                                  <?php foreach ($daftarStatus as $s): ?>
                                    <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                  <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Ubah</button>
                              </form>
                            </td>
                            <td>
                              <a href="<?= htmlspecialchars($kelolaLink) ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-chat-dots me-1"></i> Pesan
                              </a>
                            </td>
                          </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="card-footer text-secondary small">
                    Total: <?= count($laporan) ?> laporan
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </main>
      <!--end::App Main-->
    </div>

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
    <script src="../assets/js/adminlte.js"></script>
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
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
  </body>
</html>
