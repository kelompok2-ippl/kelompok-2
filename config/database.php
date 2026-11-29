<?php
declare(strict_types=1);

/**
 * Konfigurasi koneksi database (MySQL dengan fallback otomatis ke SQLite).
 *
 * Ubah DB_MODE menjadi 'mysql' jika ingin mewajibkan koneksi MySQL saja,
 * atau biarkan 'auto' agar otomatis memakai MySQL saat aktif dan SQLite saat offline.
 */

const DB_MODE = 'auto'; // 'auto' | 'mysql' | 'sqlite'
const MYSQL_HOST = '127.0.0.1';
const MYSQL_PORT = '3306';
const MYSQL_DB   = 'chatbot_rasa';
const MYSQL_USER = 'root';
const MYSQL_PASS = '';
const SQLITE_PATH = __DIR__ . '/../database/chatbot.sqlite';

/**
 * Mengembalikan koneksi PDO beserta nama driver aktif ('mysql' atau 'sqlite').
 *
 * @return array{pdo: PDO, driver: string}
 */
function getDatabaseConnection(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    if (DB_MODE === 'mysql' || DB_MODE === 'auto') {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                MYSQL_HOST,
                MYSQL_PORT,
                MYSQL_DB
            );
            $pdo = new PDO($dsn, MYSQL_USER, MYSQL_PASS, $options);
            $cached = ['pdo' => $pdo, 'driver' => 'mysql'];
            return $cached;
        } catch (PDOException $e) {
            if (DB_MODE === 'mysql') {
                throw new RuntimeException('Gagal terhubung ke MySQL: ' . $e->getMessage(), 0, $e);
            }
        }
    }

    if (!extension_loaded('pdo_sqlite')) {
        throw new RuntimeException('Ekstensi pdo_sqlite tidak aktif dan MySQL tidak tersedia.');
    }

    $isNewSqlite = !file_exists(SQLITE_PATH);
    $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $options);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    if ($isNewSqlite || !sqliteTablesExist($pdo)) {
        $schemaSql = file_get_contents(__DIR__ . '/../database/schema_sqlite.sql');
        if ($schemaSql === false) {
            throw new RuntimeException('File schema_sqlite.sql tidak ditemukan.');
        }
        $pdo->exec($schemaSql);
    }

    $cached = ['pdo' => $pdo, 'driver' => 'sqlite'];
    return $cached;
}

function sqliteTablesExist(PDO $pdo): bool
{
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name IN ('intents', 'messages')");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return count($tables) === 2;
}
