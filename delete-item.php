<?php
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$del = $pdo->prepare('DELETE FROM items WHERE id = ? AND user_id = ?');
$del->execute([$id, $_SESSION['user']['id']]);

header('Location: index.php');
exit;