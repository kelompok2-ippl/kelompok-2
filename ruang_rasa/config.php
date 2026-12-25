<?php
/**
 * Ruang Rasa - Database & App Configuration
 * Sesuai Dokumen SKPL / DPPL
 */

// Mode API: tahan HTML warning PHP agar response JSON selalu valid
if (defined('RUANG_RASA_API_MODE')) {
    @error_reporting(0);
    @ini_set('display_errors', '0');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
date_default_timezone_set('Asia/Jakarta');

// Konfigurasi Database (XAMPP Lokal Default — untuk InfinityFree/Hosting ubah 4 baris ini)
$db_host = 'localhost';        // InfinityFree contoh: 'sqlXXX.infinityfree.com'
$db_name = 'ruang_rasa_pos';   // InfinityFree contoh: 'if0_XXXXXXXX_ruangrasa'
$db_user = 'root';             // InfinityFree contoh: 'if0_XXXXXXXX'
$db_pass = '';                 // InfinityFree: isi password akun / vPanel MySQL
$db_charset = 'utf8mb4';

$pdo = null;
$db_connected = false;
$db_error = '';

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
        $options[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = true;
    }
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    try { $pdo->exec("SET time_zone = '+07:00'"); } catch (Throwable $e) {}
    
    // Cek apakah tabel utama sudah ada
    $check_table = $pdo->query("SHOW TABLES LIKE 'produk'")->rowCount();
    if ($check_table === 0) {
        $sql_file = __DIR__ . '/ruang_rasa_pos.sql';
        if (file_exists($sql_file)) {
            // Hapus CREATE DATABASE / USE agar aman dijalankan di shared hosting seperti InfinityFree
            $sql_raw = file_get_contents($sql_file);
            $sql_clean = preg_replace('/^\s*(CREATE DATABASE|USE)\b[^;]*;\s*/mi', '', $sql_raw);
            $pdo->exec($sql_clean);
        }
    }
    $db_connected = true;
} catch (Throwable $e) {
    // Jika database belum ada di MySQL (Error 1049 Unknown Database), buat dan impor otomatis!
    if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
        try {
            $init_options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ];
            if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
                $init_options[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = true;
            }
            $init_pdo = new PDO("mysql:host=$db_host;charset=$db_charset", $db_user, $db_pass, $init_options);
            $init_pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $init_pdo->exec("USE `$db_name`;");
            
            $sql_file = __DIR__ . '/ruang_rasa_pos.sql';
            if (file_exists($sql_file)) {
                $init_pdo->exec(file_get_contents($sql_file));
            }
            
            // Hubungkan kembali setelah database dan tabel berhasil dibuat
            $pdo = new PDO($dsn, $db_user, $db_pass, $options);
            try { $pdo->exec("SET time_zone = '+07:00'"); } catch (Throwable $e2) {}
            $db_connected = true;
            $db_error = '';
        } catch (Throwable $ex) {
            $db_error = $ex->getMessage();
            $db_connected = false;
        }
    } else {
        $db_error = $e->getMessage();
        $db_connected = false;
    }
}

// Helper: Format Rupiah
function formatRp($num) {
    return 'Rp ' . number_format($num, 0, ',', '.');
}

// Helper: Output JSON
function send_json($data, $status_code = 200) {
    if (ob_get_level() > 0) {
        @ob_clean();
    }
    http_response_code($status_code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
?>
