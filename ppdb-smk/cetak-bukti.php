<?php
require 'config/db.php';
if (!isLogin()) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan FROM siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id_jurusan WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$siswa = $stmt->fetch();

if (!$siswa) { die("Data belum ada."); }

$noDaftar = "SMK" . date('Y') . str_pad($siswa['id_siswa'], 4, '0', STR_PAD_LEFT);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=$noDaftar";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bukti Pendaftaran</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="print-area">
    <h2>Bukti Pendaftaran PPDB SMK</h2>
    <p>No. Pendaftaran: <strong><?= $noDaftar ?></strong></p>
    <p>Nama: <?= htmlspecialchars($siswa['nama_lengkap']) ?></p>
    <p>Jurusan: <?= htmlspecialchars($siswa['nama_jurusan']) ?></p>
    <p>Status: <?= strtoupper($siswa['status']) ?></p>
    <img src="<?= $qrUrl ?>" alt="QR Code">
    <br><br>
    <button onclick="window.print()">Cetak</button>
</body>
</html>