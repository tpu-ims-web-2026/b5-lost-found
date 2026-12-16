<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT items.*, categories.name AS category_name, users.name AS owner_name FROM items JOIN categories ON items.category_id = categories.id JOIN users ON items.user_id = users.id WHERE items.id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    die('İlan bulunamadı.');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }

    // SIGNATURE FEATURE: Teslim edilmiş (returned) eşyaya yeni talep gönderilemez ve kendi ilanına talep atılamaz
    if ($item['status'] === 'returned') {
        $error = 'Bu eşya zaten sahibine teslim edilmiş. Yeni talep oluşturulamaz.';
    } elseif ($item['user_id'] == $_SESSION['user']['id']) {
        $error = 'Kendi oluşturduğunuz ilana teslim talebi gönderemezsiniz.';
    } else {
        $message = trim($_POST['message'] ?? '');
        if (strlen($message) < 5) {
            $error = 'Lütfen ayırt edici bilgi içeren en az 5 karakterlik bir açıklama yazın.';
        } else {
            $ins = $pdo->prepare('INSERT INTO claims (item_id, claimer_id, message, status) VALUES (?, ?, ?, ?)');
            $ins->execute([$id, $_SESSION['user']['id'], $message, 'pending']);
            $success = 'Teslim talebiniz ilan sahibine iletildi.';
        }
    }
}

require_once 'header.php';
?>
<div class="form-box" style="max-width:700px;">
    <?php if ($item['image_path']): ?>
        <img src="<?= htmlspecialchars($item['image_path']) ?>" alt="Eşya" style="max-width:100%; max-height:300px; border-radius:6px; margin-bottom:14px;">
    <?php endif; ?>
    <span class="badge <?= $item['type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
        <?= $item['type'] === 'lost' ? 'Kayıp' : 'Buluntu' ?>
    </span>
    <?php if ($item['status'] === 'returned'): ?>
        <span class="badge badge-returned">Teslim Edildi</span>
    <?php endif; ?>

    <h2><?= htmlspecialchars($item['title']) ?></h2>
    <p><strong>Kategori:</strong> <?= htmlspecialchars($item['category_name']) ?></p>
    <p><strong>Konum:</strong> <?= htmlspecialchars($item['location']) ?></p>
    <p><strong>İlan Sahibi:</strong> <?= htmlspecialchars($item['owner_name']) ?></p>
    <p style="margin:12px 0;"><?= htmlspecialchars($item['description']) ?></p>

    <hr style="margin:18px 0;">

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($item['status'] === 'returned'): ?>
        <div class="alert alert-success">Bu eşya teslim edildiği için talep alımına kapatılmıştır.</div>
    <?php elseif (isset($_SESSION['user']) && $_SESSION['user']['id'] != $item['user_id']): ?>
        <h3>Teslim Talebi Gönder</h3>
        <form method="POST" action="item.php?id=<?= $id ?>">
            <div class="form-group">
                <label for="message">Eşyanın size ait olduğunu kanıtlayan detay (seri no, renk, içindekiler vb.)</label>
                <textarea id="message" name="message" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn-primary">Talep Gönder</button>
        </form>
    <?php elseif (!isset($_SESSION['user'])): ?>
        <p>Talep göndermek için <a href="login.php">giriş yapmalısınız</a>.</p>
    <?php endif; ?>
</div>
<?php require_once 'footer.php'; ?>