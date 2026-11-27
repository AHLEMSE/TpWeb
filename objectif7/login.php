<?php
require 'config.php';
 
$error = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
 
    $stmt = $pdo->prepare('SELECT id, full_name, password_hash ,is_blocked, role  FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
 
    if ($user && password_verify($password, $user['password_hash'])) {
           if ($user['is_blocked']) {
            $error = 'This account has been suspended. Please contact the administrator.';
        } else {
        session_regenerate_id(true);           // nouvelle session après connexion
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
 
       $next = $_GET['next'] ?? '';
      header('Location: ' . ($next === 'proposal.php' ? 'proposal.php' : 'index.php'));
        exit;
    }
 
    }else{
        $error = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Project Holder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h2>Log in</h2>
   <?php if (($_GET['next'] ?? '') === 'proposal.php'): ?>
    <p>Please log in to add a proposal.</p>
<?php endif; ?>
    <?php if (isset($_GET['registered'])): ?>
        <p class="success">Account created. You can now log in.</p>
    <?php endif; ?>
 
    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>
 
    <form method="post" class="auth-form">
        <label for="email">ESI email</label>
        <input type="email" id="email" name="email" required>
 
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
 
        <button type="submit">Log in</button>
    </form>
 
    <p>No account yet? <a href="register.php">Register</a> | <a href="index.php">Back to the site</a></p>
</main>
</body>
</html>