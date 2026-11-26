<?php
/**
 * Bishop Balya College — Main Configuration File
 * Root-level config with database connection and site settings.
 *
 * This file is standalone — it does not depend on includes/config.php.
 * Existing files (db_connect.php, includes/config.php) still work unchanged.
 *
 * Author: Katusiime Oliver (2025/U/MMU/BIT/00308)
 */

// ============================================================
// DATABASE SETTINGS
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'bishop_balya_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ============================================================
// SITE SETTINGS
// ============================================================

define('SITE_NAME', 'Bishop Balya College');
define('SITE_TAGLINE', 'Knowledge · Faith · Service');
define('SITE_URL', 'http://localhost/Bishop-Balya');

// ============================================================
// EMAIL ADDRESSES
// ============================================================

define('EMAIL_INFO', 'info@bishopbalyacollege.ac.ug');
define('EMAIL_ADMISSIONS', 'admissions@bishopbalyacollege.ac.ug');

// ============================================================
// PHYSICAL ADDRESS
// ============================================================

define('SITE_ADDRESS', 'Fort Portal City, Uganda');

// ============================================================
// SESSION SETTINGS
// ============================================================

define('SESSION_NAME', 'BBC_ADMIN');
define('SESSION_LIFETIME', 3600); // 1 hour

// ============================================================
// UPLOAD SETTINGS
// ============================================================

define('UPLOAD_MAX_SIZE', 536870912); // 512MB in bytes
define('UPLOAD_DIR_IMAGES', __DIR__ . '/uploads/images');
define('UPLOAD_DIR_VIDEOS', __DIR__ . '/uploads/videos');
define('UPLOAD_DIR_MEDIA', __DIR__ . '/uploads/media');
define('UPLOAD_DIR_SLIDES', __DIR__ . '/uploads/slides');
define('UPLOAD_DIR_STAFF', __DIR__ . '/uploads/staff');

define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);

// ============================================================
// ERROR REPORTING
// ============================================================

error_reporting(E_ALL);
ini_set('display_errors', '1');

// ============================================================
// TIMEZONE
// ============================================================

date_default_timezone_set('Africa/Kampala');

// ============================================================
// DATABASE CONNECTION (PDO)
// ============================================================

/**
 * Get a shared PDO database connection.
 * Created once, reused on every call after.
 *
 * @return PDO
 */
function config_db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        die('Database connection error. Please try again later.');
    }

    return $pdo;
}
