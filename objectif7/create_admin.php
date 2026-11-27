<?php
// create_admin.php : crée un compte administrateur.
// À lancer UNE FOIS dans le terminal (jamais depuis le navigateur) :
//   C:\xampp\php\php.exe create_admin.php nom_utilisateur mot_de_passe
 
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command line only.');
}
 
require 'config.php';
 
if ($argc !== 3) {
    exit("Usage: php create_admin.php <username> <password>\n");
}
 
[, $username, $password] = $argv;
 
if (strlen($password) < 8) {
    exit("The password must contain at least 8 characters.\n");
}
 
$stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
$stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
 
echo "Administrator '$username' created.\n";
