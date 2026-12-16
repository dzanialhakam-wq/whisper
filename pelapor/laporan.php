<?php
session_start();
if (!isset($_SESSION['pelapor'])) {
  header('Location: ../auth/login.php');
  exit;
}
require_once '../config/koneksi.php';

$err = '';
$kategori = $isi = $tgl = $lokasi = '';
$daftarKategori = ['verbal', 'fisik', 'siber', 'lainnya'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)) {
  $err = 'Ukuran total file terlalu besar.';
}

if (isset($_POST['ckirim'])) {
  $db = new Database();

  $kategori = $_POST['kategori'] ?? '';
  $isi      = trim($_POST['isi'] ?? '');
  $tgl      = trim($_POST['tgl_kejadian'] ?? '');
  $lokasi   = trim($_POST['lokasi'] ?? '');

  if (!in_array($kategori, $daftarKategori, true)) {
    $err = 'Kategori tidak valid.';
  } elseif ($isi === '' || mb_strlen($isi) > 5000) {
    $err = 'Kronologi wajib diisi (maksimal 5000 karakter).';
  } elseif (mb_strlen($lokasi) > 100) {
    $err = 'Lokasi maksimal 100 karakter.';
  } elseif ($tgl !== '') {
    $d = DateTime::createFromFormat('Y-m-d', $tgl);
    if (!$d || $d->format('Y-m-d') !== $tgl || $tgl > date('Y-m-d')) {
      $err = 'Tanggal kejadian tidak valid.';
    }
  }

  $pihak = [];
  if (!$err) {
    foreach (['korban', 'terlapor'] as $peran) {
      foreach ((array)($_POST[$peran] ?? []) as $nama) {
        $nama = trim((string)$nama);
        if ($nama !== '') $pihak[] = [$peran, mb_substr($nama, 0, 100)];
      }
    }
    if (count($pihak) > 10) $err = 'Terlalu banyak nama.';
  }

  $izin = [
    'image/jpeg' => ['jpg', 'foto'],  'image/png'  => ['png', 'foto'],
    'image/webp' => ['webp', 'foto'], 'video/mp4'  => ['mp4', 'video'],
    'video/webm' => ['webm', 'video'],
  ];
  $maxFile   = 50 * 1024 * 1024;
  $maxJumlah = 10;
  $finfo     = new finfo(FILEINFO_MIME_TYPE);
  $daftarFile = [];

  if (!$err && !empty($_FILES['bukti']['name'][0])) {
    $n = count($_FILES['bukti']['name']);
    if ($n > $maxJumlah) $err = "Maksimal $maxJumlah file.";
    for ($i = 0; $i < $n && !$err; $i++) {
      $tmp = $_FILES['bukti']['tmp_name'][$i];
      if ($_FILES['bukti']['error'][$i] !== UPLOAD_ERR_OK) {
          $err = 'Upload file gagal.'; break;
      }
      if ($_FILES['bukti']['size'][$i] > $maxFile){ 
          $err = 'Satu file maksimal 50 MB.'; break;
      }
      $mime = $finfo->file($tmp);
      if (!isset($izin[$mime])){ 
          $err = 'Tipe file tidak diizinkan.'; break;
      }
      $daftarFile[] = [$tmp, bin2hex(random_bytes(16)) . '.' . $izin[$mime][0], $izin[$mime][1]];
    }
  }

  if (!$err) {
    $kunci = bin2hex(random_bytes(8));
    $hash  = password_hash($kunci, PASSWORD_DEFAULT);
    $kode  = '';

    for ($i = 0; $i < 5; $i++) {            // ulangi kalau kode kebetulan kembar
      $coba = strtoupper(bin2hex(random_bytes(4)));
      if ($db->insert('laporan', [
        'kode'         => $coba,
        'kunci_hash'   => $hash,
        'kategori'     => $kategori,
        'isi'          => $isi,
        'tgl_kejadian' => $tgl ?: null,
        'lokasi'       => $lokasi ?: null,
        'status'       => 'diterima',
        'tgl_lapor'    => date('Y-m-d'),
      ])) { $kode = $coba; break; }
    }

    if ($kode === '') {
      $err = 'Gagal menyimpan laporan, coba lagi.';
    } else {
      $l = $db->get('laporan', ['kode' => $kode]);

      // pihak (korban, terlapor)
      foreach ($pihak as [$peran, $nama]) {
        $db->insert('pihak', ['laporan_id' => $l['id'], 'peran' => $peran, 'nama' => $nama]);
      }

      $dirUpload = __DIR__ . '/../uploads/';
      if (!is_dir($dirUpload)) mkdir($dirUpload, 0755, true);
      foreach ($daftarFile as [$tmp, $namaFile, $tipe]) {
        if (move_uploaded_file($tmp, $dirUpload . $namaFile)) {
          $db->insert('bukti', ['laporan_id' => $l['id'], 'nama_file' => $namaFile, 'tipe' => $tipe]);
        }
      }

      $_SESSION['hasil_laporan'] = ['kode' => $kode, 'kunci' => $kunci];
      header('Location: key.php');
      exit;
    }
  }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title> Form laporan </title>
        <link rel="stylesheet" href="../assets/css/style.css" />
    </head>

    <body>

        <form action="laporan.php" method="post" enctype="multipart/form-data" class="form-box">

            <div class="notice">
                Laporan ini anonim. Jangan menulis namamu sendiri atau detail yang bisa mengungkap identitasmu.
            </div>

            <div class="field-group">
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" class="input-field" required>
                    <option value="">-- Pilih --</option>
                    <option value="verbal">Verbal</option>
                    <option value="fisik">Fisik</option>
                    <option value="siber">Siber</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div class="field-group">
                <label for="isi" class="field-label">Kronologi kejadian</label>
                <textarea id="isi" name="isi" class="input-field" rows="5" maxlength="5000" required></textarea>
            </div>

            <div class="grid-2">
                <div class="field-group">
                    <label for="tgl" class="field-label">Tanggal kejadian (opsional)</label>
                        <input id="tgl" type="date" name="tgl_kejadian" class="input-field">
                </div>
                <div class="field-group">
                    <label for="lokasi" class="field-label">Lokasi (opsional)</label>
                        <input id="lokasi" type="text" name="lokasi" class="input-field" maxlength="100">
                </div>
            </div>

            <div class="field-group">
                <label class="field-label">Korban (opsional)</label>
                    <div id="list-korban" class="stack-list">
                        <input type="text" name="korban[]" class="input-field" maxlength="100" placeholder="Nama atau inisial korban">
                    </div>
                        <button type="button" class="btn btn-add" onclick="tambah('list-korban','korban[]','Nama atau inisial korban')">+ Tambah korban</button>
            </div>

            <div class="field-group">
                <label class="field-label">Terlapor (opsional)</label>
                    <div id="list-terlapor" class="stack-list">
                        <input type="text" name="terlapor[]" class="input-field" maxlength="100" placeholder="Nama, inisial, atau ciri-ciri">
                    </div>
                        <button type="button" class="btn btn-add" onclick="tambah('list-terlapor','terlapor[]','Nama, inisial, atau ciri-ciri')">+ Tambah terlapor</button>
            </div>

            <div class="field-group">
                <label for="bukti" class="field-label">Bukti foto/video (opsional, maks 10 file)</label>
                    <input id="bukti" type="file" name="bukti[]" class="input-field" multipleaccept="image/jpeg,image/png,image/webp,video/mp4,video/webm">
            </div>
                    <button type="submit" name="ckirim" class="btn btn-submit">Kirim Laporan</button>
        </form>

        <script>
            function tambah(idList, nama, placeholder) {
                const list = document.getElementById(idList);
                if (list.children.length >= 5) return;
                const input = document.createElement('input');
                input.type = 'text';
                input.name = nama;
                input.className = 'input-field';
                input.maxLength = 100;
                input.placeholder = placeholder;
                list.appendChild(input);
            }
        </script>
    </body>
</html>
