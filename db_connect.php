<?php
/**
 * Bishop Balya College — Database Connection (PDO)
 * Returns a single shared PDO instance via bbc_db().
 *
 * Security: All queries elsewhere MUST use prepared statements.
 */

require_once __DIR__ . '/includes/config.php';

/** @var PDO|null Shared connection singleton */
$pdo = null;

/**
 * Return a shared PDO connection, creating it on first call.
 *
 * @return PDO
 */
function bbc_db(): PDO
{
    global $pdo;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // assoc arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                    // real prepared statements
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Don't leak credentials or raw DSN to the user
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        die('Database connection error. Please try again later.');
    }

    return $pdo;
}
