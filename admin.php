<?php
require_once 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    die('Bu sayfaya sadece yöneticiler (admin) erişebilir.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item_id'])) {
    $del = $pdo->prepare('DELETE FROM items WHERE id = ?');
    $del->execute([(int)$_POST['delete_item_id']]);
    header('Location: admin.php?deleted=1');
    exit;
}

$users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
$items = $pdo->query('SELECT items.*, users.name AS owner_name, categories.name AS cat_name FROM items JOIN users ON items.user_id = users.id JOIN categories ON items.category_id = categories.id ORDER BY items.created_at DESC')->fetchAll();

require_once 'header.php';
?>
<h2>Yönetim Paneli (Admin)</h2>
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">İlan yönetici tarafından silindi.</div>
<?php endif; ?>

<h3>Kayıtlı Kullanıcılar (<?= count($users) ?>)</h3>
<table>
    <thead>
        <tr><th>ID</th><th>Ad Soyad</th><th>E-posta</th><th>Rol</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3 style="margin-top: 24px;">Tüm İlanlar (<?= count($items) ?>)</h3>
<table>
    <thead>
        <tr><th>Başlık</th><th>Kategori</th><th>İlan Sahibi</th><th>Durum</th><th>İşlem</th></tr>
    </thead>
    <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it['title']) ?></td>
                <td><?= htmlspecialchars($it['cat_name']) ?></td>
                <td><?= htmlspecialchars($it['owner_name']) ?></td>
                <td><?= htmlspecialchars($it['status']) ?></td>
                <td>
                    <form method="POST" action="admin.php" onsubmit="return confirm('İlanı silmek istediğinize emin misiniz?');">
                        <input type="hidden" name="delete_item_id" value="<?= (int)$it['id'] ?>">
                        <button type="submit" class="btn-danger">Sil</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once 'footer.php'; ?>