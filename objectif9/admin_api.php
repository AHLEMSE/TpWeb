<?php
// admin_api.php : interface JSON pour le tableau des demandes.
// Appelée en AJAX par admin.js (jamais ouverte comme une page).
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Envoie une réponse JSON et arrête le script
function jsonOut(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

// Pas de redirection HTML ici : le script JavaScript attend du JSON
if (!isAdmin()) {
    jsonOut(['error' => 'Not logged in as administrator.'], 401);
}

require __DIR__ . '/admin_common.php';

// ---------- Liste des demandes ----------
function loadList(PDO $pdo, string $view, string $filter): array
{
    $isArchived = ($view === 'archived') ? 1 : 0;

    $totals = $pdo->query(
        "SELECT archived, COUNT(*) FROM proposals WHERE status <> 'draft' GROUP BY archived"
    )->fetchAll(PDO::FETCH_KEY_PAIR);

    $stmt = $pdo->prepare(
        "SELECT status, COUNT(*) FROM proposals WHERE status <> 'draft' AND archived = ? GROUP BY status"
    );
    $stmt->execute([$isArchived]);
    $counts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // Triées par date : la plus récente en premier
    $sql = "SELECT p.id, p.program, p.call_name, p.description, p.partners, p.support,
                   p.status, p.admin_note, p.created_at, u.full_name, u.email
            FROM proposals p
            JOIN users u ON u.id = p.user_id
            WHERE p.status <> 'draft' AND p.archived = ?";
    $params = [$isArchived];
    if ($filter !== 'all') {
        $sql .= ' AND p.status = ?';
        $params[] = $filter;
    }
    $sql .= ' ORDER BY p.created_at DESC, p.id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $membersStmt = $pdo->prepare(
        'SELECT institution, member_name, grade, role FROM proposal_members WHERE proposal_id = ?'
    );
    $filesStmt = $pdo->prepare('SELECT id, original_name FROM proposal_files WHERE proposal_id = ?');

    $proposals = [];
    foreach ($rows as $p) {
        $membersStmt->execute([$p['id']]);
        $filesStmt->execute([$p['id']]);

        $files = [];
        foreach ($filesStmt->fetchAll() as $f) {
            $files[] = ['id' => (int) $f['id'], 'name' => $f['original_name']];
        }

        $proposals[] = [
            'id'          => (int) $p['id'],
            'date'        => date('d/m/Y H:i', strtotime($p['created_at'])),
            'full_name'   => $p['full_name'],
            'email'       => $p['email'],
            'program'     => $p['program'],
            'call_name'   => $p['call_name'],
            'description' => $p['description'],
            'partners'    => $p['partners'],
            'support'     => $p['support'],
            'status'      => $p['status'],
            'admin_note'  => (string) $p['admin_note'],
            'members'     => $membersStmt->fetchAll(),
            'files'       => $files,
        ];
    }

    $statuses  = [];
    $countsOut = [];
    foreach (STATUSES as $s) {
        $statuses[]    = ['value' => $s, 'label' => STATUS_LABELS[$s]];
        $countsOut[$s] = (int) ($counts[$s] ?? 0);
    }

    return [
        'csrf'      => csrfToken(),
        'view'      => $view,
        'filter'    => $filter,
        'totals'    => ['active' => (int) ($totals[0] ?? 0), 'archived' => (int) ($totals[1] ?? 0)],
        'counts'    => $countsOut,
        'statuses'  => $statuses,
        'proposals' => $proposals,
    ];
}

// ---------- GET : renvoie la liste ----------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $view   = (($_GET['view'] ?? '') === 'archived') ? 'archived' : 'active';
    $filter = $_GET['status'] ?? 'all';
    if (!is_string($filter) || !in_array($filter, STATUSES, true)) {
        $filter = 'all';
    }
    jsonOut(loadList($pdo, $view, $filter));
}

// ---------- POST : modifie une demande ----------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonOut(['error' => 'Method not allowed.'], 405);
}

$sent = $_POST['csrf'] ?? '';
if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
    jsonOut(['error' => 'Invalid request token. Reload the page.'], 403);
}

$action = $_POST['action'] ?? '';
$id     = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    jsonOut(['error' => 'Invalid proposal.'], 400);
}

switch ($action) {
    case 'update':
        $status = postText('status');
        $note   = postText('admin_note');
        if (!in_array($status, STATUSES, true)) {
            jsonOut(['error' => 'Invalid status.'], 400);
        }
        $stmt = $pdo->prepare(
            "UPDATE proposals SET status = ?, admin_note = ? WHERE id = ? AND status <> 'draft'"
        );
        $stmt->execute([$status, $note === '' ? null : $note, $id]);
        jsonOut(['ok' => true, 'message' => 'The status and remarks have been saved.']);

    case 'archive':
        $pdo->prepare('UPDATE proposals SET archived = 1 WHERE id = ?')->execute([$id]);
        jsonOut(['ok' => true, 'message' => 'The proposal has been archived.']);

    case 'unarchive':
        $pdo->prepare('UPDATE proposals SET archived = 0 WHERE id = ?')->execute([$id]);
        jsonOut(['ok' => true, 'message' => 'The proposal has been restored.']);

    case 'delete':
        $names = collectStoredNames($pdo, [$id]);                             // 1. noms des PDF
        $pdo->prepare('DELETE FROM proposals WHERE id = ?')->execute([$id]);  // 2. base (cascade)
        removeStoredFiles($names);                                            // 3. disque
        jsonOut(['ok' => true, 'message' => 'The proposal has been deleted.']);

    default:
        jsonOut(['error' => 'Unknown action.'], 400);
}