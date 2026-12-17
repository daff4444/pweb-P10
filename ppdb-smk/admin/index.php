<?php
require '../config/db.php';
if (!isAdmin()) { header("Location: ../login.php"); exit; }

$total = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM siswa WHERE status='pending'")->fetchColumn();
$diterima = $pdo->query("SELECT COUNT(*) FROM siswa WHERE status='diterima'")->fetchColumn();
$ditolak = $pdo->query("SELECT COUNT(*) FROM siswa WHERE status='ditolak'")->fetchColumn();

require '../templates/header.php';
?>
<h2>Dashboard Admin PPDB</h2>
<div class="stats">
    <div class="card">Total Pendaftar: <strong><?= $total ?></strong></div>
    <div class="card">Pending: <strong><?= $pending ?></strong></div>
    <div class="card">Diterima: <strong><?= $diterima ?></strong></div>
    <div class="card">Ditolak: <strong><?= $ditolak ?></strong></div>
</div>
<canvas id="chartPendaftaran" width="400" height="200"></canvas>
<script>
const ctx = document.getElementById('chartPendaftaran');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Pendaftar',
            data: [100, 180, 250, 300, 280, 350],
            borderColor: '#2b6cb0',
            fill: false
        }]
    }
});
</script>
<?php require '../templates/footer.php'; ?>