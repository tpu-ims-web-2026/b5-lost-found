<?php
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM items WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user']['id']]);
$item = $stmt->fetch();

if (!$item) {
    die('İlan bulunamadı veya düzenleme yetkiniz yok.');
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (strlen($title) < 3 || $location === '' || strlen($description) < 5) {
        $error = 'Lütfen tüm alanları eksiksiz doldurun.';
    } else {
        $upd = $pdo->prepare('UPDATE items SET title = ?, category_id = ?, location = ?, description = ? WHERE id = ? AND user_id = ?');
        $upd->execute([$title, $categoryId, $location, $description, $id, $_SESSION['user']['id']]);
        header('Location: index.php');
        exit;
    }
}

require_once 'header.php';
?>
<div class="form-box">
    <h2>İlanı Düzenle</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="edit-item.php?id=<?= $id ?>">
        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= $item['category_id'] == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Başlık</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($item['title']) ?>" required>
        </div>
        <div class="form-group">
            <label for="location">Konum</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($item['location']) ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Açıklama</label>
            <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($item['description']) ?></textarea>
        </div>
        <button type="submit" class="btn-primary">Değişiklikleri Kaydet</button>
    </form>
</div>
<?php require_once 'footer.php'; ?>