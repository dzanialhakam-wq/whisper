<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

$db = new Database();

$totalLaporan   = count($db->show('laporan'));
$menungguVerif  = $db->countWhere('laporan', ['status' => 'diterima']);
$sedangDiproses = $db->countWhere('laporan', ['status' => 'diproses']);
$laporanSelesai = $db->countWhere('laporan', ['status' => 'selesai']);
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Whisper | Admin Dashboard</title>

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
          <a href="index.php" class="brand-link">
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
                <a href="index.php" class="nav-link active">
                  <i class="nav-icon bi bi-house-door"></i>
                  <p>Beranda</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="daftar_laporan.php" class="nav-link">
                  <i class="nav-icon bi bi-file-earmark-text"></i>
                  <p>Daftar laporan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="tracking_laporan.php" class="nav-link">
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
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!-- Ringkasan Statistik Laporan -->
            <div class="row g-3 mb-4">
              <div class="col-6 col-lg-3">
                <div class="small-box text-bg-secondary">
                  <div class="inner">
                    <h3><?= $totalLaporan ?></h3>
                    <p>Total Laporan</p>
                  </div>
                  <i class="small-box-icon bi bi-inbox-fill"></i>
                  <a href="daftar_laporan.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Lihat semua <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
              </div>

              <div class="col-6 col-lg-3">
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3><?= $menungguVerif ?></h3>
                    <p>Menunggu Verifikasi</p>
                  </div>
                  <i class="small-box-icon bi bi-hourglass-split"></i>
                  <a href="daftar_laporan.php" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    Periksa antrean <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
              </div>

              <div class="col-6 col-lg-3">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?= $sedangDiproses ?></h3>
                    <p>Sedang Diproses</p>
                  </div>
                  <i class="small-box-icon bi bi-gear-fill"></i>
                  <a href="daftar_laporan.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Pantau proses <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
              </div>

              <div class="col-6 col-lg-3">
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3><?= $laporanSelesai ?></h3>
                    <p>Selesai</p>
                  </div>
                  <i class="small-box-icon bi bi-check-circle-fill"></i>
                  <a href="daftar_laporan.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Lihat arsip <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Aksi Cepat & Panduan Admin -->
            <div class="row g-4">
              <div class="col-md-6">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title mb-0">
                      <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
                    </h3>
                  </div>
                  <div class="card-body">
                    <p class="text-body-secondary">
                      Kelola laporan masuk, verifikasi bukti yang dilampirkan, dan perbarui status penanganan agar pelapor dapat memantau progresnya.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                      <a href="daftar_laporan.php" class="btn btn-primary btn-sm">
                        <i class="bi bi-file-earmark-text me-1"></i> Buka Daftar Laporan
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="card h-100">
                  <div class="card-header">
                    <h3 class="card-title mb-0">
                      <i class="bi bi-shield-check me-2"></i>Panduan Penanganan Admin
                    </h3>
                  </div>
                  <div class="card-body">
                    <ul class="mb-0">
                      <li class="mb-2">
                        <strong>Verifikasi Laporan:</strong> Tinjau kelengkapan isi dan validitas laporan sebelum memproses ke tahap tindak lanjut.
                      </li>
                      <li class="mb-2">
                        <strong>Perbarui Status Berkala:</strong> Ubah status dan berikan catatan ringkas agar pelapor mendapat kejelasan lewat halaman tracking.
                      </li>
                      <li>
                        <strong>Jaga Kerahasiaan:</strong> Lindungi informasi kasus dan jangan membagikan detail laporan di luar wewenang penanganan.
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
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
    <!--end::OverlayScrollbars Configure-->
  </body>
  <!--end::Body-->
</html>
