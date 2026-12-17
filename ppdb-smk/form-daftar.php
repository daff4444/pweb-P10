<?php
require 'config/db.php';
if (!isLogin()) { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama_lengkap'];
    $ttl = $_POST['ttl'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $asal = $_POST['asal_sekolah'];
    $jurusan = $_POST['jurusan_id'];
    $hp = $_POST['no_hp'];

    $stmt = $pdo->prepare("INSERT INTO siswa (user_id, nisn, nama_lengkap, ttl, jk, alamat, asal_sekolah, jurusan_id, no_hp, status)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $nisn, $nama, $ttl, $jk, $alamat, $asal, $jurusan, $hp]);
    $siswa_id = $pdo->lastInsertId();

    // Upload berkas
    $uploadDir = "uploads/";
    $files = ['foto', 'kk', 'akta', 'raport', 'ijazah'];
    $paths = [];
    foreach ($files as $f) {
        $filename = time() . "_" . basename($_FILES[$f]['name']);
        move_uploaded_file($_FILES[$f]['tmp_name'], $uploadDir . $filename);
        $paths[$f] = $filename;
    }

    $stmt2 = $pdo->prepare("INSERT INTO dokumen (siswa_id, foto, kk, akta, raport, ijazah) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->execute([$siswa_id, $paths['foto'], $paths['kk'], $paths['akta'], $paths['raport'], $paths['ijazah']]);

    header("Location: dashboard.php");
    exit;
}
require 'templates/header.php';
?>
<h2>Formulir Pendaftaran</h2>
<form method="POST" enctype="multipart/form-data" class="form">
    <label>NISN</label><input type="text" name="nisn" required>
    <label>Nama Lengkap</label><input type="text" name="nama_lengkap" required>
    <label>Tempat, Tanggal Lahir</label><input type="text" name="ttl" required>
    <label>Jenis Kelamin</label>
    <select name="jk"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
    <label>Alamat</label><textarea name="alamat" required></textarea>
    <label>Asal Sekolah</label><input type="text" name="asal_sekolah" required>
    <label>Jurusan</label>
    <select name="jurusan_id">
        <?php
        $j = $pdo->query("SELECT * FROM jurusan");
        while ($row = $j->fetch()) {
            echo "<option value='{$row['id_jurusan']}'>{$row['nama_jurusan']}</option>";
        }
        ?>
    </select>
    <label>No. HP</label><input type="text" name="no_hp" required>

    <h3>Upload Berkas (JPG/PNG/PDF)</h3>
    <label>Foto</label><input type="file" name="foto" required>
    <label>KK</label><input type="file" name="kk" required>
    <label>Akta Lahir</label><input type="file" name="akta" required>
    <label>Raport</label><input type="file" name="raport" required>
    <label>Ijazah/SKL</label><input type="file" name="ijazah" required>

    <button type="submit" class="btn">Kirim Pendaftaran</button>
</form>
<?php require 'templates/footer.php'; ?>