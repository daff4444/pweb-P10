<?php
require '../config/db.php';
if (!isAdmin()) { header("Location: ../login.php"); exit; }

$data = $pdo->query("SELECT s.*, j.nama_jurusan FROM siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id_jurusan ORDER BY s.nama_lengkap")->fetchAll();
require '../templates/header.php';
?>
<h2>Seleksi Siswa</h2>
<table border="1" class="table">
    <tr><th>No</th><th>Nama</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($data as $i => $s): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= htmlspecialchars($s['nama_lengkap']) ?></td>
        <td><?= htmlspecialchars($s['nama_jurusan']) ?></td>
        <td><?= strtoupper($s['status']) ?></td>
        <td><a href="verifikasi.php?id=<?= $s['id_siswa'] ?>">Ubah Status</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require '../templates/footer.php'; ?>