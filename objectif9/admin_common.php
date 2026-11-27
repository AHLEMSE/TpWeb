
<?php
// admin_common.php : constantes et fonctions partagées par les pages d'administration
require_once __DIR__ . '/config.php';
requireAdmin();
 
const STATUSES = ['submitted', 'reviewed', 'accepted', 'rejected'];
 
const STATUS_LABELS = [
    'submitted' => 'Submitted',
    'reviewed'  => 'Reviewed',
    'accepted'  => 'Accepted',
    'rejected'  => 'Rejected',
];
 

// Lit un texte envoyé par un formulaire, sans planter si la valeur est inattendue
function postText(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
 
// Champs cachés communs à chaque petit formulaire d'action
function hiddenFields(int $id, string $view, string $filter): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">'
         . '<input type="hidden" name="id" value="' . $id . '">'
         . '<input type="hidden" name="view" value="' . e($view) . '">'
         . '<input type="hidden" name="filter" value="' . e($filter) . '">';
}
 
// Adresse de retour vers la liste, avec la même vue (active/archived) et le même filtre
function backUrl(string $flash): string
{
    $view   = $_POST['view'] ?? 'active';
    $filter = $_POST['filter'] ?? 'all';
 
    $params = ['done' => $flash];
    if ($view === 'archived') {
        $params['view'] = 'archived';
    }
    if (is_string($filter) && in_array($filter, STATUSES, true)) {
        $params['status'] = $filter;
    }
    return 'admin.php?' . http_build_query($params);
}
 
// Noms des fichiers PDF liés à une liste de demandes
function collectStoredNames(PDO $pdo, array $proposalIds): array
{
    if (!$proposalIds) {
        return [];
    }
    $in   = implode(',', array_fill(0, count($proposalIds), '?'));
    $stmt = $pdo->prepare("SELECT stored_name FROM proposal_files WHERE proposal_id IN ($in)");
    $stmt->execute(array_values($proposalIds));
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
 
// Supprime ces fichiers du disque
function removeStoredFiles(array $names): void
{
    foreach ($names as $name) {
        $path = UPLOAD_DIR . '/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
 
