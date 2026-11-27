<?php
require 'config.php';
 
$errors = [];
$name   = '';
$email  = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
 
    if ($name === '') {
        $errors[] = 'Please enter your full name.';
    }
    if (!isEsiEmail($email)) {
        $errors[] = 'Only ESI email addresses (@' . ALLOWED_DOMAIN . ') are accepted.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'The password must contain at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }
 
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
 
        if ($stmt->fetch()) {
            $errors[] = 'An account already exists with this email.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
            );
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
 
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Project Holder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h2>Create an account</h2>
    <p>Only ESI email addresses (@<?= e(ALLOWED_DOMAIN) ?>) are accepted.</p>
 
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
 
    <form method="post" class="auth-form">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
 
        <label for="email">ESI email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>"
               pattern="[^@\s]+@<?= e(str_replace('.', '\.', ALLOWED_DOMAIN)) ?>"
               title="Use your ESI address (name@<?= e(ALLOWED_DOMAIN) ?>)" required>
 
        <label for="password">Password (8 characters minimum)</label>
        <input type="password" id="password" name="password" minlength="8" required>
 
        <label for="confirm">Confirm the password</label>
        <input type="password" id="confirm" name="confirm" minlength="8" required>
 
        <button type="submit">Register</button>
    </form>
 
    <p>Already registered? <a href="login.php">Log in</a> | <a href="index.php">Back to the site</a></p>
</main>
</body>
</html>