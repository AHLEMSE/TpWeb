
<?php
// app/AdminModel.php : MODELE - toutes les requêtes SQL sur la table admins

class AdminModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    // Renvoie l'administrateur correspondant à ce nom d'utilisateur, ou null
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, password_hash FROM admins WHERE username = ?'
        );
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        return $admin === false ? null : $admin;
    }

    // Renvoie l'administrateur si le nom d'utilisateur et le mot de passe sont corrects, sinon null
    public function authenticate(string $username, string $password): ?array
    {
        $admin = $this->findByUsername($username);

        if ($admin === null || !password_verify($password, $admin['password_hash'])) {
            return null;
        }
        return $admin;
    }

    // Crée un compte administrateur (le mot de passe est haché avant d'être stocké)
    public function create(string $username, string $password): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO admins (username, password_hash) VALUES (?, ?)'
        );
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    }
}