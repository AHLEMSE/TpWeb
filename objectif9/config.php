<?php
// config.php : session, chargement automatique des classes et fonctions communes

session_start();

// Chargement automatique : "new UserModel()" charge le fichier app/UserModel.php
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/app/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Connexion partagée avec les pages qui n'utilisent pas encore les classes (admin, soumission...)
$pdo = Database::connection();

const UPLOAD_DIR = __DIR__ . '/uploads';

// Déconnecte automatiquement un utilisateur supprimé ou bloqué par l'administrateur
if (isset($_SESSION['user_id']) && !(new UserModel())->isActive((int) $_SESSION['user_id'])) {
    unset($_SESSION['user_id'], $_SESSION['user_name']);
}

// Vrai si un utilisateur est connecté
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// Protège l'affichage d'un texte venant de l'utilisateur
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Vrai si l'administrateur est connecté
function isAdmin(): bool
{
    return isset($_SESSION['admin_id']);
}

// Redirige vers la connexion si l'utilisateur n'est pas connecté
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Réservé aux administrateurs
function requireAdmin(): void
{
    if (!isAdmin()) {
        header('Location: admin_login.php');
        exit;
    }
}

// Jeton secret, propre à la session, mis dans chaque formulaire d'action
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Refuse la requête si le jeton reçu n'est pas le bon
function checkCsrf(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(403);
        exit('Invalid request.');
    }
}