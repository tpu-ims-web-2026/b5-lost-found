<?php
require_once 'header.php';

$q = trim($_GET['q'] ?? '');
$catId = (int)($_GET['category_id'] ?? 0);
$type = $_GET['type'] ?? '';

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$sql = 'SELECT items.*, categories.name AS category_name FROM items JOIN categories ON items.category_id = categories.id WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (items.title LIKE ? OR items.description LIKE ? OR items.location LIKE ?)';
    $like = "%$q%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($catId > 0) {
    $sql .= ' AND items.category_id = ?';
    $params[] = $catId;
}
if ($type === 'lost' || $type === 'found') {
    $sql .= ' AND items.type = ?';
    $params[] = $type;
}
$sql .= ' ORDER BY items.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();
?>
<h2>İlan Arama &amp; Filtreleme</h2>
<form method="GET" action="search.php" class="form-box" style="max-width:100%; margin-bottom:20px;">
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <input type="text" name="q" placeholder="Anahtar kelime veya konum..." value="<?= htmlspecialchars($q) ?>" style="flex:2; padding:9px;">
        <select name="category_id" style="flex:1; padding:9px;">
            <option value="0">Tüm Kategoriler</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $catId === (int)$c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="type" style="flex:1; padding:9px;">
            <option value="">Tüm Türler</option>
            <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>Kayıp</option>
            <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Buluntu</option>
        </select>
        <button type="submit" class="btn-primary">Ara</button>
    </div>
</form>

<div class="card-grid">
    <?php if (empty($results)): ?>
        <p>Aramanıza uygun ilan bulunamadı.</p>
    <?php else: ?>
        <?php foreach ($results as $item): ?>
            <div class="card">
                <div>
                    <span class="badge <?= $item['type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                        <?= $item['type'] === 'lost' ? 'Kayıp' : 'Buluntu' ?>
                    </span>
                    <h3><?= htmlspecialchars($item['title']) ?></h3>
                    <p><strong>Kategori:</strong> <?= htmlspecialchars($item['category_name']) ?></p>
                    <p><strong>Konum:</strong> <?= htmlspecialchars($item['location']) ?></p>
                </div>
                <a href="item.php?id=<?= (int)$item['id'] ?>" class="btn" style="margin-top:12px;">İlanı Gör</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require_once 'footer.php'; ?>