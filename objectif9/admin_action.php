<?php
// admin_action.php : archiver, restaurer ou supprimer une demande
require 'admin_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}
checkCsrf();

$id     = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($id <= 0 || !in_array($action, ['archive', 'unarchive', 'delete'], true)) {
    http_response_code(400);
    exit('Invalid data.');
}

if ($action === 'archive') {
    $pdo->prepare('UPDATE proposals SET archived = 1 WHERE id = ?')->execute([$id]);
    $flash = 'archived';

} elseif ($action === 'unarchive') {
    $pdo->prepare('UPDATE proposals SET archived = 0 WHERE id = ?')->execute([$id]);
    $flash = 'unarchived';

} else {
    $names = collectStoredNames($pdo, [$id]);                            // 1. on note les fichiers
    $pdo->prepare('DELETE FROM proposals WHERE id = ?')->execute([$id]); // 2. la base (membres et fichiers en cascade)
    removeStoredFiles($names);                                           // 3. les PDF sur le disque
    $flash = 'deleted';
}

header('Location: ' . backUrl($flash));
exit;