<?php
require '../config/db.php';
if (!isAdmin()) { header("Location: ../login.php"); exit; }

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $upd = $pdo->prepare("UPDATE siswa SET status = ? WHERE id_siswa = ?");
    $upd->execute([$status, $id]);
    header("Location: siswa.php");
    exit;
}
require '../templates/header.php';
?>
<h2>Verifikasi Berkas</h2>
<p>Nama: <?= htmlspecialchars($siswa['nama_lengkap']) ?></p>
<form method="POST" class="form">
    <label>Status</label>
    <select name="status">
        <option value="verifikasi">Verifikasi</option>
        <option value="diterima">Diterima</option>
        <option value="ditolak">Ditolak</option>
    </select>
    <button type="submit" class="btn">Simpan</button>
</form>
<?php require '../templates/footer.php'; ?>