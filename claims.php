<?php
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user']['id'];
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_id'], $_POST['action'])) {
    $claimId = (int)$_POST['claim_id'];
    $action = $_POST['action'];

    $stmt = $pdo->prepare('SELECT claims.*, items.user_id AS owner_id, items.status AS item_status FROM claims JOIN items ON claims.item_id = items.id WHERE claims.id = ?');
    $stmt->execute([$claimId]);
    $claim = $stmt->fetch();

    if ($claim && $claim['owner_id'] == $uid) {
        if ($action === 'approve') {
            // SIGNATURE FEATURE: Eşya zaten teslim edildiyse ikinci bir talebin onaylanmasını sunucu tarafında engelle
            if ($claim['item_status'] === 'returned') {
                $err = 'Bu eşya zaten teslim edildiği için başka bir talep onaylanamaz.';
            } else {
                $pdo->prepare('UPDATE claims SET status = ? WHERE id = ?')->execute(['approved', $claimId]);
                $pdo->prepare('UPDATE claims SET status = ? WHERE item_id = ? AND id != ?')->execute(['rejected', $claim['item_id'], $claimId]);
                $pdo->prepare('UPDATE items SET status = ? WHERE id = ?')->execute(['returned', $claim['item_id']]);
                $msg = 'Talep onaylandı ve eşya teslim edildi olarak işaretlendi.';
            }
        } elseif ($action === 'reject') {
            $pdo->prepare('UPDATE claims SET status = ? WHERE id = ?')->execute(['rejected', $claimId]);
            $msg = 'Talep reddedildi.';
        }
    }
}

$incoming = $pdo->prepare('SELECT claims.*, items.title AS item_title, items.status AS item_status, users.name AS claimer_name FROM claims JOIN items ON claims.item_id = items.id JOIN users ON claims.claimer_id = users.id WHERE items.user_id = ? ORDER BY claims.created_at DESC');
$incoming->execute([$uid]);
$incomingClaims = $incoming->fetchAll();

$outgoing = $pdo->prepare('SELECT claims.*, items.title AS item_title FROM claims JOIN items ON claims.item_id = items.id WHERE claims.claimer_id = ? ORDER BY claims.created_at DESC');
$outgoing->execute([$uid]);
$outgoingClaims = $outgoing->fetchAll();

require_once 'header.php';
?>
<h2>Teslim Taleplerim</h2>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<h3>İlanlarıma Gelen Talepler</h3>
<table>
    <thead>
        <tr><th>Eşya</th><th>Talep Eden</th><th>Mesaj</th><th>Durum</th><th>İşlem</th></tr>
    </thead>
    <tbody>
        <?php foreach ($incomingClaims as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['item_title']) ?></td>
                <td><?= htmlspecialchars($c['claimer_name']) ?></td>
                <td><?= htmlspecialchars($c['message']) ?></td>
                <td><?= htmlspecialchars($c['status']) ?></td>
                <td>
                    <?php if ($c['status'] === 'pending' && $c['item_status'] === 'open'): ?>
                        <form method="POST" action="claims.php" style="display:inline;">
                            <input type="hidden" name="claim_id" value="<?= (int)$c['id'] ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn-primary">Onayla &amp; Teslim Et</button>
                        </form>
                        <form method="POST" action="claims.php" style="display:inline;">
                            <input type="hidden" name="claim_id" value="<?= (int)$c['id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn-danger">Reddet</button>
                        </form>
                    <?php else: ?>
                        <span>İşlem tamamlandı</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3 style="margin-top:24px;">Gönderdiğim Talepler</h3>
<table>
    <thead>
        <tr><th>Eşya</th><th>Mesajım</th><th>Durum</th></tr>
    </thead>
    <tbody>
        <?php foreach ($outgoingClaims as $o): ?>
            <tr>
                <td><?= htmlspecialchars($o['item_title']) ?></td>
                <td><?= htmlspecialchars($o['message']) ?></td>
                <td><?= htmlspecialchars($o['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once 'footer.php'; ?>