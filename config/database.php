<?php
/**
 * config/database.php
 * PDO singleton — returns a single shared PDO connection.
 * Usage: $pdo = Database::getConnection();
 */

class Database
{
    private static ?PDO $instance = null;

    // ── Connection settings ────────────────────────────────────
    private static string $host    = '127.0.0.1';
    private static string $port    = '3306';
    private static string $dbname  = 'chingu_chikin_dbms';
    private static string $user    = 'root';
    private static string $pass    = '';
    private static string $charset = 'utf8mb4';

    /** Prevent direct instantiation. */
    private function __construct() {}

    /** Prevent cloning. */
    private function __clone() {}

    /**
     * Returns the shared PDO instance, creating it on first call.
     *
     * @throws PDOException if the connection cannot be established.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                self::$host,
                self::$port,
                self::$dbname,
                self::$charset
            );

            self::$instance = new PDO($dsn, self::$user, self::$pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$instance;
    }
}
