<?php
require '../config/db.php';
if (!isAdmin()) { header("Location: ../login.php"); exit; }

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ppdb_smk.xls");

$data = $pdo->query("SELECT s.nisn, s.nama_lengkap, s.jk, s.alamat, s.asal_sekolah, j.nama_jurusan, s.status
                     FROM siswa s LEFT JOIN jurusan j ON s.jurusan_id = j.id_jurusan")->fetchAll();

echo "NISN\tNama\tJK\tAlamat\tAsal Sekolah\tJurusan\tStatus\n";
foreach ($data as $d) {
    echo "{$d['nisn']}\t{$d['nama_lengkap']}\t{$d['jk']}\t{$d['alamat']}\t{$d['asal_sekolah']}\t{$d['nama_jurusan']}\t{$d['status']}\n";
}