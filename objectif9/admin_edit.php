
<?php
require 'admin_common.php';
 
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
 
$stmt = $pdo->prepare(
    "SELECT p.*, u.full_name, u.email
     FROM proposals p
     JOIN users u ON u.id = p.user_id
     WHERE p.id = ? AND p.status <> 'draft'"
);
$stmt->execute([$id]);
$p = $stmt->fetch();
 
if (!$p) {
    http_response_code(404);
    exit('Proposal not found.');
}
 
$errors = [];
$values = [
    'program'     => $p['program'],
    'call'        => $p['call_name'],
    'description' => $p['description'],
    'partners'    => $p['partners'],
    'support'     => $p['support'],
    'status'      => $p['status'],
    'admin_note'  => (string) $p['admin_note'],
];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
 
    $values = [
        'program'     => postText('program'),
        'call'        => postText('call'),
        'description' => postText('description'),
        'partners'    => postText('partners'),
        'support'     => postText('support'),
        'status'      => postText('status'),
        'admin_note'  => postText('admin_note'),
    ];
 
    if (!in_array($values['program'], PROGRAMS, true)) {
        $errors[] = 'Please choose a valid program.';
    }
    if (!in_array($values['call'], CALLS, true)) {
        $errors[] = 'Please choose a valid call.';
    }
    if ($values['description'] === '') {
        $errors[] = 'The description cannot be empty.';
    }
    if (!in_array($values['status'], STATUSES, true)) {
        $errors[] = 'Please choose a valid status.';
    }
 
    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE proposals
             SET program = ?, call_name = ?, description = ?, partners = ?, support = ?,
                 status = ?, admin_note = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $values['program'], $values['call'], $values['description'], $values['partners'],
            $values['support'], $values['status'],
            $values['admin_note'] === '' ? null : $values['admin_note'],
            $id,
        ]);
 
        header('Location: ' . backUrl('edited'));
        exit;
    }
}
 
// Informations en lecture seule
$stmt = $pdo->prepare(
    'SELECT institution, member_name, grade, role FROM proposal_members WHERE proposal_id = ?'
);
$stmt->execute([$id]);
$members = $stmt->fetchAll();
 
$stmt = $pdo->prepare('SELECT id, original_name FROM proposal_files WHERE proposal_id = ?');
$stmt->execute([$id]);
$files = $stmt->fetchAll();
 
$pageTitle = 'Edit proposal #' . $id;
require __DIR__ . '/admin_header.php';
?>
 
<main>
    <h2>Edit proposal #<?= (int) $id ?></h2>
 
    <p>
        Applicant: <?= e($p['full_name']) ?> (<?= e($p['email']) ?>)<br>
        Submitted on <?= e(date('d/m/Y H:i', strtotime($p['created_at']))) ?>
    </p>
 
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
 
    <form method="post" class="auth-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <input type="hidden" name="view" value="<?= $p['archived'] ? 'archived' : 'active' ?>">
 
        <label for="program">Program</label>
        <select id="program" name="program">
            <?php foreach (PROGRAMS as $prog): ?>
                <option value="<?= e($prog) ?>"<?= $values['program'] === $prog ? ' selected' : '' ?>>
                    <?= e(strtoupper($prog)) ?>
                </option>
            <?php endforeach; ?>
        </select>
 
        <label for="call">Call</label>
        <select id="call" name="call">
            <?php foreach (CALLS as $call): ?>
                <option value="<?= e($call) ?>"<?= $values['call'] === $call ? ' selected' : '' ?>>
                    <?= e(ucfirst($call)) ?>
                </option>
            <?php endforeach; ?>
        </select>
 
        <label for="description">Project description</label>
        <textarea id="description" name="description" rows="8"><?= e($values['description']) ?></textarea>
 
        <label for="partners">Partners</label>
        <textarea id="partners" name="partners" rows="5"><?= e($values['partners']) ?></textarea>
 
        <label for="support">Support needs</label>
        <textarea id="support" name="support" rows="4"><?= e($values['support']) ?></textarea>
 
        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach (STATUSES as $s): ?>
                <option value="<?= e($s) ?>"<?= $values['status'] === $s ? ' selected' : '' ?>>
                    <?= e(STATUS_LABELS[$s]) ?>
                </option>
            <?php endforeach; ?>
        </select>
 
        <label for="admin_note">Remarks</label>
        <textarea id="admin_note" name="admin_note" rows="4"><?= e($values['admin_note']) ?></textarea>
 
        <button type="submit">Save changes</button>
        <a href="admin.php">Cancel</a>
    </form>
 
    <h3>Team</h3>
    <?php if (!$members): ?>
        <p>No member.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($members as $m): ?>
            <li><?= e($m['member_name']) ?> (<?= e($m['institution']) ?>), <?= e($m['grade']) ?>, <?= e($m['role']) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
 
    <h3>Files</h3>
    <?php if (!$files): ?>
        <p>No file.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($files as $f): ?>
            <li><a href="download.php?id=<?= (int) $f['id'] ?>"><?= e($f['original_name']) ?></a></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
 
