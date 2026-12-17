<?php
require '../config/db.php';
if (!isAdmin()) { header("Location: ../login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = $_POST['siswa_id'];
    $hasil = $_POST['hasil'];
    $ket = $_POST['keterangan'];
    $stmt = $pdo->prepare("INSERT INTO pengumuman (siswa_id, hasil, keterangan, tanggal) VALUES (?, ?, ?, CURDATE())");
    $stmt->execute([$siswa_id, $hasil, $ket]);
    header("Location: pengumuman.php");
    exit;
}

$data = $pdo->query("SELECT s.id_siswa, s.nama_lengkap, p.hasil, p.keterangan, p.tanggal
                     FROM siswa s LEFT JOIN pengumuman p ON s.id_siswa = p.siswa_id")->fetchAll();
require '../templates/header.php';
?>
<h2>Kelola Pengumuman</h2>
<form method="POST" class="form">
    <label>Siswa</label>
    <select name="siswa_id">
        <?php foreach ($data as $d): ?>
            <option value="<?= $d['id_siswa'] ?>"><?= htmlspecialchars($d['nama_lengkap']) ?></option>
        <?php endforeach; ?>
    </select>
    <label>Hasil</label>
    <select name="hasil"><option>Diterima</option><option>Cadangan</option><option>Ditolak</option></select>
    <label>Keterangan</label><input type="text" name="keterangan" required>
    <button type="submit" class="btn">Simpan Pengumuman</button>
</form>
<table border="1" class="table">
    <tr><th>Nama</th><th>Hasil</th><th>Keterangan</th><th>Tanggal</th></tr>
    <?php foreach ($data as $d): ?>
    <tr>
        <td><?= htmlspecialchars($d['nama_lengkap']) ?></td>
        <td><?= $d['hasil'] ?? '-' ?></td>
        <td><?= $d['keterangan'] ?? '-' ?></td>
        <td><?= $d['tanggal'] ?? '-' ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require '../templates/footer.php'; ?>