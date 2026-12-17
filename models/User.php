<?php
/**
 * models/User.php
 * Data-access methods for the `users` table.
 */
class User
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Find a user record by email address.
     * Returns the full row as an associative array, or null if not found.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT user_id, name, email, password_hash, phone, role, is_active, created_at
               FROM users
              WHERE email = :email
              LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Find a user record by primary key.
     * Returns the row or null.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT user_id, name, email, phone, role, is_active, created_at
               FROM users
              WHERE user_id = :id
              LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Insert a new customer account.
     * Returns the new user_id on success.
     *
     * @param string $name
     * @param string $email
     * @param string $password  Plain-text; hashed here before storage.
     * @param string $phone
     * @return int  The new user_id.
     */
    public function create(string $name, string $email, string $password, string $phone = ''): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash, phone, role)
             VALUES (:name, :email, :hash, :phone, \'customer\')'
        );
        $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
            ':hash'  => $hash,
            ':phone' => $phone,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Check whether an email address is already registered.
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    public function updateCustomerProfile(int $userId, string $name, string $phone): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users SET name = ?, phone = ? WHERE user_id = ? AND role = 'customer' AND is_active = 1"
        );
        $stmt->execute([$name, $phone, $userId]);
    }

    // ── Static admin helpers ──────────────────────────────────────

    public static function getAll(): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT user_id, name, email, phone, role, is_active, created_at
             FROM users ORDER BY created_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function updateRole(int $userId, string $role): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE user_id = ?');
        $stmt->execute([$role, $userId]);
    }

    public static function toggleActive(int $userId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET is_active = NOT is_active WHERE user_id = ?');
        $stmt->execute([$userId]);
    }
}
