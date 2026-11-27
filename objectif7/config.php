
<?php
// config.php : connexion à la base, session et fonctions communes
 
const ALLOWED_DOMAIN = 'esi.dz'; 
const UPLOAD_DIR     = __DIR__ . '/uploads';
 const PROPOSAL_STATUSES = [
    'submitted' => 'Submitted',
    'reviewed'  => 'Reviewed',
    'rejected'  => 'Rejected',
    'accepted'  => 'Accepted',
];
const PROGRAMS = [
    'horizon' => 'Horizon',
    'cbhe'    => 'CBHE',
    'pnr'     => 'PNR',
    'cnepru'  => 'CNEPRU',
];
const CALLS = [
    'horizons' => 'Horizons',
    'erasmus'  => 'Erasmus',
    'prima'    => 'Prima',
];
const GRADES = [
    'professor' => 'Professor',
    'associate' => 'Associate Professor',
    'lecturer'  => 'Lecturer',
    'phd'       => 'PhD Student',
];
const ROLES = [
    'coordinator' => 'Coordinator',
    'researcher'  => 'Researcher',
];
session_start();
 
$pdo = new PDO(
    'mysql:host=localhost;dbname=TDW;charset=utf8mb4',
    'root',    
    '',        // mot de passe par défaut de XAMPP (vide)
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
 
// Un utilisateur supprimé ou désactivé est déconnecté tout de suite
if (isset($_SESSION['user_id'])) {
    $check = $pdo->prepare('SELECT is_active FROM users WHERE id = ?');
    $check->execute([$_SESSION['user_id']]);
    $active = $check->fetchColumn();
 
    if ($active === false || (int) $active !== 1) {
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['role']);
    }
}
 
// Vrai si l'utilisateur est connecté
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}
 
// Protège l'affichage d'un texte venant de l'utilisateur
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
 
// Vrai si l'adresse est valide ET appartient au domaine de l'ESI
function isEsiEmail(string $email): bool
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $domain = strtolower(substr(strrchr($email, '@'), 1));
    return $domain === ALLOWED_DOMAIN;
}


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
    }}
    function storedFilePaths(PDO $pdo, array $proposalIds): array
{
    if (!$proposalIds) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($proposalIds), '?'));
    $stmt = $pdo->prepare("SELECT stored_name FROM proposal_files WHERE proposal_id IN ($placeholders)");
    $stmt->execute(array_values($proposalIds));
 
    $paths = [];
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $stored) {
        $paths[] = UPLOAD_DIR . '/' . basename($stored);
    }
    return $paths;
}
 
// Supprime des fichiers du disque
function removeFiles(array $paths): void
{
    foreach ($paths as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
}
 