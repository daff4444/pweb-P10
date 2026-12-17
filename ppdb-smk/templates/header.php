<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online SMK</title>
    <link rel="stylesheet" href="/ppdb-smk/assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar">
    <a href="/ppdb-smk/index.php" class="brand">PPDB SMK</a>
    <div class="nav-links">
        <?php if (isLogin()): ?>
            <a href="/ppdb-smk/dashboard.php">Dashboard</a>
            <?php if (isAdmin()): ?>
                <a href="/ppdb-smk/admin/index.php">Admin</a>
            <?php endif; ?>
            <a href="/ppdb-smk/logout.php">Logout</a>
        <?php else: ?>
            <a href="/ppdb-smk/login.php">Login</a>
            <a href="/ppdb-smk/register.php">Daftar</a>
        <?php endif; ?>
    </div>
</nav>
<main class="container">