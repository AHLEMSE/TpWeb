<?php
require 'config.php';
 
if (isAdmin()) {
    header('Location: admin.php');
    exit;
}
 
$error = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
 
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
 
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
 
        header('Location: admin.php');
        exit;
    }
 
    usleep(500000);   
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Administration login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h2>Administration</h2>
 
    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>
 
    <form method="post" class="auth-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" required>
 
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
 
        <button type="submit">Log in</button>
    </form>
</main>
</body>
</html>