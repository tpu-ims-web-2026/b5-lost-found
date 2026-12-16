<?php
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $type = $_POST['type'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imagePath = null;

    if (strlen($title) < 3) $errors[] = 'Başlık en az 3 karakter olmalıdır.';
    if ($categoryId <= 0) $errors[] = 'Kategori seçiniz.';
    if (!in_array($type, ['lost', 'found'], true)) $errors[] = 'İlan türü geçersiz.';
    if ($location === '') $errors[] = 'Konum bilgisi zorunludur.';
    if (strlen($description) < 5) $errors[] = 'Açıklama en az 5 karakter olmalıdır.';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Dosya yüklenirken hata oluştu.';
        } elseif ($_FILES['photo']['size'] > 1048576) {
            $errors[] = 'Fotoğraf boyutu en fazla 1 MB olabilir.';
        } else {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = mime_content_type($_FILES['photo']['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Sadece JPG, PNG veya WEBP formatında fotoğraf yükleyebilirsiniz.';
            } else {
                $newName = 'uploads/' . uniqid('item_', true) . '.' . $allowed[$mime];
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $newName)) {
                    $errors[] = 'Fotoğraf sunucuya kaydedilemedi.';
                } else {
                    $imagePath = $newName;
                }
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO items (user_id, category_id, title, description, type, location, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user']['id'], $categoryId, $title, $description, $type, $location, $imagePath]);
        header('Location: index.php');
        exit;
    }
}

require_once 'header.php';
?>
<div class="form-box">
    <h2>Yeni İlan Ekle</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>
    <form method="POST" action="add-item.php" enctype="multipart/form-data" id="itemForm">
        <div class="form-group">
            <label for="type">İlan Türü</label>
            <select id="type" name="type">
                <option value="lost">Kayıp Eşya</option>
                <option value="found">Buluntu Eşya</option>
            </select>
        </div>
        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Başlık</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="location">Kampüs Konumu</label>
            <input type="text" id="location" name="location" placeholder="Örn: Kütüphane 2. Kat" required>
        </div>
        <div class="form-group">
            <label for="description">Açıklama (<span id="charCount">0</span>/300)</label>
            <textarea id="description" name="description" rows="4" maxlength="300" required></textarea>
        </div>
        <div class="form-group">
            <label for="photo">Fotoğraf (İsteğe bağlı, maks. 1 MB)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
        </div>
        <button type="submit" class="btn-primary">İlanı Yayınla</button>
    </form>
</div>
<?php require_once 'footer.php'; ?>