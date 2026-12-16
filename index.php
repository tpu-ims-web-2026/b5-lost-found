<?php
require_once 'header.php';

$stmt = $pdo->query('
    SELECT items.*, categories.name AS category_name, users.name AS user_name
    FROM items
    JOIN categories ON items.category_id = categories.id
    JOIN users ON items.user_id = users.id
    ORDER BY items.created_at DESC
');
$items = $stmt->fetchAll();
?>
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
    <h2>Kampüs Kayıp &amp; Buluntu İlanları</h2>
    <?php if (isset($_SESSION['user'])): ?>
        <a href="add-item.php" class="btn-primary">+ Yeni İlan Ekle</a>
    <?php endif; ?>
</div>

<div class="card-grid">
    <?php foreach ($items as $item): ?>
        <div class="card">
            <div>
                <?php if ($item['image_path']): ?>
                    <img src="<?= htmlspecialchars($item['image_path']) ?>" alt="Eşya fotoğrafı">
                <?php endif; ?>
                <span class="badge <?= $item['type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                    <?= $item['type'] === 'lost' ? 'Kayıp' : 'Buluntu' ?>
                </span>
                <?php if ($item['status'] === 'returned'): ?>
                    <span class="badge badge-returned">Teslim Edildi</span>
                <?php endif; ?>
                <h3><?= htmlspecialchars($item['title']) ?></h3>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($item['category_name']) ?></p>
                <p><strong>Konum:</strong> <?= htmlspecialchars($item['location']) ?></p>
                <p style="margin-top:8px;"><?= htmlspecialchars($item['description']) ?></p>
            </div>
            <div style="margin-top:14px;">
                <a href="item.php?id=<?= (int)$item['id'] ?>" class="btn">Detay &amp; Talep</a>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $item['user_id']): ?>
                    <a href="edit-item.php?id=<?= (int)$item['id'] ?>" class="btn-outline" style="padding:7px 10px; border-radius:6px; text-decoration:none;">Düzenle</a>
                    <a href="delete-item.php?id=<?= (int)$item['id'] ?>" class="btn-danger" onclick="return confirm('Silmek istediğinize emin misiniz?');">Sil</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once 'footer.php'; ?>