<?php
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'siswa')");
    try {
        $stmt->execute([$nama, $email, $password]);
        header("Location: login.php?registered=1");
        exit;
    } catch (PDOException $e) {
        $error = "Email sudah terdaftar!";
    }
}
require 'templates/header.php';
?>
<h2>Registrasi Akun Siswa</h2>
<?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST" class="form">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" class="btn">Daftar</button>
</form>
<?php require 'templates/footer.php'; ?>