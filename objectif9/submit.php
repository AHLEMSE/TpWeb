<?php

require 'config.php';
requireLogin();
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#proposalForm');
    exit;
}
 
const MAX_FILE_SIZE = 5 * 1024 * 1024;  
 

$programs = ['horizon', 'cbhe', 'pnr', 'cnepru'];
$calls    = ['horizons', 'erasmus', 'prima'];
$grades   = ['professor', 'associate', 'lecturer', 'phd'];
$roles    = ['coordinator', 'researcher'];
 

function clean($value): string
{
    return is_string($value) ? trim($value) : '';
}
 
function postArray(string $key): array
{
    $value = $_POST[$key] ?? [];
    return is_array($value) ? $value : [];
}
 
$status      = (clean($_POST['action'] ?? '') === 'draft') ? 'draft' : 'submitted';
$program     = clean($_POST['program'] ?? '');
$call        = clean($_POST['call'] ?? '');
$description = clean($_POST['proposal'] ?? '');
$partners    = clean($_POST['partners'] ?? '');
$support     = clean($_POST['support'] ?? '');
 
$errors = [];
 
if (!in_array($program, $programs, true)) {
    $errors[] = 'Please choose a valid program.';
}
if (!in_array($call, $calls, true)) {
    $errors[] = 'Please choose a valid call.';
}
if ($status === 'submitted' && $description === '') {
    $errors[] = 'Please describe your project before submitting.';
}
 

$institutions = postArray('institution');
$names        = postArray('member_name');
$memberGrades = postArray('grade');
$memberRoles  = postArray('role');
$members      = [];
 
foreach ($names as $i => $rawName) {
    $name        = clean($rawName);
    $institution = clean($institutions[$i] ?? '');
    $grade       = clean($memberGrades[$i] ?? '');
    $role        = clean($memberRoles[$i] ?? '');
 
    if ($name === '' && $institution === '') {
        continue;                              // ligne vide ignorée
    }
    if (!in_array($grade, $grades, true) || !in_array($role, $roles, true)) {
        $errors[] = 'Invalid grade or role in the team table.';
        break;
    }
    $members[] = [$institution, $name, $grade, $role];
}
 
// ---------- Fichiers PDF ----------
$files  = [];
$upload = $_FILES['documents'] ?? null;
 
if ($upload && is_array($upload['name'])) {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
 
    foreach ($upload['name'] as $i => $originalName) {
        if ($upload['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;                          // aucun fichier choisi
        }
        if ($upload['error'][$i] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload failed for ' . $originalName . '.';
            continue;
        }
        if ($upload['size'][$i] > MAX_FILE_SIZE) {
            $errors[] = $originalName . ' is larger than 5 MB.';
            continue;
        }
        if ($finfo->file($upload['tmp_name'][$i]) !== 'application/pdf') {
            $errors[] = $originalName . ' is not a PDF file.';
            continue;
        }
        $files[] = [mb_substr(basename($originalName), 0, 200), $upload['tmp_name'][$i]];
    }
}
 
// ---------- En cas d'erreur ----------
if ($errors) {
    http_response_code(400);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - Project Holder</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <main>
        <h2>Your proposal was not saved</h2>
        <?php foreach ($errors as $error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endforeach; ?>
        <p><a href="javascript:history.back()">Go back to the form</a></p>
    </main>
    </body>
    </html>
    <?php
    exit;
}
 
// ---------- Enregistrement ----------
try {
    $pdo->beginTransaction();   // tout est enregistré, ou rien
 
    $stmt = $pdo->prepare(
        'INSERT INTO proposals (user_id, program, call_name, description, partners, support, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$_SESSION['user_id'], $program, $call, $description, $partners, $support, $status]);
    $proposalId = (int) $pdo->lastInsertId();
 
    $stmt = $pdo->prepare(
        'INSERT INTO proposal_members (proposal_id, institution, member_name, grade, role)
         VALUES (?, ?, ?, ?, ?)'
    );
    foreach ($members as $m) {
        $stmt->execute([$proposalId, $m[0], $m[1], $m[2], $m[3]]);
    }
 
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    $stmt = $pdo->prepare(
        'INSERT INTO proposal_files (proposal_id, original_name, stored_name) VALUES (?, ?, ?)'
    );
    foreach ($files as [$originalName, $tmpPath]) {
        $storedName = bin2hex(random_bytes(16)) . '.pdf';   
        if (!move_uploaded_file($tmpPath, UPLOAD_DIR . '/' . $storedName)) {
            throw new RuntimeException('Could not save the uploaded file.');
        }
        $stmt->execute([$proposalId, $originalName, $storedName]);
    }
 
    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    exit('Something went wrong while saving your proposal. Please try again.');
}
 
header('Location: index.php?sent=' . $status . '#proposalForm');
exit;