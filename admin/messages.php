<?php
/**
 * Admin - Contact Messages
 */
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Contact Messages';

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([(int)$_GET['delete']]);
    setFlash('success', 'Message deleted.');
    redirect(SITE_URL . '/admin/messages.php');
}

if (isset($_GET['read'])) {
    $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([(int)$_GET['read']]);
}

$viewId = (int)($_GET['id'] ?? 0);
if ($viewId) {
    $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([$viewId]);
    $msg = $pdo->prepare('SELECT * FROM contact_messages WHERE id = ?');
    $msg->execute([$viewId]);
    $msg = $msg->fetch();
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-<?= $viewId && $msg ? '5' : '12' ?>">
        <div class="admin-card">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead><tr><th>From</th><th>Subject</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($messages as $m): ?>
                        <tr class="<?= !$m['is_read'] ? 'table-warning' : '' ?>">
                            <td>
                                <strong><?= clean($m['name']) ?></strong>
                                <?php if (!$m['is_read']): ?><span class="badge bg-danger">New</span><?php endif; ?>
                                <br><small class="text-muted"><?= clean($m['email']) ?></small>
                            </td>
                            <td><?= clean($m['subject'] ?: '—') ?></td>
                            <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                            <td>
                                <a href="?id=<?= $m['id'] ?>" class="btn btn-sm btn-admin-outline">View</a>
                                <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Delete this message?"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($messages)): ?><tr><td colspan="4" class="text-center text-muted py-4">No messages.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php if ($viewId && $msg): ?>
    <div class="col-lg-7">
        <div class="admin-card">
            <h5>Message from <?= clean($msg['name']) ?></h5>
            <p class="mb-1"><strong>Email:</strong> <a href="mailto:<?= clean($msg['email']) ?>"><?= clean($msg['email']) ?></a></p>
            <?php if ($msg['phone']): ?><p class="mb-1"><strong>Phone:</strong> <?= clean($msg['phone']) ?></p><?php endif; ?>
            <p class="mb-1"><strong>Subject:</strong> <?= clean($msg['subject'] ?: '—') ?></p>
            <p class="mb-1"><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?></p>
            <hr>
            <p style="white-space:pre-wrap;"><?= clean($msg['message']) ?></p>
            <a href="mailto:<?= clean($msg['email']) ?>?subject=Re: <?= urlencode($msg['subject'] ?? '') ?>" class="btn btn-admin">Reply via Email</a>
            <a href="?delete=<?= $msg['id'] ?>" class="btn btn-outline-danger" data-confirm="Delete?">Delete</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
