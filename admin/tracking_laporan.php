<?php
session_start();

if (empty($_SESSION['admin'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../config/koneksi.php';

$db    = new Database();
$error = '';
$kode  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = strtoupper(trim($_POST['kode'] ?? ''));

    if ($kode === '') {
        $error = 'Kode laporan wajib diisi.';
    } else {
        $row = $db->get('laporan', ['kode' => $kode]);

        if ($row && !empty($row['kode'])) {
            header('Location: klarifikasi_laporan.php?kode=' . urlencode($row['kode']));
            exit;
        } else {
            $error = 'Kode laporan tidak ditemukan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Whisper | Tracking Laporan Admin</title>
  <link rel="stylesheet" href="../assets/css/tracking_admin.css" />
</head>
<body>
  <div class="lacak-container">
    <?php if ($error !== ''): ?>
      <div class="pesan-galat"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="lacak-box">
      <div class="lacak-header">
        <h1 class="lacak-title">Tracking Laporan Admin</h1>
        <p class="lacak-subtitle">Masukkan kode laporan untuk langsung membuka halaman klarifikasi.</p>
      </div>

      <form method="post" action="" class="form-lacak">
        <input
          type="text"
          name="kode"
          class="input-anonim"
          placeholder="Masukkan kode laporan (contoh: BCB46AA7)"
          value="<?= htmlspecialchars($kode) ?>"
          autocomplete="off"
          required
        />
        <button type="submit" class="btn-cek">Buka Klarifikasi</button>
      </form>
    </div>

    <div class="nav-bawah">
      <a href="daftar_laporan.php">&larr; Kembali ke Daftar Laporan</a>
      <a href="index.php">Beranda Admin</a>
    </div>
  </div>
</body>
</html>
