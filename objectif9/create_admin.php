<?php
// create_admin.php : crée un compte administrateur.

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

(new AdminModel())->create($username, $password);

echo "Administrator '$username' created.\n";