
<?php
require 'admin_common.php';
 
$users = $pdo->query(
    "SELECT u.id, u.full_name, u.email, u.created_at, u.is_blocked,
            (SELECT COUNT(*) FROM proposals p
             WHERE p.user_id = u.id AND p.status <> 'draft') AS proposal_count
     FROM users u
     ORDER BY u.created_at DESC, u.id DESC"
)->fetchAll();
 
$messages = [
    'blocked'   => 'The user has been blocked.',
    'unblocked' => 'The user has been unblocked.',
    'deleted'   => 'The user and all their proposals have been deleted.',
];
$done    = $_GET['done'] ?? '';
$message = (is_string($done) && isset($messages[$done])) ? $messages[$done] : '';
 
$pageTitle = 'Users';
require __DIR__ . '/admin_header.php';
?>
 
<main>
    <h2>Registered users</h2>
 
    <?php if ($message !== ''): ?>
        <p class="success"><?= e($message) ?></p>
    <?php endif; ?>
 
    <p><?= count($users) ?> user(s).</p>
 
    <div class="table-wrap">
        <table class="admin-table">
            <caption>Registered users</caption>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Registered on</th>
                    <th scope="col">Proposals</th>
                    <th scope="col">Account</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="7">No registered user.</td></tr>
            <?php endif; ?>
 
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['id']) ?></td>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($u['created_at']))) ?></td>
                    <td><?= (int) $u['proposal_count'] ?></td>
                    <td>
                        <?php if ($u['is_blocked']): ?>
                            <span class="badge badge-blocked">Blocked</span>
                        <?php else: ?>
                            <span class="badge badge-active">Active</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="post" action="admin_user_action.php" class="manage-form">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <input type="hidden" name="action" value="<?= $u['is_blocked'] ? 'unblock' : 'block' ?>">
                            <button type="submit"><?= $u['is_blocked'] ? 'Unblock' : 'Block' ?></button>
                        </form>
 
                        <form method="post" action="admin_user_action.php" class="manage-form"
                              onsubmit="return confirm('Delete this user and all their proposals permanently?');">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
 
