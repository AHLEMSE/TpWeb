<?php
// app/AuthView.php : VUE - les pages de connexion et d'inscription, sous forme de classe.


class AuthView
{
    // Protège un texte avant de l'afficher dans la page
    private function e(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    // Début commun à toutes les pages ($noIndex : demande aux moteurs de recherche d'ignorer la page)
    private function open(string $title, bool $noIndex = false): void
    {
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($noIndex): ?>
    <meta name="robots" content="noindex">
    <?php endif; ?>
    <title><?= $this->e($title) ?> - Project Holder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php
    }

    // Fin commune à toutes les pages
    private function close(): void
    {
        ?>
</main>
</body>
</html>
<?php
    }

    // Page de connexion. $data : error, registered, mustLogin
    public function login(array $data): void
    {
        $this->open('Login');
        ?>
    <h2>Log in</h2>

    <?php if ($data['mustLogin']): ?>
        <p>Please log in to add a proposal.</p>
    <?php endif; ?>

    <?php if ($data['registered']): ?>
        <p class="success">Account created. You can now log in.</p>
    <?php endif; ?>

    <?php if ($data['error'] !== ''): ?>
        <p class="error"><?= $this->e($data['error']) ?></p>
    <?php endif; ?>

    <form method="post" class="auth-form">
        <label for="email">ESI email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Log in</button>
    </form>

    <p>No account yet? <a href="register.php">Register</a> | <a href="index.php">Back to the site</a></p>
<?php
        $this->close();
    }

    // Page d'inscription. $data : errors, name, email, allowedDomain
    public function register(array $data): void
    {
        $domain  = $data['allowedDomain'];
        $pattern = '[^@\s]+@' . str_replace('.', '\.', $domain);

        $this->open('Register');
        ?>
    <h2>Create an account</h2>
    <p>Only ESI email addresses (@<?= $this->e($domain) ?>) are accepted.</p>

    <?php foreach ($data['errors'] as $error): ?>
        <p class="error"><?= $this->e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" class="auth-form">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" value="<?= $this->e($data['name']) ?>" required>

        <label for="email">ESI email</label>
        <input type="email" id="email" name="email" value="<?= $this->e($data['email']) ?>"
               pattern="<?= $this->e($pattern) ?>"
               title="Use your ESI address (name@<?= $this->e($domain) ?>)" required>

        <label for="password">Password (8 characters minimum)</label>
        <input type="password" id="password" name="password" minlength="8" required>

        <label for="confirm">Confirm the password</label>
        <input type="password" id="confirm" name="confirm" minlength="8" required>

        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="login.php">Log in</a> | <a href="index.php">Back to the site</a></p>
<?php
        $this->close();
    }

    // Page de connexion de l'administrateur (aucun lien ne pointe vers elle). $data : error
    public function adminLogin(array $data): void
    {
        $this->open('Administration login', true);
        ?>
    <h2>Administration</h2>

    <?php if ($data['error'] !== ''): ?>
        <p class="error"><?= $this->e($data['error']) ?></p>
    <?php endif; ?>

    <form method="post" class="auth-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <button type="submit">Log in</button>
    </form>
<?php
        $this->close();
    }
}