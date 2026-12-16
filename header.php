<?php
require_once 'config.php';
$currentUser = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kampüs Kayıp &amp; Buluntu Eşya Sistemi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-flex">
        <a href="index.php" class="logo">Kampüs Kayıp Eşya</a>
        <nav class="main-nav">
            <a href="index.php">Ana Sayfa</a>
            <a href="search.php">Arama &amp; Filtre</a>
            <?php if ($currentUser): ?>
                <a href="add-item.php">İlan Ekle</a>
                <a href="claims.php">Taleplerim</a>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <a href="admin.php">Yönetim Paneli</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-outline">Çıkış (<?= htmlspecialchars($currentUser['name']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Giriş Yap</a>
                <a href="register.php" class="btn-primary">Kayıt Ol</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">