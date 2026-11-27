<?php
// app/UserModel.php : MODELE - toutes les requêtes SQL sur la table users

class UserModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    // Renvoie l'utilisateur correspondant à cet email, ou null
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, full_name, email, password_hash, is_blocked FROM users WHERE email = ?'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch() !== false;
    }

    
    public function create(string $fullName, string $email, string $password): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);
    }

   
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }

   
    public function isActive(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT is_blocked FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row !== false && !$row['is_blocked'];
    }
}