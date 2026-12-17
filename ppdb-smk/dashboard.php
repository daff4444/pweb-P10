<?php
require 'config/db.php';
if (!isLogin()) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan FROM siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id_jurusan WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$siswa = $stmt->fetch();

require 'templates/header.php';
?>
<h2>Dashboard Siswa</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></p>

<?php if (!$siswa): ?>
    <p>Anda belum mengisi formulir pendaftaran.</p>
    <a href="form-daftar.php" class="btn">Isi Formulir Pendaftaran</a>
<?php else: ?>
    <div class="card">
        <p>No. Pendaftaran: <strong>SMK<?= date('Y') ?><?= str_pad($siswa['id_siswa'], 4, '0', STR_PAD_LEFT) ?></strong></p>
        <p>Nama: <?= htmlspecialchars($siswa['nama_lengkap']) ?></p>
        <p>Jurusan: <?= htmlspecialchars($siswa['nama_jurusan']) ?></p>
        <p>Status: <span class="badge"><?= strtoupper($siswa['status']) ?></span></p>
        <a href="cetak-bukti.php" class="btn">Cetak Bukti Pendaftaran</a>
    </div>
<?php endif; ?>
<?php require 'templates/footer.php'; ?>