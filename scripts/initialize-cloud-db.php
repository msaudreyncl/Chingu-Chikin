<?php
/**
 * Initialize an empty deployment database with the seven application tables,
 * catalog seed data and a newly configured administrator.
 *
 * Run from the command line with DB_* and ADMIN_PASSWORD environment variables.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$database = getenv('DB_NAME');
$password = getenv('ADMIN_PASSWORD');
$email = getenv('ADMIN_EMAIL') ?: 'admin@chinguchikin.com';

if (!$database || $database === 'chingu_chikin_dbms' || !getenv('DB_HOST') || !getenv('DB_USER') || getenv('DB_PASSWORD') === false) {
    fwrite(STDERR, "Specify the deployment database using DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASSWORD.\n");
    exit(1);
}
if (!$password || strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180) {
    fwrite(STDERR, "Set ADMIN_PASSWORD to a new password of 12-72 bytes and provide a valid ADMIN_EMAIL if desired.\n");
    exit(1);
}

$tables = ['users', 'categories', 'products', 'product_variants', 'orders', 'order_items', 'payments'];
try {
    $pdo = Database::getConnection();
    $existing = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    // An empty or partially created deployment schema can be safely initialized.
    if (array_diff($existing, $tables)) {
        throw new RuntimeException('The deployment database contains unexpected tables.');
    }
    foreach ($existing as $table) {
        if ($pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn() > 0) {
            throw new RuntimeException('The deployment database already contains records.');
        }
    }

    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    $schema = substr($schema, strpos($schema, 'CREATE TABLE IF NOT EXISTS'));
    $seeds = file_get_contents(__DIR__ . '/../database/seeds.sql');
    $seeds = substr($seeds, strpos($seeds, 'INSERT INTO categories'));

    foreach (preg_split('/;[ \t]*(?:\r?\n|$)/', $schema) as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }

    foreach (['categories', 'products', 'product_variants'] as $table) {
        $pdo->exec("ALTER TABLE $table AUTO_INCREMENT = 1");
    }
    $pdo->beginTransaction();
    // The menu seed relies on sequential catalog IDs in a fresh schema.
    foreach (preg_split('/;[ \t]*(?:\r?\n|$)/', $seeds) as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }
    $admin = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
    $admin->execute(['Admin User', $email, password_hash($password, PASSWORD_DEFAULT)]);
    $pdo->commit();
    echo "Initialized all seven tables, the Chingu Chikin catalog, and administrator $email.\n";
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Database initialization failed: " . $error->getMessage() . "\n");
    exit(1);
}
