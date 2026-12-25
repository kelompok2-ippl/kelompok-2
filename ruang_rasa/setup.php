<?php
/**
 * Ruang Rasa - 1-Click Database Setup & Migrator
 * Memudahkan pengujian dan presentasi tugas di XAMPP
 */

// Ambil konfigurasi host/database dari config.php (mendukung XAMPP lokal maupun InfinityFree)
$cfg_raw = @file_get_contents(__DIR__ . '/config.php') ?: '';
$extractCfg = function ($var, $default) use ($cfg_raw) {
    return preg_match('/\$' . preg_quote($var, '/') . '\s*=\s*[\'"]([^\'"]*)[\'"]\s*;/', $cfg_raw, $m) ? $m[1] : $default;
};
$host   = $extractCfg('db_host', 'localhost');
$user   = $extractCfg('db_user', 'root');
$pass   = $extractCfg('db_pass', '');
$dbname = $extractCfg('db_name', 'ruang_rasa_pos');

$status = '';
$error = '';
$tables_created = [];

if (isset($_POST['install']) || isset($_GET['auto'])) {
    try {
        $isLocal = in_array(strtolower($host), ['localhost', '127.0.0.1'], true);
        if ($isLocal) {
            // 1. Hubungkan ke MySQL server (lokal XAMPP: buat DB otomatis jika belum ada)
            $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $pdo->exec("USE `$dbname`;");
        } else {
            // Hosting seperti InfinityFree sudah membuatkan database terlebih dahulu
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        }

        // 3. Baca file SQL
        $sql_file = __DIR__ . '/ruang_rasa_pos.sql';
        if (!file_exists($sql_file)) {
            throw new Exception("File ruang_rasa_pos.sql tidak ditemukan di folder proyek!");
        }

        $sql_content = file_get_contents($sql_file);
        if (!$isLocal) {
            $sql_content = preg_replace('/^\s*(CREATE DATABASE|USE)\b[^;]*;\s*/mi', '', $sql_content);
        }
        
        // Eksekusi skrip SQL
        $pdo->exec($sql_content);

        // Ambil daftar tabel yang berhasil terpasang
        $stmt = $pdo->query("SHOW TABLES");
        $tables_created = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $status = 'success';
    } catch (Exception $e) {
        $status = 'error';
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup Database Ruang Rasa (XAMPP)</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-stone-950 text-stone-200 min-h-screen flex items-center justify-center p-4">

  <div class="max-w-xl w-full bg-stone-900 border border-stone-800 rounded-3xl p-6 sm:p-8 shadow-2xl">
    
    <!-- Header -->
    <div class="text-center mb-6">
      <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#E1B358] to-[#F5D68E] text-stone-950 flex items-center justify-center text-3xl mx-auto mb-3 shadow-lg font-black">
        ☕
      </div>
      <h1 class="text-2xl font-black text-white">Ruang Rasa POS</h1>
      <p class="text-xs text-[#E1B358] font-bold mt-0.5">Setup Database MySQL (XAMPP)</p>
      <p class="text-xs text-stone-400 mt-1">Sesuai Dokumen SKPL / DPPL Mata Kuliah IPPL</p>
    </div>

    <!-- State Result -->
    <?php if ($status === 'success'): ?>
      <div class="bg-emerald-950/60 border border-emerald-500/40 rounded-2xl p-4 mb-6">
        <div class="flex items-center gap-3 mb-2">
          <span class="w-8 h-8 rounded-full bg-emerald-500 text-stone-950 flex items-center justify-center text-base font-black">✓</span>
          <div>
            <h3 class="text-sm font-extrabold text-white">Database Berhasil Terpasang!</h3>
            <p class="text-[11px] text-emerald-400">Database <code class="bg-stone-900 px-1.5 py-0.5 rounded font-bold text-white"><?= htmlspecialchars($dbname) ?></code> aktif dengan <?= count($tables_created) ?> tabel.</p>
          </div>
        </div>
        
        <div class="mt-3 pt-3 border-t border-emerald-900/60 flex flex-wrap gap-1.5 text-[10px] font-mono text-stone-300">
          <?php foreach ($tables_created as $tbl): ?>
            <span class="bg-stone-900/80 px-2 py-0.5 rounded border border-stone-700">✓ <?= htmlspecialchars($tbl) ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Action Links -->
      <div class="space-y-2.5">
        <a href="index.php" class="w-full bg-[#E1B358] hover:bg-[#c89333] text-stone-950 font-extrabold py-3 rounded-xl text-xs flex items-center justify-center gap-2 shadow-lg transition">
          <span>📱 Buka Aplikasi Pelanggan (index.php)</span>
        </a>
        <a href="admin.php" class="w-full bg-[#6FE6B7] hover:bg-emerald-400 text-stone-950 font-extrabold py-3 rounded-xl text-xs flex items-center justify-center gap-2 shadow-lg transition">
          <span>🖥️ Buka Portal Kasir & Admin (admin.php)</span>
        </a>
        <a href="http://localhost/phpmyadmin/index.php?route=/database/structure&db=ruang_rasa_pos" target="_blank" class="w-full bg-stone-800 hover:bg-stone-700 text-stone-300 font-bold py-2.5 rounded-xl text-xs flex items-center justify-center gap-2 border border-stone-700 transition">
          <span>🗄️ Buka phpMyAdmin</span>
        </a>
      </div>

    <?php elseif ($status === 'error'): ?>
      <div class="bg-red-950/60 border border-red-500/40 rounded-2xl p-4 mb-6">
        <h3 class="text-sm font-extrabold text-red-300 mb-1">Gagal Menghubungkan ke MySQL</h3>
        <p class="text-xs text-stone-300 leading-relaxed"><?= htmlspecialchars($error) ?></p>
        <div class="mt-3 pt-3 border-t border-red-900/60 text-[11px] text-stone-400 space-y-1">
          <p class="font-bold text-amber-300">💡 Cara Mengatasinya:</p>
          <p>1. Buka aplikasi <strong>XAMPP Control Panel</strong>.</p>
          <p>2. Pastikan modul <strong>Apache</strong> dan <strong>MySQL</strong> sudah berstatus hijau (klik tombol <strong>Start</strong>).</p>
          <p>3. Setelah itu, klik tombol coba lagi di bawah.</p>
        </div>
      </div>

      <form method="POST">
        <button type="submit" name="install" class="w-full bg-[#E1B358] hover:bg-[#c89333] text-stone-950 font-extrabold py-3 rounded-xl text-xs shadow-lg transition">
          🔄 Coba Pasang Ulang
        </button>
      </form>

    <?php else: ?>
      <div class="bg-stone-950/70 border border-stone-800 rounded-2xl p-4 mb-6 text-xs text-stone-300 space-y-2">
        <p>Halaman ini akan mengonfigurasi dan mengimpor skema basis data <strong><?= htmlspecialchars($dbname) ?></strong> ke MySQL Anda secara otomatis.</p>
        <div class="bg-stone-900 p-2.5 rounded-xl border border-stone-800 text-[11px] font-mono text-stone-400 space-y-1">
          <div>• Host: <strong><?= htmlspecialchars($host) ?></strong></div>
          <div>• User: <strong><?= htmlspecialchars($user) ?></strong></div>
          <div>• Database Target: <strong><?= htmlspecialchars($dbname) ?></strong></div>
          <div>• Sumber SQL: <strong>ruang_rasa_pos.sql</strong></div>
        </div>
      </div>

      <form method="POST">
        <button type="submit" name="install" class="w-full bg-gradient-to-r from-[#E1B358] to-[#F5D68E] hover:from-[#c89333] hover:to-[#E1B358] text-stone-950 font-black py-3.5 rounded-xl text-xs shadow-xl transition flex items-center justify-center gap-2">
          <span>🚀 Pasang Database ruang_rasa_pos Sekarang</span>
        </button>
      </form>
    <?php endif; ?>

  </div>

</body>
</html>
