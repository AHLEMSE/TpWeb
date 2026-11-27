<?php
// download.php : envoie un PDF à l'administrateur ou au propriétaire de la demande
require 'config.php';
if (!isAdmin()) {
    requireLogin();   // un administrateur n'a pas de session utilisateur
}
 
$id = (int) ($_GET['id'] ?? 0);
 
$stmt = $pdo->prepare(
    'SELECT f.original_name, f.stored_name, p.user_id
     FROM proposal_files f
     JOIN proposals p ON p.id = f.proposal_id
     WHERE f.id = ?'
);
$stmt->execute([$id]);
$file = $stmt->fetch();
 
if (!$file || (!isAdmin() && (int) $file['user_id'] !== (int) $_SESSION['user_id'])) {
    http_response_code(404);
    exit('File not found.');
}
 
$path = UPLOAD_DIR . '/' . $file['stored_name'];
if (!is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}
 
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="document.pdf"; filename*=UTF-8\'\'' . rawurlencode($file['original_name']));
readfile($path);