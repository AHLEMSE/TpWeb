<?php
// admin_user_action.php : bloquer, débloquer ou supprimer un utilisateur
require 'admin_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_users.php');
    exit;
}
checkCsrf();

$id     = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($id <= 0 || !in_array($action, ['block', 'unblock', 'delete'], true)) {
    http_response_code(400);
    exit('Invalid data.');
}

if ($action === 'block') {
    $pdo->prepare('UPDATE users SET is_blocked = 1 WHERE id = ?')->execute([$id]);
    $flash = 'blocked';

} elseif ($action === 'unblock') {
    $pdo->prepare('UPDATE users SET is_blocked = 0 WHERE id = ?')->execute([$id]);
    $flash = 'unblocked';

} else {
    // Fichiers PDF de toutes ses demandes
    $stmt = $pdo->prepare('SELECT id FROM proposals WHERE user_id = ?');
    $stmt->execute([$id]);
    $names = collectStoredNames($pdo, $stmt->fetchAll(PDO::FETCH_COLUMN));

    // Supprime l'utilisateur : ses demandes, membres et fichiers partent en cascade
    $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
    removeStoredFiles($names);
    $flash = 'deleted';
}

header('Location: admin_users.php?done=' . $flash);
exit;