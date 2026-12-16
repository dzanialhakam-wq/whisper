<?php
session_start();
if (!isset($_SESSION['pelapor'])) {
  header('Location: ../auth/login.php');
  exit;
}

$h = $_SESSION['hasil_laporan'] ?? null;
unset($_SESSION['hasil_laporan']);      
if (!$h) {
  header('Location: laporan.php');
  exit;
}
?>
<link rel="stylesheet" href="../assets/css/key.css">

<div class="hasil-card">
  <div class="peringatan-kunci">
    <b>Catat sekarang.</b> Kunci tidak bisa ditampilkan lagi, dan tidak bisa dipulihkan kalau hilang.
  </div>

  <div class="detail-kredensial">
    <div class="baris-kredensial">
      <span class="label-kredensial">Kode laporan</span>
      <code id="kode" class="nilai-kode"><?= htmlspecialchars($h['kode']) ?></code>
    </div>

    <div class="baris-kredensial">
      <span class="label-kredensial">Kunci</span>
      <code id="kunci" class="nilai-kode"><?= htmlspecialchars($h['kunci']) ?></code>
    </div>
  </div>

  <div class="aksi-hasil">
    <button type="button" class="tombol-aksi tombol-salin" onclick="salin()">Salin</button>
    <a href="tracking_laporan.php" class="tombol-aksi tombol-tracking">Ke Tracking</a>
  </div>
</div>

<script>
function salin() {
  const t = "Kode: " + document.getElementById('kode').textContent +
            "\nKunci: " + document.getElementById('kunci').textContent;
  navigator.clipboard.writeText(t).then(() => alert('Tersalin'));
}
</script>
