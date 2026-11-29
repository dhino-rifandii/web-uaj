<?php
// config/db.php - Khusyuk Itu Mudah
// Konfigurasi Database MySQL untuk Hostinger

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

// Konfigurasi Database MySQL
// Jika ada file db.production.php di server, gunakan kredensial tersebut:
if (file_exists(__DIR__ . '/db.production.php')) {
    require __DIR__ . '/db.production.php';
} else {
    // Kredensial default:
    $db_host = 'localhost';
    $db_name = 'u485378726_db_eNnZ22Hz';    // Ganti sesuai database Hostinger jika tidak pakai db.production.php
    $db_user = 'u485378726_usr_eNnZ22Hz';          // Ganti sesuai user database Hostinger
    $db_pass = 'd=1>O59|N';              // Password database
}

try {
    $pdo = new PDO("mysql:host={$db_host};dbname={$db_name};charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Koneksi database gagal. Silakan periksa konfigurasi database Anda.");
}

// CSRF Protection Helpers
function generateCsrfToken()
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token)
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Helper untuk mengambil semua site_settings dalam bentuk associative array
function getSiteSettings($pdo)
{
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

// Helper auto-create table fundraising_pamphlets jika belum ada
function ensureFundraisingTable($pdo)
{
    static $checked = false;
    if ($checked)
        return;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `fundraising_pamphlets` (
            `id` int NOT NULL AUTO_INCREMENT,
            `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
            `pamphlet_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
            `description` text COLLATE utf8mb4_unicode_ci NULL,
            `target_amount` varchar(100) COLLATE utf8mb4_unicode_ci NULL,
            `is_active` tinyint(1) DEFAULT '1',
            `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        $checked = true;
    } catch (Exception $e) {
        error_log("ensureFundraisingTable error: " . $e->getMessage());
    }
}
