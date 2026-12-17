<?php
require '../config/db.php';
if (!isAdmin()) { header("Location: ../login.php"); exit; }

$search = $_GET['search'] ?? '';
$sql = "SELECT s.*, j.nama_jurusan FROM siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id_jurusan
        WHERE s.nama_lengkap LIKE ? ORDER BY s.id_siswa DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$search%"]);
$data = $stmt->fetchAll();

require '../templates/header.php';
?>
<h2>Manajemen Data Pendaftar</h2>
<form method="GET" class="form-inline">
    <input type="text" name="search" placeholder="Cari nama..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Cari</button>
</form>
<table border="1" class="table">
    <tr><th>No</th><th>NISN</th><th>Nama</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($data as $i => $s): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= htmlspecialchars($s['nisn']) ?></td>
        <td><?= htmlspecialchars($s['nama_lengkap']) ?></td>
        <td><?= htmlspecialchars($s['nama_jurusan']) ?></td>
        <td><?= strtoupper($s['status']) ?></td>
        <td>
            <a href="verifikasi.php?id=<?= $s['id_siswa'] ?>">Verifikasi</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require '../templates/footer.php'; ?>