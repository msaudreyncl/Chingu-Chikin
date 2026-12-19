<?php
/**
 * config/database.php
 * PDO singleton — returns a single shared PDO connection.
 * Usage: $pdo = Database::getConnection();
 */

class Database
{
    private static ?PDO $instance = null;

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
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $port = getenv('DB_PORT') ?: '3306';
            $name = getenv('DB_NAME') ?: 'chingu_chikin_dbms';
            $user = getenv('DB_USER') ?: 'root';
            $password = getenv('DB_PASSWORD');
            $production = getenv('APP_ENV') === 'production';
            if ($production && (!getenv('DB_HOST') || !getenv('DB_NAME') || !getenv('DB_USER') || !$password)) {
                throw new RuntimeException('Hosted MySQL configuration is incomplete.');
            }

            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $remote = $production || !in_array($host, ['127.0.0.1', 'localhost', '::1'], true);
            if ($remote) {
                // Railway's default MySQL certificate is self-signed.
                $options[PDO::MYSQL_ATTR_SSL_CIPHER] = 'DEFAULT';
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }

            $pdo = new PDO($dsn, $user, $password === false ? '' : $password, $options);
            if ($remote) {
                $ssl = $pdo->query("SHOW SESSION STATUS LIKE 'Ssl_cipher'")->fetch();
                if (empty($ssl['Value'])) {
                    throw new RuntimeException('Hosted MySQL requires an encrypted connection.');
                }
            }
            $pdo->exec("SET time_zone = '+08:00'");
            self::$instance = $pdo;
        }

        return self::$instance;
    }
}
