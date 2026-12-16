<?php
session_start();
if (!isset($_SESSION['pelapor'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/koneksi.php';

$db = new Database();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode  = trim($_POST['kode'] ?? '');
    $kunci = trim($_POST['kunci'] ?? '');

    if ($kode === '' || $kunci === '') {
        $error = 'Kode dan kunci wajib diisi.';
    } else {
        $row = $db->get('laporan', ['kode' => $kode]);

        if ($row && isset($row['kunci_hash']) && password_verify($kunci, $row['kunci_hash'])) {
            $_SESSION['tracking_kode'] = $row['kode'];
            header('Location: tracking_laporan.php');
            exit;
        } else {
            $error = 'Kode atau kunci salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cek Status Laporan</title>
  <link rel="stylesheet" href="../assets/css/tracking.css">
</head>
<body>
  <div class="lacak-container">
    <div class="lacak-box">
      <div class="lacak-header">
        <h2 class="lacak-title">Cek Status Laporan</h2>
        <p class="lacak-subtitle">Masukkan kode dan kunci.</p>
      </div>

      <form method="POST" class="form-lacak">
        <input type="text" name="kode" class="input-anonim" placeholder="Kode laporan" autocomplete="off" required>
        <input type="text" name="kunci" class="input-anonim" placeholder="Kunci" autocomplete="off" required>
        <button type="submit" class="btn-cek">Cek status</button>
      </form>
    </div>

    <?php if ($error !== ''): ?>
      <div class="pesan-galat"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div style="margin-top: 12px; text-align: center;">
      <a href="index.php" style="color: #9ca3af; text-decoration: none; font-size: 0.88rem;">
        &larr; Kembali ke Beranda
      </a>
    </div>
  </div>
</body>
</html>
