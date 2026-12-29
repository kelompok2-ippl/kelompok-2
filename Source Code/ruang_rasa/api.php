<?php
/**
 * Ruang Rasa - Backend API Controller (XAMPP / PHP)
 * Sesuai Controller SKPL / DPPL:
 * - MenuController
 * - KasirOrderController
 * - KasirTransaksiController
 * - AdminDashboardController
 * - AdminMenuController
 * - AdminLaporanController
 */

if (!defined('RUANG_RASA_API_MODE')) {
    define('RUANG_RASA_API_MODE', true);
}
@ob_start();
@error_reporting(0);
@ini_set('display_errors', '0');

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

// --- FALLBACK DUMMY DATA JIKA DATABASE BELUM DIMULAI ---
$FALLBACK_MENU = [
    'Combo Hemat' => [
        ['id' => 'cb1', 'KodeProduk' => 'PR002', 'nama' => 'Combo 1', 'harga' => 40000, 'gambar' => 'https://images.unsplash.com/photo-1584776296944-ab6fb57b0bdd?auto=format&fit=crop&w=400&q=80', 'status' => 'TERSEDIA', 'isCombo' => true],
        ['id' => 'cb2', 'KodeProduk' => 'PR002', 'nama' => 'Combo 2', 'harga' => 60000, 'gambar' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=400&q=80', 'status' => 'TERSEDIA', 'isCombo' => true]
    ],
    'Teman Rasa' => [
        ['id' => 'tr1', 'KodeProduk' => 'PR001', 'nama' => 'Vanilla Latte', 'harga' => 23000, 'gambar' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=400&q=80', 'status' => 'TERSEDIA'],
        ['id' => 'tr2', 'KodeProduk' => 'PR004', 'nama' => 'Caramel Latte', 'harga' => 20000, 'gambar' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=400&q=80', 'status' => 'TERSEDIA'],
        ['id' => 'tr3', 'KodeProduk' => 'PR003', 'nama' => 'Americano', 'harga' => 18000, 'gambar' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80', 'status' => 'TERSEDIA']
    ],
    'Ruang Gigit' => [
        ['id' => 'rg1', 'KodeProduk' => 'PR005', 'nama' => 'Toast Klasik (Choco)', 'harga' => 14000, 'gambar' => 'https://images.unsplash.com/photo-1584776296944-ab6fb57b0bdd?auto=format&fit=crop&w=400&q=80', 'status' => 'TERSEDIA']
    ]
];

// 1. GET MENU KATALOG
if ($action === 'get_menu') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'source' => 'fallback', 'data' => $FALLBACK_MENU]);
    }

    try {
        // Ambil kategori
        $kat_stmt = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY id_kategori ASC");
        $kategoris = $kat_stmt->fetchAll();

        $result = [];
        foreach ($kategoris as $k) {
            $kat_id = $k['id_kategori'];
            $kat_nama = $k['nama_kategori'];

            $prod_stmt = $pdo->prepare("SELECT KodeProduk, NamaProduk, HargaSatuan, status_produk FROM produk WHERE id_kategori = ?");
            $prod_stmt->execute([$kat_id]);
            $prods = $prod_stmt->fetchAll();

            $items = [];
            foreach ($prods as $p) {
                $items[] = [
                    'id' => $p['KodeProduk'],
                    'KodeProduk' => $p['KodeProduk'],
                    'nama' => $p['NamaProduk'],
                    'harga' => (int)$p['HargaSatuan'],
                    'status' => $p['status_produk'],
                    'gambar' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=400&q=80',
                    'isCombo' => ($kat_nama === 'Combo Hemat')
                ];
            }
            $result[$kat_nama] = $items;
        }

        send_json(['status' => 'success', 'source' => 'mysql', 'data' => $result]);
    } catch (Exception $e) {
        send_json(['status' => 'success', 'source' => 'fallback', 'data' => $FALLBACK_MENU, 'error' => $e->getMessage()]);
    }
}

function normalize_phone_rr($phone) {
    $clean = preg_replace('/[\s\-]/', '', trim((string)$phone));
    if (strpos($clean, '+62') === 0) {
        $clean = '0' . substr($clean, 3);
    } elseif (strpos($clean, '62') === 0) {
        $clean = '0' . substr($clean, 2);
    }
    return $clean;
}

function ensure_point_history_table($pdo) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS point_history (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            id_pelanggan INT UNSIGNED DEFAULT NULL,
            no_telpon VARCHAR(25) DEFAULT NULL,
            tipe ENUM('EARN','REDEEM') NOT NULL DEFAULT 'EARN',
            poin INT NOT NULL DEFAULT 0,
            keterangan VARCHAR(255) NOT NULL,
            kode_voucher VARCHAR(40) DEFAULT NULL,
            dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Exception $e) {}
}

function ensure_pembayaran_kode_column($pdo) {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM pembayaran")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('kode_bayar', $cols)) {
            $pdo->exec("ALTER TABLE pembayaran ADD COLUMN kode_bayar VARCHAR(30) DEFAULT NULL");
        }
    } catch (Exception $e) {}
}

function ensure_penjualan_customer_hidden_column($pdo) {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM penjualan")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('customer_hidden', $cols)) {
            $pdo->exec("ALTER TABLE penjualan ADD COLUMN customer_hidden TINYINT(1) NOT NULL DEFAULT 0");
        }
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// 2. CREATE ORDER (SIMPAN KE PENJUALAN, PEMBAYARAN, & DETAIL)
if ($action === 'create_order') {
    $pelanggan = $input['pelanggan'] ?? 'Pelanggan Walk-In';
    $items = $input['items'] ?? [];
    $total = (float)($input['total'] ?? 0);
    $moda = $input['moda'] ?? 'Take Away';
    $tujuan = $input['tujuan'] ?? 'Kasir';
    $metodeBayar = $input['metodeBayar'] ?? 'QRIS';
    $isCash = (stripos($metodeBayar, 'Tunai') !== false || stripos($metodeBayar, 'CASH') !== false);
    $statusBayar = $isCash ? 'MENUNGGU' : 'TERVERIFIKASI';
    $kodeBayar = $isCash ? strtoupper(trim($input['kodeBayar'] ?? ('RR-CASH-' . rand(100, 999)))) : null;

    // Gunakan ID dari client (e.g. ORD-68933) agar sinkron dengan HP pelanggan
    $kodeJual = !empty($input['id']) ? substr(trim($input['id']), 0, 20) : ('ORD-' . rand(10000, 99999));

    $earned_pts = isset($input['points_earned']) ? max(0, (int)$input['points_earned']) : ($total > 0 ? max(5, (int)round($total / 1000)) : 0);
    $earned_xp = isset($input['xp_earned']) ? max(0, (int)$input['xp_earned']) : ($total > 0 ? max(5, (int)round($total / 1500)) : 0);
    $customer_points = null;

    if ($db_connected) {
        ensure_point_history_table($pdo);
        ensure_pembayaran_kode_column($pdo);
        try {
            $pdo->beginTransaction();

            // Hubungkan dengan id_pelanggan berdasarkan nomor telepon akun yang aktif
            $id_pelanggan = null;
            $order_phone = normalize_phone_rr($input['phone'] ?? '');
            if (!preg_match('/^(08)[0-9]{7,12}$/', $order_phone) && preg_match('/((\+?62|0)8[0-9]{7,12})/', $pelanggan, $pm)) {
                $order_phone = normalize_phone_rr($pm[1]);
            }
            if (preg_match('/^(08)[0-9]{7,12}$/', $order_phone)) {
                $p_stmt = $pdo->prepare("SELECT id_pelanggan FROM pelanggan WHERE no_telpon = ?");
                $p_stmt->execute([$order_phone]);
                $c_row = $p_stmt->fetch();
                if ($c_row) {
                    $id_pelanggan = $c_row['id_pelanggan'];
                } else {
                    $nama_clean = trim(preg_replace('/\(.*?\)/', '', $pelanggan));
                    $ins_p = $pdo->prepare("INSERT INTO pelanggan (no_telpon, nama, dibuat_pada) VALUES (?, ?, NOW())");
                    $ins_p->execute([$order_phone, $nama_clean]);
                    $id_pelanggan = $pdo->lastInsertId();
                }
            } else {
                $order_phone = '';
            }

            // Validasi Meja untuk Dine In (Otomatis Cek & Tandai Meja Terisi)
            $id_meja = null;
            if ($moda === 'Dine In') {
                $t_num = 1;
                if (preg_match('/(\d+)/', $tujuan, $tm)) {
                    $t_num = (int)$tm[1];
                }
                $target_no_meja = 'M' . sprintf('%02d', $t_num);
                $m_stmt = $pdo->prepare("SELECT id_meja, status_meja FROM meja WHERE id_toko = 1 AND no_meja IN (?, ?, ?, ?, ?) LIMIT 1");
                $m_stmt->execute([
                    $target_no_meja,
                    'M' . $t_num,
                    'Meja ' . sprintf('%02d', $t_num),
                    'Meja ' . $t_num,
                    trim($tujuan)
                ]);
                $m_row = $m_stmt->fetch();
                if ($m_row) {
                    $id_meja = $m_row['id_meja'];
                    // Cek status meja langsung dari tabel meja (tetap terisi sampai Admin mengaktifkan lagi)
                    if (strtoupper($m_row['status_meja'] ?? '') === 'DIGUNAKAN') {
                        $occ_stmt = $pdo->prepare("SELECT p.KodeJual FROM penjualan p WHERE p.id_meja = ? ORDER BY p.TglJual DESC LIMIT 1");
                        $occ_stmt->execute([$id_meja]);
                        $occ_row = $occ_stmt->fetch();
                        $ordHint = $occ_row ? " (Pesanan #{$occ_row['KodeJual']})" : "";
                        $pdo->rollBack();
                        send_json([
                            'status' => 'error',
                            'message' => "Maaf, Meja " . sprintf('%02d', $t_num) . " saat ini sedang digunakan tamu{$ordHint}. Silakan pilih meja hijau yang tersedia!"
                        ]);
                        return;
                    }
                }
            }

            // Simpan Penjualan
            $dbModa = ($moda === 'Dine In' ? 'DINE_IN' : ($moda === 'Delivery' ? 'DELIVERY' : 'TAKE_AWAY'));
            $subtotal = (float)($input['subtotal'] ?? $total);
            $diskon = (float)($input['diskon'] ?? 0);
            $voucherCode = $input['voucher'] ?? null;
            $id_voucher = null;
            if ($voucherCode) {
                $v_stmt = $pdo->prepare("SELECT id_voucher FROM voucher WHERE kode = ? OR ? LIKE CONCAT('%', kode, '%') LIMIT 1");
                $v_stmt->execute([$voucherCode, $voucherCode]);
                $v_row = $v_stmt->fetch();
                if ($v_row) $id_voucher = $v_row['id_voucher'];
            }

            $stmt = $pdo->prepare("INSERT INTO penjualan (KodeJual, id_toko, id_pelanggan, id_voucher, id_meja, TglJual, moda, Status, Subtotal, Diskon, Total) VALUES (?, 1, ?, ?, ?, NOW(), ?, 'ONGOING', ?, ?, ?) ON DUPLICATE KEY UPDATE Total = VALUES(Total), id_pelanggan = VALUES(id_pelanggan), id_meja = VALUES(id_meja), Diskon = VALUES(Diskon), Subtotal = VALUES(Subtotal), id_voucher = VALUES(id_voucher)");
            $stmt->execute([$kodeJual, $id_pelanggan, $id_voucher, $id_meja, $dbModa, $subtotal, $diskon, $total]);

            // Tandai Meja Menjadi DIGUNAKAN
            if ($id_meja) {
                $pdo->prepare("UPDATE meja SET status_meja = 'DIGUNAKAN' WHERE id_meja = ?")->execute([$id_meja]);
            }

            // Simpan Pembayaran (simpan kode_bayar untuk Tunai / Cash agar wajib diverifikasi Kasir)
            $p_stmt = $pdo->prepare("INSERT INTO pembayaran (KodeJual, metode, jumlah_bayar, status_bayar, kode_bayar, waktu_bayar) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE status_bayar = VALUES(status_bayar), kode_bayar = VALUES(kode_bayar)");
            $p_stmt->execute([
                $kodeJual,
                ($isCash ? 'CASH' : 'QRIS'),
                $total,
                $statusBayar,
                $kodeBayar,
                ($statusBayar === 'TERVERIFIKASI' ? date('Y-m-d H:i:s') : null)
            ]);

            // Simpan Detail Menu yang Dipesan
            $d_stmt = $pdo->prepare("INSERT INTO penjualan_detail (KodeJual, KodeProduk, Quantity, HargaSatuanSaatJual) VALUES (?, ?, ?, ?)");
            foreach ($items as $it) {
                $namaProduk = trim($it['nama'] ?? 'Menu Kopi');
                $kp = $it['KodeProduk'] ?? $it['productId'] ?? null;
                
                // Cari atau daftarkan produk di tabel produk
                $p_found = false;
                if ($kp) {
                    $chk = $pdo->prepare("SELECT KodeProduk FROM produk WHERE KodeProduk = ?");
                    $chk->execute([$kp]);
                    if ($chk->fetch()) $p_found = true;
                }
                if (!$p_found) {
                    $chkN = $pdo->prepare("SELECT KodeProduk FROM produk WHERE LOWER(NamaProduk) = LOWER(?) LIMIT 1");
                    $chkN->execute([$namaProduk]);
                    $rowN = $chkN->fetch();
                    if ($rowN) {
                        $kp = $rowN['KodeProduk'];
                        $p_found = true;
                    }
                }
                if (!$p_found) {
                    // Daftarkan produk baru
                    $maxRow = $pdo->query("SELECT MAX(CAST(SUBSTRING(KodeProduk, 3) AS UNSIGNED)) as m FROM produk WHERE KodeProduk LIKE 'PR%'")->fetch();
                    $nextNum = ($maxRow && $maxRow['m']) ? ((int)$maxRow['m'] + 1) : 10;
                    $kp = 'PR' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
                    $insP = $pdo->prepare("INSERT INTO produk (KodeProduk, id_kategori, NamaProduk, Satuan, HargaSatuan, StockMin, Stock, status_produk) VALUES (?, 1, ?, 'Porsi', ?, 5, 50, 'TERSEDIA')");
                    $insP->execute([$kp, $namaProduk, (float)($it['hargaSatuan'] ?? 20000)]);
                }

                $qty = (int)($it['qty'] ?? 1);
                $hrg = (float)($it['hargaSatuan'] ?? 20000);
                $d_stmt->execute([$kodeJual, $kp, $qty, $hrg]);
            }

            // Tambahkan Rasa Point & XP langsung bila transaksi sudah lunas (untuk Cash diberikan setelah Kasir verifikasi kode)
            if ($statusBayar === 'TERVERIFIKASI' && $id_pelanggan && $earned_pts > 0) {
                $pdo->prepare("UPDATE pelanggan SET rasa_point = rasa_point + ?, total_xp = LEAST(100, total_xp + ?) WHERE id_pelanggan = ?")
                    ->execute([$earned_pts, $earned_xp, $id_pelanggan]);
                $ptRow = $pdo->prepare("SELECT no_telpon, rasa_point FROM pelanggan WHERE id_pelanggan = ?");
                $ptRow->execute([$id_pelanggan]);
                $ptData = $ptRow->fetch();
                $customer_points = $ptData ? (int)$ptData['rasa_point'] : null;
                $phPhone = $ptData ? $ptData['no_telpon'] : null;
                $pdo->prepare("INSERT INTO point_history (id_pelanggan, no_telpon, tipe, poin, keterangan, dibuat_pada) VALUES (?, ?, 'EARN', ?, ?, NOW())")
                    ->execute([$id_pelanggan, $phPhone, $earned_pts, "Belanja menu (#$kodeJual)"]);
            }

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
        }
    }

    send_json([
        'status' => 'success',
        'message' => $isCash ? 'Pesanan Tunai dibuat, tunggu kasir memasukkan kode!' : 'Pesanan berhasil disimpan di database!',
        'points_earned' => $earned_pts,
        'xp_earned' => $earned_xp,
        'customer_points' => $customer_points,
        'order' => [
            'id' => $kodeJual,
            'pelanggan' => $pelanggan,
            'phone' => normalize_phone_rr($input['phone'] ?? ''),
            'items' => $items,
            'total' => $total,
            'moda' => $moda,
            'tujuan' => $tujuan,
            'metodeBayar' => $metodeBayar,
            'kodeBayar' => $kodeBayar,
            'statusBayar' => ($statusBayar === 'TERVERIFIKASI' ? 'LUNAS (Terverifikasi)' : 'MENUNGGU VERIFIKASI (Tunai)'),
            'status' => 'Sedang Diracik',
            'tanggal' => date('H:i') . ' WIB',
            'tglIso' => date('Y-m-d'),
            'tglWaktu' => date('Y-m-d H:i:s')
        ]
    ]);
}

// 3. GET ORDERS QUEUE
if ($action === 'get_orders') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'source' => 'empty', 'orders' => []]);
    }

    try {
        ensure_pembayaran_kode_column($pdo);
        $hasHiddenCol = ensure_penjualan_customer_hidden_column($pdo);
        $filterPhone = normalize_phone_rr($_GET['phone'] ?? $input['phone'] ?? '');

        $baseSql = "SELECT p.KodeJual, p.TglJual, p.moda, p.Status, p.Subtotal, p.Diskon, p.Total, p.id_meja, p.id_pelanggan, m.no_meja, b.metode, b.status_bayar, b.kode_bayar, pel.nama as nama_pelanggan, pel.no_telpon FROM penjualan p LEFT JOIN pembayaran b ON p.KodeJual = b.KodeJual LEFT JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan LEFT JOIN meja m ON p.id_meja = m.id_meja";
        if ($filterPhone !== '') {
            $hiddenClause = $hasHiddenCol ? " AND COALESCE(p.customer_hidden, 0) = 0" : "";
            $stmt = $pdo->prepare($baseSql . " WHERE pel.no_telpon = ?" . $hiddenClause . " ORDER BY p.TglJual DESC LIMIT 1000");
            $stmt->execute([$filterPhone]);
        } else {
            $stmt = $pdo->query($baseSql . " ORDER BY p.TglJual DESC LIMIT 1000");
        }
        $rows = $stmt->fetchAll();

        $orders = [];
        foreach ($rows as $r) {
            $kj = $r['KodeJual'];
            // Ambil item
            $i_stmt = $pdo->prepare("SELECT d.KodeProduk, d.Quantity, d.HargaSatuanSaatJual, COALESCE(pr.NamaProduk, 'Menu Kopi') as NamaProduk FROM penjualan_detail d LEFT JOIN produk pr ON d.KodeProduk = pr.KodeProduk WHERE d.KodeJual = ?");
            $i_stmt->execute([$kj]);
            $item_rows = $i_stmt->fetchAll();

            $items = [];
            foreach ($item_rows as $it) {
                $items[] = [
                    'id' => $it['KodeProduk'],
                    'productId' => $it['KodeProduk'],
                    'nama' => $it['NamaProduk'],
                    'qty' => (int)$it['Quantity'],
                    'hargaSatuan' => (int)$it['HargaSatuanSaatJual']
                ];
            }

            // Cek apakah pesanan ini sudah pernah diberi rating
            $r_stmt = $pdo->prepare("SELECT skor_bintang FROM rating_review WHERE KodeJual = ? LIMIT 1");
            $r_stmt->execute([$kj]);
            $r_row = $r_stmt->fetch();
            $is_rated = !empty($r_row);
            $order_rating = $is_rated ? (int)$r_row['skor_bintang'] : null;

            $orderStatus = 'Sedang Diracik';
            if ($r['Status'] === 'SIAP_DIAMBIL') {
                $orderStatus = 'Siap Diambil';
            } elseif ($r['Status'] === 'SELESAI') {
                $orderStatus = 'Selesai';
            } elseif ($r['Status'] === 'DIBATALKAN') {
                $orderStatus = 'Dibatalkan';
            }

            $tujuan = 'Counter Kasir';
            if ($r['moda'] === 'DINE_IN') {
                if (!empty($r['no_meja'])) {
                    $num = (int)preg_replace('/\D/', '', $r['no_meja']);
                    $tujuan = 'Meja ' . sprintf('%02d', $num);
                } else {
                    $tujuan = 'Meja 01';
                }
            } elseif ($r['moda'] === 'DELIVERY') {
                $tujuan = 'Alamat Antar';
            }

            $orders[] = [
                'id' => $r['KodeJual'],
                'pelanggan' => ($r['nama_pelanggan'] ? $r['nama_pelanggan'] . ' (' . $r['no_telpon'] . ')' : 'Pelanggan'),
                'phone' => $r['no_telpon'] ?? '',
                'id_pelanggan' => $r['id_pelanggan'] ? (int)$r['id_pelanggan'] : null,
                'items' => $items,
                'subtotal' => (int)($r['Subtotal'] ?? $r['Total']),
                'diskon' => (int)($r['Diskon'] ?? 0),
                'total' => (int)$r['Total'],
                'moda' => ($r['moda'] === 'DINE_IN' ? 'Dine In' : ($r['moda'] === 'DELIVERY' ? 'Delivery' : 'Take Away')),
                'tujuan' => $tujuan,
                'metodeBayar' => $r['metode'] ?? 'QRIS',
                'kodeBayar' => $r['kode_bayar'] ?? null,
                'statusBayar' => ($r['status_bayar'] === 'TERVERIFIKASI' ? 'LUNAS (Terverifikasi)' : (($r['metode'] ?? '') === 'CASH' ? 'MENUNGGU VERIFIKASI (Tunai)' : 'MENUNGGU VERIFIKASI')),
                'status' => $orderStatus,
                'rated' => $is_rated,
                'rating' => $order_rating,
                'tanggal' => date('H:i', strtotime($r['TglJual'])) . ' WIB',
                'tglIso' => date('Y-m-d', strtotime($r['TglJual'])),
                'tglWaktu' => $r['TglJual']
            ];
        }

        send_json(['status' => 'success', 'orders' => $orders]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// 4. VERIFIKASI PEMBAYARAN (WAJIB COCOK KODE TUNAI UNTUK TRANSAKSI CASH)
if ($action === 'verify_payment') {
    $kodeJual = trim($input['id'] ?? $_GET['id'] ?? $_POST['id'] ?? '');
    $rawCode = strtoupper(trim($input['code'] ?? $_GET['code'] ?? $_POST['code'] ?? ''));

    if ($db_connected) {
        ensure_pembayaran_kode_column($pdo);
        ensure_point_history_table($pdo);

        $row = null;
        if ($rawCode !== '') {
            $altCode = (strpos($rawCode, 'RR-CASH-') === 0) ? $rawCode : ('RR-CASH-' . preg_replace('/^RR-CASH-/i', '', $rawCode));
            if ($kodeJual !== '') {
                $stmt = $pdo->prepare("SELECT b.KodeJual, b.kode_bayar, b.status_bayar, b.metode FROM pembayaran b WHERE b.KodeJual = ? LIMIT 1");
                $stmt->execute([$kodeJual]);
                $cand = $stmt->fetch();
                if (!$cand) {
                    send_json(['status' => 'error', 'message' => "Pesanan #$kodeJual tidak ditemukan!"], 404);
                }
                if ($cand['status_bayar'] === 'TERVERIFIKASI') {
                    send_json(['status' => 'error', 'message' => "Pesanan #$kodeJual sudah diverifikasi Lunas sebelumnya!"], 400);
                }
                $dbCode = strtoupper(trim($cand['kode_bayar'] ?? ''));
                if ($dbCode !== '' && $dbCode !== $rawCode && $dbCode !== $altCode) {
                    send_json(['status' => 'error', 'message' => "Kode pembayaran \"$rawCode\" salah! Minta kode yang tertera di HP pelanggan."], 400);
                }
                $row = $cand;
            } else {
                $stmt = $pdo->prepare("SELECT b.KodeJual, b.kode_bayar, b.status_bayar, b.metode FROM pembayaran b WHERE b.status_bayar != 'TERVERIFIKASI' AND (UPPER(b.kode_bayar) = ? OR UPPER(b.kode_bayar) = ?) ORDER BY b.id_pembayaran DESC LIMIT 1");
                $stmt->execute([$rawCode, $altCode]);
                $row = $stmt->fetch();
                if (!$row) {
                    send_json(['status' => 'error', 'message' => "Kode pembayaran tunai \"$rawCode\" tidak ditemukan atau sudah lunas!"], 400);
                }
            }
        } elseif ($kodeJual !== '') {
            $stmt = $pdo->prepare("SELECT b.KodeJual, b.kode_bayar, b.status_bayar, b.metode FROM pembayaran b WHERE b.KodeJual = ? LIMIT 1");
            $stmt->execute([$kodeJual]);
            $row = $stmt->fetch();
            if ($row && !empty($row['kode_bayar'])) {
                send_json(['status' => 'error', 'message' => 'Pembayaran Tunai wajib memasukkan kode RR-CASH dari pelanggan!'], 400);
            }
        } else {
            send_json(['status' => 'error', 'message' => 'Masukkan kode pembayaran tunai dari pelanggan!'], 400);
        }

        if ($row) {
            $targetOrderId = $row['KodeJual'];
            $pdo->prepare("UPDATE pembayaran SET status_bayar = 'TERVERIFIKASI', waktu_bayar = NOW() WHERE KodeJual = ?")->execute([$targetOrderId]);

            // Berikan Rasa Point & XP setelah Kasir berhasil verifikasi kode tunai
            $customer_points = null;
            try {
                $sStmt = $pdo->prepare("SELECT Total, id_pelanggan FROM penjualan WHERE KodeJual = ? LIMIT 1");
                $sStmt->execute([$targetOrderId]);
                $sale = $sStmt->fetch();
                if ($sale && $sale['id_pelanggan']) {
                    $chkPt = $pdo->prepare("SELECT COUNT(*) FROM point_history WHERE keterangan = ?");
                    $chkPt->execute(["Belanja menu (#$targetOrderId)"]);
                    if ((int)$chkPt->fetchColumn() === 0 && (float)$sale['Total'] > 0) {
                        $pts = max(5, (int)round((float)$sale['Total'] / 1000));
                        $xp = max(5, (int)round((float)$sale['Total'] / 1500));
                        $pdo->prepare("UPDATE pelanggan SET rasa_point = rasa_point + ?, total_xp = LEAST(100, total_xp + ?) WHERE id_pelanggan = ?")
                            ->execute([$pts, $xp, $sale['id_pelanggan']]);
                        $ptRow = $pdo->prepare("SELECT no_telpon, rasa_point FROM pelanggan WHERE id_pelanggan = ?");
                        $ptRow->execute([$sale['id_pelanggan']]);
                        $ptData = $ptRow->fetch();
                        $customer_points = $ptData ? (int)$ptData['rasa_point'] : null;
                        $pdo->prepare("INSERT INTO point_history (id_pelanggan, no_telpon, tipe, poin, keterangan, dibuat_pada) VALUES (?, ?, 'EARN', ?, ?, NOW())")
                            ->execute([$sale['id_pelanggan'], ($ptData['no_telpon'] ?? null), $pts, "Belanja menu (#$targetOrderId)"]);
                    }
                }
            } catch (Exception $e) {}

            send_json([
                'status' => 'success',
                'order_id' => $targetOrderId,
                'kode_bayar' => $row['kode_bayar'] ?: $rawCode,
                'customer_points' => $customer_points,
                'message' => "Transaksi #$targetOrderId (" . ($row['kode_bayar'] ?: $rawCode) . ") BERHASIL & Lunas!"
            ]);
        }
    }
    send_json(['status' => 'success', 'order_id' => $kodeJual, 'message' => "Pembayaran $kodeJual berhasil diverifikasi!"]);
}

// 5. UPDATE STATUS PESANAN (ONGOING, SIAP_DIAMBIL, SELESAI, DIBATALKAN)
if ($action === 'update_order_status') {
    $kodeJual = $input['id'] ?? $_GET['id'] ?? $_POST['id'] ?? '';
    $status = $input['status'] ?? $_GET['status'] ?? $_POST['status'] ?? 'ONGOING';
    if ($db_connected && $kodeJual) {
        $dbStatus = 'ONGOING';
        if ($status === 'Siap Diambil' || $status === 'SIAP_DIAMBIL') {
            $dbStatus = 'SIAP_DIAMBIL';
        } elseif ($status === 'Selesai' || $status === 'SELESAI') {
            $dbStatus = 'SELESAI';
        } elseif ($status === 'Dibatalkan' || $status === 'DIBATALKAN') {
            $dbStatus = 'DIBATALKAN';
        }
        $stmt = $pdo->prepare("UPDATE penjualan SET Status = ? WHERE KodeJual = ?");
        $stmt->execute([$dbStatus, $kodeJual]);

        // Jika pesanan DIBATALKAN, bebaskan meja kembali.
        // Bila SELESAI (makanan sudah diantar), meja tetap DIGUNAKAN sampai tamu selesai makan & Admin mengaktifkan lagi nomor mejanya.
        if ($dbStatus === 'DIBATALKAN') {
            $tbl_check = $pdo->prepare("SELECT id_meja FROM penjualan WHERE KodeJual = ?");
            $tbl_check->execute([$kodeJual]);
            $t_res = $tbl_check->fetch();
            if ($t_res && $t_res['id_meja']) {
                $pdo->prepare("UPDATE meja SET status_meja = 'TERSEDIA' WHERE id_meja = ?")->execute([$t_res['id_meja']]);
            }
        }
    }
    send_json(['status' => 'success', 'message' => "Status $kodeJual berhasil diperbarui ke $status!"]);
}

// 5b. DELETE ORDER (HAPUS RIWAYAT PESANAN PER PELANGGAN TANPA MENGHAPUS OMZET ADMIN)
if ($action === 'delete_order') {
    $kodeJual = trim($input['id'] ?? $_GET['id'] ?? $_POST['id'] ?? '');
    $phone = normalize_phone_rr($input['phone'] ?? $_GET['phone'] ?? $_POST['phone'] ?? '');
    if ($db_connected && $kodeJual) {
        try {
            if ($phone !== '' && ensure_penjualan_customer_hidden_column($pdo)) {
                $pdo->prepare("UPDATE penjualan p INNER JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan SET p.customer_hidden = 1 WHERE p.KodeJual = ? AND pel.no_telpon = ?")->execute([$kodeJual, $phone]);
            } elseif ($phone === '') {
                $pdo->prepare("DELETE FROM pembayaran WHERE KodeJual = ?")->execute([$kodeJual]);
                $pdo->prepare("DELETE FROM penjualan_detail WHERE KodeJual = ?")->execute([$kodeJual]);
                $pdo->prepare("DELETE FROM penjualan WHERE KodeJual = ?")->execute([$kodeJual]);
            }
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => "Pesanan $kodeJual berhasil dihapus!"]);
}

// 5c. CLEAR ALL COMPLETED HISTORY (KHUSUS AKUN PELANGGAN YANG BERSANGKUTAN)
if ($action === 'clear_history') {
    $phone = normalize_phone_rr($input['phone'] ?? $_GET['phone'] ?? $_POST['phone'] ?? '');
    if ($db_connected && $phone !== '') {
        try {
            if (ensure_penjualan_customer_hidden_column($pdo)) {
                $pdo->prepare("UPDATE penjualan p INNER JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan SET p.customer_hidden = 1 WHERE p.Status = 'SELESAI' AND pel.no_telpon = ?")->execute([$phone]);
            }
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => "Semua riwayat pesanan selesai berhasil dibersihkan!"]);
}

// 5d. GET CUSTOMERS (DAFTAR PELANGGAN TERDAFTAR UNTUK ADMIN)
if ($action === 'get_customers') {
    $customers = [];
    if ($db_connected) {
        try {
            $stmt = $pdo->query("SELECT id_pelanggan, nama, no_telpon, rasa_point, total_xp, DATE_FORMAT(dibuat_pada, '%d %b %Y %H:%i') as tgl_daftar FROM pelanggan ORDER BY id_pelanggan DESC");
            $customers = $stmt->fetchAll();
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'customers' => $customers]);
}

// 5e. RESET ALL DEMO DATA (KOSONGKAN TOTAL DARI AWAL)
if ($action === 'reset_all') {
    if ($db_connected) {
        try {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            $pdo->exec('TRUNCATE TABLE penjualan_detail_kustomisasi');
            $pdo->exec('TRUNCATE TABLE penjualan_detail');
            $pdo->exec('TRUNCATE TABLE pembayaran');
            $pdo->exec('TRUNCATE TABLE keranjang_kustomisasi');
            $pdo->exec('TRUNCATE TABLE keranjang_detail');
            $pdo->exec('TRUNCATE TABLE rating_review');
            $pdo->exec('TRUNCATE TABLE penjualan');
            $pdo->exec('TRUNCATE TABLE pelanggan');
            $pdo->exec("UPDATE meja SET status_meja = 'TERSEDIA'");
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        } catch (Exception $e) {}
    }
    @unlink(__DIR__ . '/ratings_data.json');
    send_json(['status' => 'success', 'message' => 'Seluruh data transaksi, pelanggan, ulasan dan antrean berhasil dikosongkan total!']);
}

// 5f. SUBMIT RATING & ULASAN PELANGGAN
if ($action === 'submit_rating') {
    $kodeJual = $input['orderId'] ?? $input['id'] ?? '';
    $stars = (int)($input['rating'] ?? 5);
    $customerName = trim($input['nama'] ?? 'Pelanggan');
    $customerPhone = trim($input['phone'] ?? '081234567890');
    $boughtItems = $input['items'] ?? [];
    $rawTags = $input['tags'] ?? [];
    $tags = (is_array($rawTags) && count($rawTags) > 0)
        ? array_values(array_filter(array_map('strval', $rawTags)))
        : ($stars >= 4 ? ['Rasa Enak ☕', 'Pelayanan Ramah ✨'] : ['Cukup Baik 👍']);
    $saran = trim($input['saran'] ?? $input['comment'] ?? '');

    if ($db_connected && $kodeJual) {
        try {
            try {
                $rCols = $pdo->query("SHOW COLUMNS FROM rating_review")->fetchAll(PDO::FETCH_COLUMN);
                if (!in_array('komentar', $rCols)) {
                    $pdo->exec("ALTER TABLE rating_review ADD COLUMN komentar TEXT DEFAULT NULL");
                }
            } catch (Exception $e) {}

            $p_stmt = $pdo->prepare("SELECT id_pelanggan FROM penjualan WHERE KodeJual = ?");
            $p_stmt->execute([$kodeJual]);
            $p_res = $p_stmt->fetch();
            $id_pelanggan = ($p_res && $p_res['id_pelanggan']) ? (int)$p_res['id_pelanggan'] : 1;

            $check_r = $pdo->prepare("SELECT id_review FROM rating_review WHERE KodeJual = ?");
            $check_r->execute([$kodeJual]);
            if (!$check_r->fetch()) {
                $ins_r = $pdo->prepare("INSERT INTO rating_review (KodeJual, id_pelanggan, skor_bintang, komentar, tgl_review) VALUES (?, ?, ?, ?, CURDATE())");
                $ins_r->execute([$kodeJual, $id_pelanggan, $stars, $saran ?: null]);
            }
        } catch(Exception $e) {}
    }

    $ratings_file = __DIR__ . '/ratings_data.json';
    $data = [
        'menu_ratings' => [],
        'customer_reviews' => []
    ];
    if (file_exists($ratings_file)) {
        try {
            $loaded = json_decode(file_get_contents($ratings_file), true);
            if (is_array($loaded)) $data = array_merge($data, $loaded);
        } catch(Exception $e) {}
    }

    $itemNames = [];
    foreach ($boughtItems as $bit) {
        $bName = is_array($bit) ? ($bit['nama'] ?? '') : (string)$bit;
        if ($bName) {
            $bQty = is_array($bit) ? ($bit['qty'] ?? 1) : 1;
            $itemNames[] = "{$bQty}x $bName";

            $cur = $data['menu_ratings'][$bName] ?? [
                'rating' => 0,
                'terjual' => 0,
                'reviewCount' => 0
            ];
            $curReviews = (int)($cur['reviewCount'] ?? 0);
            $curRating = (float)($cur['rating'] ?? 0);
            $curTerjual = (int)($cur['terjual'] ?? 0);

            $newReviews = $curReviews + 1;
            $newTerjual = $curTerjual + $bQty;
            $newRating = $curReviews > 0
                ? round(($curRating * $curReviews + $stars) / $newReviews, 1)
                : round($stars, 1);

            $data['menu_ratings'][$bName] = [
                'rating' => $newRating,
                'terjual' => $newTerjual,
                'reviewCount' => $newReviews
            ];
        }
    }

    $newReview = [
        'id' => 'REV-' . time() . '-' . rand(100, 999),
        'orderId' => $kodeJual,
        'nama' => $customerName,
        'phone' => $customerPhone,
        'items' => !empty($itemNames) ? implode(', ', $itemNames) : 'Menu Kopi',
        'rating' => $stars,
        'tags' => $tags,
        'saran' => $saran,
        'tgl' => date('d M Y H:i') . ' WIB'
    ];
    array_unshift($data['customer_reviews'], $newReview);

    file_put_contents($ratings_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    send_json([
        'status' => 'success',
        'message' => 'Rating & ulasan berhasil disimpan!',
        'menu_ratings' => $data['menu_ratings'],
        'review' => $newReview
    ]);
}

// 5g. GET RATINGS & ULASAN PELANGGAN
if ($action === 'get_ratings') {
    $ratings_file = __DIR__ . '/ratings_data.json';
    $data = [
        'menu_ratings' => [],
        'customer_reviews' => []
    ];
    if (file_exists($ratings_file)) {
        try {
            $loaded = json_decode(file_get_contents($ratings_file), true);
            if (is_array($loaded)) $data = array_merge($data, $loaded);
        } catch(Exception $e) {}
    }
    send_json([
        'status' => 'success',
        'menu_ratings' => $data['menu_ratings'],
        'customer_reviews' => $data['customer_reviews']
    ]);
}

// Helper: Pastikan tabel menu_states tersedia untuk sinkronisasi stok HABIS/TERSEDIA & menu custom Admin -> Pelanggan
function ensure_menu_states_table($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS menu_states (
            item_id VARCHAR(60) PRIMARY KEY,
            kategori VARCHAR(60) NOT NULL DEFAULT 'Teman Rasa',
            nama VARCHAR(120) NOT NULL DEFAULT '',
            harga INT NOT NULL DEFAULT 0,
            gambar MEDIUMTEXT,
            status VARCHAR(20) NOT NULL DEFAULT 'TERSEDIA',
            is_custom TINYINT(1) NOT NULL DEFAULT 0,
            is_deleted TINYINT(1) NOT NULL DEFAULT 0,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    try {
        $pdo->exec("ALTER TABLE menu_states MODIFY COLUMN gambar MEDIUMTEXT");
    } catch (Exception $e) {}
}

// 6. TOGGLE STATUS PRODUK (TERSEDIA / HABIS)
if ($action === 'toggle_stock') {
    $kode = trim($input['id'] ?? '');
    $nama = trim($input['nama'] ?? '');
    $kategori = trim($input['kategori'] ?? 'Teman Rasa');
    $explicitStatus = strtoupper(trim($input['status'] ?? ''));

    if ($db_connected && $kode !== '') {
        try {
            ensure_menu_states_table($pdo);
            $chk = $pdo->prepare("SELECT status FROM menu_states WHERE item_id = ? LIMIT 1");
            $chk->execute([$kode]);
            $cur = $chk->fetch();
            $nextStatus = ($explicitStatus === 'HABIS' || $explicitStatus === 'TERSEDIA')
                ? $explicitStatus
                : (($cur && strtoupper($cur['status']) === 'HABIS') ? 'TERSEDIA' : 'HABIS');

            $stmt = $pdo->prepare("
                INSERT INTO menu_states (item_id, kategori, nama, status, is_deleted)
                VALUES (?, ?, ?, ?, 0)
                ON DUPLICATE KEY UPDATE
                    status = VALUES(status),
                    kategori = IF(VALUES(kategori) != '', VALUES(kategori), kategori),
                    nama = IF(VALUES(nama) != '', VALUES(nama), nama)
            ");
            $stmt->execute([$kode, $kategori, $nama, $nextStatus]);

            // Sinkronkan juga tabel `produk` jika KodeProduk / NamaProduk cocok
            $pdo->prepare("UPDATE produk SET status_produk = ? WHERE KodeProduk = ? OR (LOWER(NamaProduk) = LOWER(?) AND ? != '')")
                ->execute([$nextStatus, $kode, $nama, $nama]);

            send_json(['status' => 'success', 'next_status' => $nextStatus, 'message' => "Stok produk $kode diperbarui menjadi $nextStatus!"]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => "Stok produk $kode berhasil diperbarui!"]);
}

// 6a. GET MENU STATES (Ambil status stok & menu custom Admin untuk sinkronisasi ke HP pelanggan)
if ($action === 'get_menu_states') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'db_connected' => false, 'states' => []]);
    }
    try {
        ensure_menu_states_table($pdo);
        $rows = $pdo->query("SELECT item_id, kategori, nama, harga, gambar, status, is_custom, is_deleted FROM menu_states ORDER BY updated_at DESC")->fetchAll();
        $states = [];
        foreach ($rows as $r) {
            $states[] = [
                'id' => $r['item_id'],
                'kategori' => $r['kategori'],
                'nama' => $r['nama'],
                'harga' => (int)$r['harga'],
                'gambar' => $r['gambar'] ?: '',
                'status' => strtoupper($r['status']) === 'HABIS' ? 'HABIS' : 'TERSEDIA',
                'isCustom' => (int)$r['is_custom'] === 1,
                'isDeleted' => (int)$r['is_deleted'] === 1
            ];
        }
        send_json(['status' => 'success', 'db_connected' => true, 'states' => $states]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

// 6a-2. CREATE MENU ITEM (Menu baru dari Admin)
if ($action === 'create_menu_item') {
    $id = trim($input['id'] ?? ('custom_' . time()));
    $kategori = trim($input['kategori'] ?? 'Teman Rasa');
    $nama = trim($input['nama'] ?? '');
    $harga = max(0, (int)($input['harga'] ?? 0));
    $gambar = trim($input['gambar'] ?? '');
    if ($nama === '') {
        send_json(['status' => 'error', 'message' => 'Nama menu wajib diisi!'], 400);
    }
    if ($db_connected) {
        try {
            ensure_menu_states_table($pdo);
            $stmt = $pdo->prepare("
                INSERT INTO menu_states (item_id, kategori, nama, harga, gambar, status, is_custom, is_deleted)
                VALUES (?, ?, ?, ?, ?, 'TERSEDIA', 1, 0)
                ON DUPLICATE KEY UPDATE kategori = VALUES(kategori), nama = VALUES(nama), harga = VALUES(harga), gambar = VALUES(gambar), status = 'TERSEDIA', is_deleted = 0
            ");
            $stmt->execute([$id, $kategori, $nama, $harga, $gambar]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => "Menu \"$nama\" berhasil disimpan!"]);
}

// 6a-3. DELETE MENU ITEM (Hapus menu dari Admin)
if ($action === 'delete_menu_item') {
    $id = trim($input['id'] ?? '');
    $nama = trim($input['nama'] ?? '');
    $kategori = trim($input['kategori'] ?? '');
    if ($db_connected && $id !== '') {
        try {
            ensure_menu_states_table($pdo);
            $stmt = $pdo->prepare("
                INSERT INTO menu_states (item_id, kategori, nama, status, is_deleted)
                VALUES (?, ?, ?, 'HABIS', 1)
                ON DUPLICATE KEY UPDATE is_deleted = 1
            ");
            $stmt->execute([$id, $kategori, $nama]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => 'Menu berhasil dihapus!']);
}

// Helper: Pastikan tabel pelanggan memiliki kolom 'kode_referral' dan 'referred_by'
function ensure_pelanggan_referral_columns($pdo) {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM pelanggan")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('kode_referral', $cols)) {
            $pdo->exec("ALTER TABLE pelanggan ADD COLUMN kode_referral VARCHAR(20) DEFAULT NULL");
        }
        if (!in_array('referred_by', $cols)) {
            $pdo->exec("ALTER TABLE pelanggan ADD COLUMN referred_by VARCHAR(20) DEFAULT NULL");
        }
    } catch (Exception $e) {}
}

function generate_referral_code($phone) {
    $hash = strtoupper(substr(md5('RR_' . $phone), 0, 4));
    return 'RR' . $hash;
}

// 6b. CEK KODE REFERRAL SAAT PENDAFTARAN
if ($action === 'check_referral') {
    $refCode = strtoupper(trim($input['code'] ?? $_GET['code'] ?? ''));
    if (!$refCode) {
        send_json(['status' => 'error', 'valid' => false, 'message' => 'Kode referral kosong.']);
    }
    if ($refCode === 'HAI6J5') {
        send_json([
            'status' => 'success',
            'valid' => true,
            'code' => 'HAI6J5',
            'referrer_name' => 'Ruang Rasa Official',
            'message' => 'Kode referral HAI6J5 valid! Kamu langsung mendapat Voucher Diskon 50% setelah daftar.'
        ]);
    }
    if ($db_connected) {
        try {
            ensure_pelanggan_referral_columns($pdo);
            $stmt = $pdo->prepare("SELECT nama, kode_referral FROM pelanggan WHERE UPPER(kode_referral) = ? LIMIT 1");
            $stmt->execute([$refCode]);
            $row = $stmt->fetch();
            if ($row) {
                send_json([
                    'status' => 'success',
                    'valid' => true,
                    'code' => strtoupper($row['kode_referral']),
                    'referrer_name' => $row['nama'],
                    'message' => "Kode referral milik {$row['nama']} valid! Kamu langsung mendapat Voucher Diskon 50% setelah daftar."
                ]);
            }
        } catch (Exception $e) {}
    }
    send_json([
        'status' => 'error',
        'valid' => false,
        'message' => "Kode referral \"$refCode\" tidak ditemukan. Periksa kembali atau kosongkan jika tidak punya."
    ], 404);
}

// 7. REGISTER CUSTOMER (VALIDASI KETAT, REFERRAL & SIMPAN PASSWORD)
if ($action === 'register_customer') {
    $nama = trim($input['nama'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $password = trim($input['password'] ?? '');
    $referral_code = strtoupper(trim($input['referral_code'] ?? ''));

    // 1. Normalisasi nomor telepon
    $clean_phone = preg_replace('/[\s\-]/', '', $phone);
    if (strpos($clean_phone, '+62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 3);
    } elseif (strpos($clean_phone, '62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 2);
    }

    // 2. Validasi format nomor HP Indonesia
    if (!preg_match('/^(08)[1-9][0-9]{7,11}$/', $clean_phone)) {
        send_json([
            'status' => 'error',
            'code' => 'INVALID_PHONE',
            'message' => 'Nomor HP tidak valid! Gunakan format nomor HP Indonesia aktif (contoh: 081234567890, 10-13 digit angka).'
        ], 422);
    }

    // 3. Validasi nama lengkap
    if (strlen($nama) < 3 || preg_match('/^[0-9]+$/', $nama) || !preg_match('/[a-zA-Z]/', $nama)) {
        send_json([
            'status' => 'error',
            'code' => 'INVALID_NAME',
            'message' => 'Nama tidak valid! Masukkan nama lengkap minimal 3 huruf (contoh: Prabowo, Budi Santoso).'
        ], 422);
    }

    // 4. Validasi password
    if (strlen($password) < 6) {
        send_json([
            'status' => 'error',
            'code' => 'INVALID_PASSWORD',
            'message' => 'Password terlalu pendek! Minimal 6 karakter.'
        ], 422);
    }

    $id_pelanggan = rand(100, 999);
    $my_referral_code = generate_referral_code($clean_phone);
    $referral_applied = false;
    $referrer_name = null;
    $initial_points = 50;

    if ($db_connected) {
        try {
            ensure_pelanggan_referral_columns($pdo);

            // Cek apakah nomor sudah pernah terdaftar
            $check = $pdo->prepare("SELECT id_pelanggan, nama FROM pelanggan WHERE no_telpon = ?");
            $check->execute([$clean_phone]);
            $existing = $check->fetch();

            if ($existing) {
                send_json([
                    'status' => 'error',
                    'code' => 'ALREADY_REGISTERED',
                    'message' => "Nomor HP $clean_phone sudah terdaftar atas nama {$existing['nama']}! Silakan langsung Masuk ke akun Anda."
                ], 409);
            }

            // Validasi & proses kode referral hanya jika benar-benar diisi dan bukan kode sendiri
            $valid_referred_by = null;
            if ($referral_code !== '' && $referral_code !== $my_referral_code) {
                if ($referral_code === 'HAI6J5') {
                    $referral_applied = true;
                    $valid_referred_by = 'HAI6J5';
                    $referrer_name = 'Ruang Rasa Official';
                    $initial_points += 50;
                } else {
                    $ref_stmt = $pdo->prepare("SELECT id_pelanggan, nama, kode_referral FROM pelanggan WHERE UPPER(kode_referral) = ? LIMIT 1");
                    $ref_stmt->execute([$referral_code]);
                    $ref_row = $ref_stmt->fetch();
                    if ($ref_row) {
                        $referral_applied = true;
                        $valid_referred_by = strtoupper($ref_row['kode_referral']);
                        $referrer_name = $ref_row['nama'];
                        $initial_points += 50;
                        // Beri bonus poin +50 ke pengajak (referrer)
                        $pdo->prepare("UPDATE pelanggan SET rasa_point = rasa_point + 50 WHERE id_pelanggan = ?")->execute([$ref_row['id_pelanggan']]);
                    }
                }
            }

            // Simpan akun pelanggan baru beserta kode referral pribadi & kode referral yang digunakan
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO pelanggan (no_telpon, nama, password_hash, rasa_point, total_xp, kode_referral, referred_by, dibuat_pada) VALUES (?, ?, ?, ?, 50, ?, ?, NOW())");
            $stmt->execute([$clean_phone, $nama, $pass_hash, $initial_points, $my_referral_code, $valid_referred_by]);
            $id_pelanggan = $pdo->lastInsertId();
        } catch (Exception $e) {
            // fallback error
            send_json(['status' => 'error', 'message' => 'Gagal menyimpan data ke database: ' . $e->getMessage()], 500);
        }
    } else {
        if ($referral_code === 'HAI6J5') {
            $referral_applied = true;
            $referrer_name = 'Ruang Rasa Official';
            $initial_points += 50;
        }
    }

    send_json([
        'status' => 'success',
        'message' => 'Pendaftaran akun berhasil diverifikasi!',
        'referral_applied' => $referral_applied,
        'referrer_name' => $referrer_name,
        'customer' => [
            'id' => $id_pelanggan,
            'nama' => $nama,
            'phone' => $clean_phone,
            'points' => $initial_points,
            'exp' => 50,
            'vouchers' => $referral_applied ? 2 : 1,
            'referralCode' => $my_referral_code,
            'referredBy' => $referral_applied ? ($valid_referred_by ?? $referral_code) : null
        ]
    ]);
}

// 8. LOGIN CUSTOMER (VALIDASI KETAT: TOLAK JIKA BELUM TERDAFTAR ATAU PASSWORD SALAH)
if ($action === 'login_customer') {
    $phone = trim($input['phone'] ?? '');
    $password = trim($input['password'] ?? '');

    // Normalisasi telepon
    $clean_phone = preg_replace('/[\s\-]/', '', $phone);
    if (strpos($clean_phone, '+62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 3);
    } elseif (strpos($clean_phone, '62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 2);
    }

    if (!preg_match('/^(08)[1-9][0-9]{7,11}$/', $clean_phone)) {
        send_json([
            'status' => 'error',
            'code' => 'INVALID_PHONE',
            'message' => 'Format nomor HP tidak valid! Masukkan nomor HP Indonesia yang terdaftar (contoh: 081234567890).'
        ], 422);
    }

    if (empty($password)) {
        send_json([
            'status' => 'error',
            'code' => 'EMPTY_PASSWORD',
            'message' => 'Password wajib diisi!'
        ], 422);
    }

    if (!$db_connected) {
        send_json([
            'status' => 'error',
            'code' => 'DB_OFFLINE',
            'message' => 'Koneksi database MySQL sedang offline. Pastikan MySQL di XAMPP berjalan.'
        ], 500);
    }

    try {
        ensure_pelanggan_referral_columns($pdo);
        $stmt = $pdo->prepare("SELECT id_pelanggan, nama, no_telpon, password_hash, rasa_point, total_xp, kode_referral, referred_by FROM pelanggan WHERE no_telpon = ?");
        $stmt->execute([$clean_phone]);
        $customer = $stmt->fetch();

        // 1. Tolak jika nomor belum pernah didaftarkan
        if (!$customer) {
            send_json([
                'status' => 'error',
                'code' => 'NOT_REGISTERED',
                'message' => "Nomor HP $clean_phone belum terdaftar! Silakan lakukan pendaftaran akun terlebih dahulu."
            ], 404);
        }

        // 2. Tolak jika password salah
        $valid_pass = false;
        if (!empty($customer['password_hash'])) {
            $valid_pass = password_verify($password, $customer['password_hash']) || ($customer['password_hash'] === $password);
        }

        if (!$valid_pass) {
            send_json([
                'status' => 'error',
                'code' => 'WRONG_PASSWORD',
                'message' => 'Password yang Anda masukkan salah! Silakan coba lagi.'
            ], 401);
        }

        $myRef = !empty($customer['kode_referral']) ? strtoupper($customer['kode_referral']) : generate_referral_code($clean_phone);
        if (empty($customer['kode_referral'])) {
            $pdo->prepare("UPDATE pelanggan SET kode_referral = ? WHERE id_pelanggan = ?")->execute([$myRef, $customer['id_pelanggan']]);
        }
        $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM pelanggan WHERE UPPER(referred_by) = ?");
        $cntStmt->execute([$myRef]);
        $refCount = (int)$cntStmt->fetchColumn();

        // 3. Login berhasil
        send_json([
            'status' => 'success',
            'message' => "Login berhasil! Selamat datang kembali, {$customer['nama']}.",
            'customer' => [
                'id' => $customer['id_pelanggan'],
                'nama' => $customer['nama'],
                'phone' => $customer['no_telpon'],
                'points' => (int)$customer['rasa_point'],
                'exp' => (int)$customer['total_xp'],
                'vouchers' => 1,
                'referralCode' => $myRef,
                'referralCount' => $refCount
            ]
        ]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => 'Kesalahan server: ' . $e->getMessage()], 500);
    }
}

// 9. CHECK PHONE (UNTUK LOGIN OTP)
if ($action === 'check_phone') {
    $phone = trim($input['phone'] ?? '');
    $clean_phone = preg_replace('/[\s\-]/', '', $phone);
    if (strpos($clean_phone, '+62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 3);
    } elseif (strpos($clean_phone, '62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 2);
    }

    if ($db_connected) {
        try {
            ensure_pelanggan_referral_columns($pdo);
            $stmt = $pdo->prepare("SELECT id_pelanggan, nama, no_telpon, rasa_point, total_xp, kode_referral FROM pelanggan WHERE no_telpon = ?");
            $stmt->execute([$clean_phone]);
            $cust = $stmt->fetch();
            if ($cust) {
                $refCode = !empty($cust['kode_referral']) ? strtoupper($cust['kode_referral']) : generate_referral_code($clean_phone);
                send_json([
                    'status' => 'success',
                    'db_connected' => true,
                    'exists' => true,
                    'nama' => $cust['nama'],
                    'customer' => [
                        'id' => $cust['id_pelanggan'],
                        'nama' => $cust['nama'],
                        'phone' => $cust['no_telpon'],
                        'points' => (int)$cust['rasa_point'],
                        'exp' => (int)$cust['total_xp'],
                        'referralCode' => $refCode
                    ]
                ]);
            }
            send_json([
                'status' => 'success',
                'db_connected' => true,
                'exists' => false,
                'message' => "Nomor HP $clean_phone belum terdaftar! Silakan daftar terlebih dahulu."
            ]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'error', 'db_connected' => false, 'exists' => false, 'message' => "Nomor HP $clean_phone belum terdaftar! Silakan daftar terlebih dahulu."], 404);
}

// 9b. RESET PASSWORD CUSTOMER (LUPA PASSWORD -> UPDATE PASSWORD DI DATABASE)
if ($action === 'reset_password') {
    $phone = trim($input['phone'] ?? '');
    $new_password = trim($input['new_password'] ?? $input['password'] ?? '');

    $clean_phone = preg_replace('/[\s\-]/', '', $phone);
    if (strpos($clean_phone, '+62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 3);
    } elseif (strpos($clean_phone, '62') === 0) {
        $clean_phone = '0' . substr($clean_phone, 2);
    }

    if (!preg_match('/^(08)[1-9][0-9]{7,11}$/', $clean_phone)) {
        send_json([
            'status' => 'error',
            'code' => 'INVALID_PHONE',
            'message' => 'Format nomor HP tidak valid!'
        ], 422);
    }

    if (strlen($new_password) < 6) {
        send_json([
            'status' => 'error',
            'code' => 'INVALID_PASSWORD',
            'message' => 'Password baru minimal 6 karakter!'
        ], 422);
    }

    if ($db_connected) {
        try {
            $stmt = $pdo->prepare("SELECT id_pelanggan, nama FROM pelanggan WHERE no_telpon = ? LIMIT 1");
            $stmt->execute([$clean_phone]);
            $cust = $stmt->fetch();
            if (!$cust) {
                send_json([
                    'status' => 'error',
                    'code' => 'NOT_REGISTERED',
                    'message' => "Nomor HP $clean_phone belum terdaftar di database!"
                ], 404);
            }
            $pass_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE pelanggan SET password_hash = ? WHERE id_pelanggan = ?")
                ->execute([$pass_hash, $cust['id_pelanggan']]);
            send_json([
                'status' => 'success',
                'db_connected' => true,
                'message' => "Password akun {$cust['nama']} berhasil diperbarui! Silakan masuk dengan password baru."
            ]);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => 'Gagal memperbarui password: ' . $e->getMessage()], 500);
        }
    }
    send_json([
        'status' => 'success',
        'db_connected' => false,
        'message' => 'Password baru berhasil disimpan!'
    ]);
}

// Helper: Pastikan tabel meja memiliki kolom kapasitas & ukuran no_meja memadai
function ensure_meja_kapasitas_column($pdo) {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM meja")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('kapasitas', $cols)) {
            $pdo->exec("ALTER TABLE meja ADD COLUMN kapasitas INT UNSIGNED NOT NULL DEFAULT 4 AFTER no_meja");
            $pdo->exec("UPDATE meja SET kapasitas = 2 WHERE no_meja IN ('M01','M03','M06')");
            $pdo->exec("UPDATE meja SET kapasitas = 6 WHERE no_meja = 'M05'");
            $pdo->exec("UPDATE meja SET kapasitas = 8 WHERE no_meja = 'M08'");
        }
        $pdo->exec("ALTER TABLE meja MODIFY COLUMN no_meja VARCHAR(30) NOT NULL");
    } catch (Exception $e) {}
}

// 10. GET TABLES (Daftar Meja Gerai & Status Real-Time MySQL)
if ($action === 'get_tables') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'db_connected' => false, 'tables' => []]);
    }
    try {
        ensure_meja_kapasitas_column($pdo);
        $stmt = $pdo->query("SELECT m.id_meja, m.no_meja, m.kapasitas, m.status_meja,
            (SELECT p.KodeJual FROM penjualan p WHERE p.id_meja = m.id_meja ORDER BY p.TglJual DESC LIMIT 1) AS last_order
            FROM meja m 
            WHERE m.id_toko = 1 
            ORDER BY m.id_meja ASC");
        $rows = $stmt->fetchAll();
        $table_list = [];
        foreach ($rows as $r) {
            $num = (int)preg_replace('/\D/', '', $r['no_meja']);
            $formattedNo = preg_match('/^M0*\d+$/i', trim($r['no_meja'])) && $num > 0
                ? ('Meja ' . sprintf('%02d', $num))
                : $r['no_meja'];
            $kapasitas = isset($r['kapasitas']) && (int)$r['kapasitas'] > 0
                ? (int)$r['kapasitas']
                : (in_array($num, [1, 3, 6]) ? 2 : (in_array($num, [2, 4, 7]) ? 4 : ($num === 5 ? 6 : ($num === 8 ? 8 : 4))));
            $isUsed = strtoupper($r['status_meja'] ?? '') === 'DIGUNAKAN';
            $table_list[] = [
                'id' => 'T' . ($num > 0 ? sprintf('%02d', $num) : $r['id_meja']),
                'db_id' => (int)$r['id_meja'],
                'no' => $formattedNo,
                'kapasitas' => $kapasitas,
                'status' => $isUsed ? 'DIGUNAKAN' : 'TERSEDIA',
                'active_order' => $isUsed ? $r['last_order'] : null
            ];
        }
        send_json(['status' => 'success', 'db_connected' => true, 'tables' => $table_list]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// 11. TOGGLE TABLE STATUS (Admin Aktifkan Lagi / Tandai Terisi Manual)
if ($action === 'toggle_table') {
    $id = (int)($input['db_id'] ?? $_GET['db_id'] ?? 0);
    $no = trim($input['no'] ?? $_GET['no'] ?? '');
    $explicit = strtoupper(trim($input['status'] ?? $_GET['status'] ?? ''));
    if ($db_connected) {
        if ($explicit === 'TERSEDIA' || $explicit === 'DIGUNAKAN') {
            if ($id > 0) {
                $pdo->prepare("UPDATE meja SET status_meja = ? WHERE id_meja = ?")->execute([$explicit, $id]);
            } elseif ($no !== '') {
                $num = (int)preg_replace('/\D/', '', $no);
                $pdo->prepare("UPDATE meja SET status_meja = ? WHERE id_toko = 1 AND no_meja IN (?, ?, ?, ?, ?)")->execute([
                    $explicit,
                    'M' . sprintf('%02d', $num),
                    'M' . $num,
                    'Meja ' . sprintf('%02d', $num),
                    'Meja ' . $num,
                    $no
                ]);
            }
        } else {
            if ($id > 0) {
                $pdo->prepare("UPDATE meja SET status_meja = IF(status_meja='TERSEDIA', 'DIGUNAKAN', 'TERSEDIA') WHERE id_meja = ?")->execute([$id]);
            } elseif ($no !== '') {
                $num = (int)preg_replace('/\D/', '', $no);
                $pdo->prepare("UPDATE meja SET status_meja = IF(status_meja='TERSEDIA', 'DIGUNAKAN', 'TERSEDIA') WHERE id_toko = 1 AND no_meja IN (?, ?, ?, ?, ?)")->execute([
                    'M' . sprintf('%02d', $num),
                    'M' . $num,
                    'Meja ' . sprintf('%02d', $num),
                    'Meja ' . $num,
                    $no
                ]);
            }
        }
    }
    send_json(['status' => 'success', 'message' => 'Status meja berhasil diubah!']);
}

// 11b. TAMBAH MEJA BARU KE DATABASE
if ($action === 'create_table') {
    $no = trim($input['no'] ?? '');
    $kapasitas = max(1, (int)($input['kapasitas'] ?? 4));
    if ($no === '') {
        send_json(['status' => 'error', 'message' => 'Nomor meja wajib diisi!'], 400);
    }
    $isNumericStyle = (bool)preg_match('/^(meja\s*|m)?0*(\d+)$/i', $no, $nm);
    $num = $isNumericStyle ? (int)$nm[2] : 0;
    $dbNo = $isNumericStyle ? ('M' . sprintf('%02d', $num)) : substr($no, 0, 30);
    $formattedNo = $isNumericStyle ? ('Meja ' . sprintf('%02d', $num)) : $no;
    $qrPayload = 'QR-RR-' . strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', $dbNo)) . '-' . time();

    if ($db_connected) {
        try {
            ensure_meja_kapasitas_column($pdo);
            $chk = $pdo->prepare("SELECT id_meja FROM meja WHERE id_toko = 1 AND no_meja IN (?, ?) LIMIT 1");
            $chk->execute([$dbNo, $formattedNo]);
            $ex = $chk->fetch();
            if ($ex) {
                $newId = (int)$ex['id_meja'];
                $pdo->prepare("UPDATE meja SET kapasitas = ? WHERE id_meja = ?")->execute([$kapasitas, $newId]);
            } else {
                $ins = $pdo->prepare("INSERT INTO meja (id_toko, no_meja, kapasitas, qr_payload, status_meja) VALUES (1, ?, ?, ?, 'TERSEDIA')");
                $ins->execute([$dbNo, $kapasitas, $qrPayload]);
                $newId = (int)$pdo->lastInsertId();
            }
            send_json([
                'status' => 'success',
                'table' => [
                    'id' => 'T' . ($num > 0 ? sprintf('%02d', $num) : $newId),
                    'db_id' => $newId,
                    'no' => $formattedNo,
                    'kapasitas' => $kapasitas,
                    'status' => 'TERSEDIA',
                    'active_order' => null
                ]
            ]);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    send_json([
        'status' => 'success',
        'table' => [
            'id' => 'T_' . time(),
            'db_id' => 0,
            'no' => $formattedNo,
            'kapasitas' => $kapasitas,
            'status' => 'TERSEDIA',
            'active_order' => null
        ]
    ]);
}

// 11c. HAPUS MEJA DARI DATABASE
if ($action === 'delete_table') {
    $id = (int)($input['db_id'] ?? $_GET['db_id'] ?? 0);
    $no = trim($input['no'] ?? $_GET['no'] ?? '');

    if ($db_connected) {
        try {
            $targetIds = [];
            if ($id > 0) {
                $targetIds[] = $id;
            }
            if ($no !== '') {
                $num = (int)preg_replace('/\D/', '', $no);
                $variants = array_unique(array_filter([
                    $no,
                    $num > 0 ? ('M' . sprintf('%02d', $num)) : '',
                    $num > 0 ? ('M' . $num) : '',
                    $num > 0 ? ('Meja ' . sprintf('%02d', $num)) : '',
                    $num > 0 ? ('Meja ' . $num) : ''
                ]));
                $placeholders = implode(',', array_fill(0, count($variants), '?'));
                $find = $pdo->prepare("SELECT id_meja FROM meja WHERE id_toko = 1 AND no_meja IN ($placeholders)");
                $find->execute(array_values($variants));
                foreach ($find->fetchAll(PDO::FETCH_COLUMN) as $fid) {
                    $targetIds[] = (int)$fid;
                }
            }
            $targetIds = array_unique(array_filter($targetIds));
            foreach ($targetIds as $tid) {
                // Lepas relasi FK penjualan lama agar baris meja bisa dihapus bersih tanpa error constraint
                $pdo->prepare("UPDATE penjualan SET id_meja = NULL WHERE id_meja = ?")->execute([$tid]);
                $pdo->prepare("DELETE FROM meja WHERE id_meja = ?")->execute([$tid]);
            }
            send_json(['status' => 'success', 'message' => 'Meja berhasil dihapus!']);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => 'Gagal menghapus meja: ' . $e->getMessage()], 500);
        }
    }
    send_json(['status' => 'success', 'message' => 'Meja berhasil dihapus!']);
}

// Helper: Pastikan tabel voucher memiliki kolom 'tipe', 'nama', dan 'owner_phone'
function ensure_voucher_columns($pdo) {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM voucher")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('tipe', $cols)) {
            $pdo->exec("ALTER TABLE voucher ADD COLUMN tipe VARCHAR(20) NOT NULL DEFAULT 'voucher'");
        }
        if (!in_array('nama', $cols)) {
            $pdo->exec("ALTER TABLE voucher ADD COLUMN nama VARCHAR(120) DEFAULT NULL");
        }
        if (!in_array('owner_phone', $cols)) {
            $pdo->exec("ALTER TABLE voucher ADD COLUMN owner_phone VARCHAR(25) DEFAULT NULL");
        }
    } catch (Exception $e) {}
}

// 12. GET VOUCHERS (Daftar Voucher & Promo dari Database, terisolasi per akun jika parameter phone dikirim)
if ($action === 'get_vouchers') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'vouchers' => [], 'used_codes' => []]);
    }
    try {
        ensure_voucher_columns($pdo);
        $phone = normalize_phone_rr($_GET['phone'] ?? $input['phone'] ?? '');
        if ($phone !== '') {
            $stmt = $pdo->prepare("SELECT id_voucher, kode, nama, tipe, jenis_diskon, nilai_diskon, min_belanja, owner_phone, aktif FROM voucher WHERE owner_phone IS NULL OR owner_phone = '' OR owner_phone = ? ORDER BY id_voucher DESC");
            $stmt->execute([$phone]);
        } else {
            $stmt = $pdo->query("SELECT id_voucher, kode, nama, tipe, jenis_diskon, nilai_diskon, min_belanja, owner_phone, aktif FROM voucher ORDER BY id_voucher DESC");
        }
        $rows = $stmt->fetchAll();
        $list = [];
        foreach ($rows as $r) {
            $isPercent = strtoupper($r['jenis_diskon']) === 'PERSEN';
            $val = (float)$r['nilai_diskon'];
            $minOrder = (int)$r['min_belanja'];
            $tipe = (strtolower($r['tipe'] ?? 'voucher') === 'promo') ? 'promo' : 'voucher';
            $defaultName = $isPercent
                ? (($tipe === 'promo' ? 'Promo Diskon ' : 'Diskon ') . (int)$val . '%')
                : (($tipe === 'promo' ? 'Promo Potongan Rp ' : 'Potongan Rp ') . number_format($val, 0, ',', '.'));
            $list[] = [
                'id' => 'VDB_' . $r['id_voucher'],
                'db_id' => (int)$r['id_voucher'],
                'code' => strtoupper($r['kode']),
                'name' => !empty($r['nama']) ? $r['nama'] : $defaultName,
                'tipe' => $tipe,
                'hidden' => ($tipe === 'promo'),
                'discPercent' => $isPercent ? (int)$val : null,
                'discNominal' => !$isPercent ? (int)$val : null,
                'minOrder' => $minOrder,
                'owner_phone' => !empty($r['owner_phone']) ? $r['owner_phone'] : null,
                'sub' => $minOrder > 0 ? ("Min. belanja Rp " . number_format($minOrder, 0, ',', '.')) : "Tanpa minimum belanja",
                'exp' => '31 Des 2026',
                'aktif' => ((int)$r['aktif'] === 1)
            ];
        }
        $usedCodes = [];
        if ($phone !== '') {
            try {
                $uStmt = $pdo->prepare("SELECT DISTINCT UPPER(v.kode) FROM penjualan p INNER JOIN voucher v ON p.id_voucher = v.id_voucher INNER JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan WHERE pel.no_telpon = ? AND p.Status != 'DIBATALKAN'");
                $uStmt->execute([$phone]);
                $usedCodes = $uStmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
            } catch (Exception $e) {}
        }
        send_json(['status' => 'success', 'vouchers' => $list, 'used_codes' => $usedCodes]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// 13. CREATE VOUCHER / PROMO (Dari Admin Dashboard)
if ($action === 'create_voucher') {
    $code = strtoupper(trim($input['code'] ?? ''));
    $name = trim($input['name'] ?? '');
    $tipe = (strtolower(trim($input['tipe'] ?? 'voucher')) === 'promo') ? 'promo' : 'voucher';
    $jenis = strtoupper(trim($input['jenis_diskon'] ?? (!empty($input['discPercent']) ? 'PERSEN' : 'NOMINAL')));
    $nilai = (float)($input['nilai_diskon'] ?? $input['discPercent'] ?? $input['discNominal'] ?? 0);
    $minOrder = (float)($input['minOrder'] ?? 0);

    if (!$code || $nilai <= 0) {
        send_json(['status' => 'error', 'message' => 'Kode dan nilai diskon wajib diisi!'], 400);
    }

    if ($db_connected) {
        try {
            ensure_voucher_columns($pdo);
            $stmt = $pdo->prepare("INSERT INTO voucher (kode, nama, tipe, jenis_diskon, nilai_diskon, min_belanja, aktif) VALUES (?, ?, ?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE nama = VALUES(nama), tipe = VALUES(tipe), jenis_diskon = VALUES(jenis_diskon), nilai_diskon = VALUES(nilai_diskon), min_belanja = VALUES(min_belanja), aktif = 1");
            $stmt->execute([$code, $name ?: null, $tipe, $jenis, $nilai, $minOrder]);
            send_json(['status' => 'success', 'message' => ($tipe === 'promo' ? "Kode Promo $code" : "Voucher $code") . " berhasil disimpan!"]);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    send_json(['status' => 'success', 'message' => "Voucher/Promo $code berhasil dibuat (offline)!"]);
}

// 14. TOGGLE VOUCHER STATUS
if ($action === 'toggle_voucher') {
    $code = strtoupper(trim($input['code'] ?? ''));
    if ($db_connected && $code) {
        try {
            ensure_voucher_columns($pdo);
            $chk = $pdo->prepare("SELECT id_voucher, aktif FROM voucher WHERE UPPER(kode) = ? LIMIT 1");
            $chk->execute([$code]);
            $row = $chk->fetch();
            $nextAktif = isset($input['next_aktif'])
                ? ((int)$input['next_aktif'] === 1 ? 1 : 0)
                : ($row ? ((int)$row['aktif'] === 1 ? 0 : 1) : 0);

            if ($row) {
                $pdo->prepare("UPDATE voucher SET aktif = ? WHERE id_voucher = ?")->execute([$nextAktif, $row['id_voucher']]);
            } else {
                // Simpan voucher bawaan ke database saat pertama kali di-toggle admin
                $name = trim($input['name'] ?? '');
                $tipe = (strtolower(trim($input['tipe'] ?? 'voucher')) === 'promo') ? 'promo' : 'voucher';
                $jenis = (strtoupper(trim($input['jenis_diskon'] ?? 'NOMINAL')) === 'PERSEN') ? 'PERSEN' : 'NOMINAL';
                $nilai = (float)($input['nilai_diskon'] ?? 0);
                $minOrder = (float)($input['min_order'] ?? 0);
                $ins = $pdo->prepare("INSERT INTO voucher (kode, nama, tipe, jenis_diskon, nilai_diskon, min_belanja, aktif) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $ins->execute([$code, $name ?: null, $tipe, $jenis, $nilai, $minOrder, $nextAktif]);
            }
            send_json(['status' => 'success', 'aktif' => ($nextAktif === 1), 'message' => 'Status voucher diperbarui!']);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    send_json(['status' => 'success', 'message' => 'Status voucher diperbarui!']);
}

// 15. LOGIN ADMIN & KASIR (VERIFIKASI KE TABEL ADMIN / KASIR DATABASE)
if ($action === 'login_admin') {
    $username = trim($input['username'] ?? '');
    $password = trim($input['password'] ?? '');

    if ($username === '' || $password === '') {
        send_json([
            'status' => 'error',
            'message' => 'Username dan password admin wajib diisi!'
        ], 400);
    }

    if ($db_connected) {
        try {
            // 1. Cek tabel `admin` terlebih dahulu
            $stmt = $pdo->prepare("SELECT id_admin, id_toko, nama_admin, username, password_hash, status_akun FROM admin WHERE LOWER(username) = LOWER(?) LIMIT 1");
            $stmt->execute([$username]);
            $adm = $stmt->fetch();

            if ($adm) {
                if (strtoupper($adm['status_akun'] ?? '') !== 'AKTIF') {
                    send_json([
                        'status' => 'error',
                        'message' => "Akun admin \"{$adm['username']}\" berstatus NONAKTIF!"
                    ], 403);
                }
                $stored = (string)($adm['password_hash'] ?? '');
                $valid = ($stored !== '') && (password_verify($password, $stored) || $stored === $password);
                if (!$valid) {
                    send_json([
                        'status' => 'error',
                        'message' => 'Password admin salah! Silakan periksa kembali.'
                    ], 401);
                }
                send_json([
                    'status' => 'success',
                    'message' => 'Login Admin berhasil! Selamat datang, ' . trim($adm['nama_admin']),
                    'admin' => [
                        'id' => (int)$adm['id_admin'],
                        'id_toko' => (int)$adm['id_toko'],
                        'nama' => trim($adm['nama_admin']),
                        'username' => $adm['username'],
                        'role' => 'ADMIN',
                        'kode' => 'ADM-' . str_pad($adm['id_admin'], 2, '0', STR_PAD_LEFT)
                    ]
                ]);
            }

            // 2. Cek tabel `kasir` jika bukan di tabel `admin`
            $kStmt = $pdo->prepare("SELECT id_kasir, id_toko, kode_kasir, nama_kasir, username, password_hash, status_akun FROM kasir WHERE LOWER(username) = LOWER(?) LIMIT 1");
            $kStmt->execute([$username]);
            $ksr = $kStmt->fetch();

            if ($ksr) {
                if (strtoupper($ksr['status_akun'] ?? '') !== 'AKTIF') {
                    send_json([
                        'status' => 'error',
                        'message' => "Akun kasir \"{$ksr['username']}\" berstatus NONAKTIF!"
                    ], 403);
                }
                $stored = (string)($ksr['password_hash'] ?? '');
                $valid = ($stored !== '') && (password_verify($password, $stored) || $stored === $password);
                if (!$valid) {
                    send_json([
                        'status' => 'error',
                        'message' => 'Password kasir salah! Silakan periksa kembali.'
                    ], 401);
                }
                send_json([
                    'status' => 'success',
                    'message' => 'Login Kasir berhasil! Selamat datang, ' . trim($ksr['nama_kasir']),
                    'admin' => [
                        'id' => (int)$ksr['id_kasir'],
                        'id_toko' => (int)$ksr['id_toko'],
                        'nama' => trim($ksr['nama_kasir']) ?: $ksr['username'],
                        'username' => $ksr['username'],
                        'role' => 'KASIR',
                        'kode' => $ksr['kode_kasir'] ?: ('KAS-' . str_pad($ksr['id_kasir'], 2, '0', STR_PAD_LEFT))
                    ]
                ]);
            }

            send_json([
                'status' => 'error',
                'message' => "Username \"$username\" tidak ditemukan di tabel admin maupun kasir!"
            ], 404);
        } catch (Exception $e) {
            // Jika tabel DB belum terpasang/rusak, lanjutkan ke fallback offline agar demo/kasir tetap bisa login
        }
    }

    // Fallback offline jika MySQL mati / tabel belum di-import (sesuai seed tabel admin & kasir)
    $fallbackAdmins = [
        'admin01' => ['id' => 1, 'id_toko' => 2, 'nama' => 'Jundi Amru Abbas Difaullah', 'password' => 'Jundi01', 'role' => 'ADMIN', 'kode' => 'ADM-01'],
        'admin02' => ['id' => 2, 'id_toko' => 2, 'nama' => 'Devi Yuliana', 'password' => 'Devi02', 'role' => 'ADMIN', 'kode' => 'ADM-02'],
        'admin03' => ['id' => 3, 'id_toko' => 3, 'nama' => 'Fandika Primadani', 'password' => 'Fandika03', 'role' => 'ADMIN', 'kode' => 'ADM-03'],
        'admin04' => ['id' => 4, 'id_toko' => 4, 'nama' => 'Zalfa Athallah Pasha H', 'password' => 'Zalfa04', 'role' => 'ADMIN', 'kode' => 'ADM-04'],
        'kasir01' => ['id' => 1, 'id_toko' => 1, 'nama' => 'Jundi Amru Abbas Difaullah', 'password' => 'Jundi01', 'role' => 'KASIR', 'kode' => 'KS001'],
        'kasir02' => ['id' => 2, 'id_toko' => 2, 'nama' => 'Devi Yuliana', 'password' => 'Devi02', 'role' => 'KASIR', 'kode' => 'KS002'],
        'kasir03' => ['id' => 3, 'id_toko' => 3, 'nama' => 'Fandika Primadani', 'password' => 'Fandika03', 'role' => 'KASIR', 'kode' => 'KS003'],
        'kasir04' => ['id' => 4, 'id_toko' => 4, 'nama' => 'Zalfa Athallah Pasha H', 'password' => 'Zalfa04', 'role' => 'KASIR', 'kode' => 'KS004']
    ];
    $uLower = strtolower($username);
    if (isset($fallbackAdmins[$uLower])) {
        $f = $fallbackAdmins[$uLower];
        if ($f['password'] !== $password) {
            send_json(['status' => 'error', 'message' => 'Password salah! Silakan periksa kembali.'], 401);
        }
        $roleLabel = ($f['role'] === 'KASIR') ? 'Kasir' : 'Admin';
        send_json([
            'status' => 'success',
            'message' => "Login $roleLabel berhasil! Selamat datang, " . $f['nama'],
            'admin' => [
                'id' => $f['id'],
                'id_toko' => $f['id_toko'],
                'nama' => $f['nama'],
                'username' => $uLower,
                'role' => $f['role'],
                'kode' => $f['kode']
            ]
        ]);
    }
    send_json(['status' => 'error', 'message' => 'Username atau password admin tidak valid!'], 401);
}

// 16. TUKAR POIN JADI VOUCHER (REDEEM RASA POINT)
if ($action === 'redeem_points') {
    $phone = trim($input['phone'] ?? '');
    $points_cost = max(1, (int)($input['points_cost'] ?? 0));
    $reward_name = trim($input['reward_name'] ?? 'Voucher Tukar Poin');
    $jenis = (strtoupper(trim($input['jenis_diskon'] ?? 'NOMINAL')) === 'PERSEN') ? 'PERSEN' : 'NOMINAL';
    $nilai = (float)($input['nilai_diskon'] ?? 0);
    $min_order = (float)($input['min_order'] ?? 0);

    $clean_phone = preg_replace('/[\s\-]/', '', $phone);
    if (strpos($clean_phone, '+62') === 0) $clean_phone = '0' . substr($clean_phone, 3);
    elseif (strpos($clean_phone, '62') === 0) $clean_phone = '0' . substr($clean_phone, 2);

    if ($points_cost <= 0 || $nilai <= 0) {
        send_json(['status' => 'error', 'message' => 'Data penukaran poin tidak valid!'], 400);
    }

    $voucher_code = 'PTS' . strtoupper(substr(md5($clean_phone . microtime(true) . rand()), 0, 5));

    if ($db_connected && $clean_phone !== '') {
        ensure_voucher_columns($pdo);
        ensure_point_history_table($pdo);
        try {
            $stmt = $pdo->prepare("SELECT id_pelanggan, rasa_point FROM pelanggan WHERE no_telpon = ? LIMIT 1");
            $stmt->execute([$clean_phone]);
            $cust = $stmt->fetch();

            if ($cust) {
                $currPts = (int)$cust['rasa_point'];
                if ($currPts < $points_cost) {
                    send_json([
                        'status' => 'error',
                        'message' => "Poin kamu saat ini ($currPts) belum cukup! Butuh $points_cost Poin."
                    ], 400);
                }

                $pdo->beginTransaction();
                $newPts = $currPts - $points_cost;
                $pdo->prepare("UPDATE pelanggan SET rasa_point = ? WHERE id_pelanggan = ?")
                    ->execute([$newPts, $cust['id_pelanggan']]);

                $pdo->prepare("INSERT INTO voucher (kode, nama, tipe, jenis_diskon, nilai_diskon, min_belanja, owner_phone, aktif) VALUES (?, ?, 'voucher', ?, ?, ?, ?, 1)")
                    ->execute([$voucher_code, $reward_name, $jenis, $nilai, $min_order, $clean_phone]);

                $pdo->prepare("INSERT INTO point_history (id_pelanggan, no_telpon, tipe, poin, keterangan, kode_voucher, dibuat_pada) VALUES (?, ?, 'REDEEM', ?, ?, ?, NOW())")
                    ->execute([$cust['id_pelanggan'], $clean_phone, -$points_cost, "Tukar $reward_name ($voucher_code)", $voucher_code]);
                $pdo->commit();

                send_json([
                    'status' => 'success',
                    'message' => "Berhasil menukar $points_cost Poin menjadi $reward_name!",
                    'points' => $newPts,
                    'voucher' => [
                        'id' => 'V_PTS_' . time(),
                        'code' => $voucher_code,
                        'name' => $reward_name,
                        'tipe' => 'voucher',
                        'hidden' => false,
                        'discPercent' => $jenis === 'PERSEN' ? (int)$nilai : null,
                        'discNominal' => $jenis === 'NOMINAL' ? (int)$nilai : null,
                        'minOrder' => (int)$min_order,
                        'owner_phone' => $clean_phone,
                        'sub' => $min_order > 0 ? ("Min. belanja Rp " . number_format($min_order, 0, ',', '.')) : "Tanpa minimum belanja",
                        'exp' => '31 Des 2026',
                        'aktif' => true
                    ]
                ]);
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            send_json(['status' => 'error', 'message' => 'Gagal menukar poin: ' . $e->getMessage()], 500);
        }
    }

    // Fallback mode tamu / offline
    send_json([
        'status' => 'success',
        'message' => "Berhasil menukar $points_cost Poin menjadi $reward_name!",
        'points' => null,
        'voucher' => [
            'id' => 'V_PTS_' . time(),
            'code' => $voucher_code,
            'name' => $reward_name,
            'tipe' => 'voucher',
            'hidden' => false,
            'discPercent' => $jenis === 'PERSEN' ? (int)$nilai : null,
            'discNominal' => $jenis === 'NOMINAL' ? (int)$nilai : null,
            'minOrder' => (int)$min_order,
            'sub' => $min_order > 0 ? ("Min. belanja Rp " . number_format($min_order, 0, ',', '.')) : "Tanpa minimum belanja",
            'exp' => '31 Des 2026',
            'aktif' => true
        ]
    ]);
}

// 17. GET POINT HISTORY
if ($action === 'get_point_history') {
    $clean_phone = normalize_phone_rr($_GET['phone'] ?? $input['phone'] ?? '');

    if (!$db_connected || $clean_phone === '') {
        send_json(['status' => 'success', 'found' => false, 'history' => []]);
    }

    try {
        ensure_point_history_table($pdo);
        $cStmt = $pdo->prepare("SELECT id_pelanggan, rasa_point, total_xp FROM pelanggan WHERE no_telpon = ? LIMIT 1");
        $cStmt->execute([$clean_phone]);
        $cust = $cStmt->fetch();

        $hStmt = $pdo->prepare("SELECT id, tipe, poin, keterangan, kode_voucher, DATE_FORMAT(dibuat_pada, '%d %b %H:%i') AS waktu FROM point_history WHERE no_telpon = ? ORDER BY id DESC LIMIT 30");
        $hStmt->execute([$clean_phone]);
        $rows = $hStmt->fetchAll();

        $resp = [
            'status' => 'success',
            'found' => (bool)$cust,
            'history' => $rows
        ];
        if ($cust) {
            $resp['points'] = (int)$cust['rasa_point'];
            $resp['exp'] = (int)$cust['total_xp'];
        }
        send_json($resp);
    } catch (Exception $e) {
        send_json(['status' => 'success', 'found' => false, 'history' => []]);
    }
}

// Helper: Pastikan tabel point_rewards (Katalog Voucher Tukar Poin) tersedia
function ensure_point_rewards_table($pdo) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS point_rewards (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(120) NOT NULL,
            poin_dibutuhkan INT UNSIGNED NOT NULL DEFAULT 100,
            jenis_diskon ENUM('NOMINAL','PERSEN') NOT NULL DEFAULT 'NOMINAL',
            nilai_diskon DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 5000,
            min_belanja DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
            deskripsi VARCHAR(255) DEFAULT '',
            badge VARCHAR(40) DEFAULT 'Spesial',
            aktif TINYINT(1) NOT NULL DEFAULT 1,
            dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $cnt = (int)$pdo->query("SELECT COUNT(*) FROM point_rewards")->fetchColumn();
        if ($cnt === 0) {
            $seed = [
                ['Voucher Potongan Rp 5.000', 100, 'NOMINAL', 5000, 15000, 'Min. belanja Rp 15.000', 'Hemat'],
                ['Voucher Potongan Rp 12.000', 200, 'NOMINAL', 12000, 30000, 'Min. belanja Rp 30.000', 'Populer'],
                ['Voucher Diskon 25%', 350, 'PERSEN', 25, 25000, 'Diskon 25% semua menu', 'Spesial'],
                ['Voucher Spesial Rp 25.000', 500, 'NOMINAL', 25000, 30000, 'Setara gratis 1 menu favorit', 'Terbaik']
            ];
            $ins = $pdo->prepare("INSERT INTO point_rewards (nama, poin_dibutuhkan, jenis_diskon, nilai_diskon, min_belanja, deskripsi, badge, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            foreach ($seed as $s) {
                $ins->execute($s);
            }
        }
    } catch (Exception $e) {}
}

// 18. GET POINT REWARDS (Katalog Voucher Tukar Poin)
if ($action === 'get_point_rewards') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'rewards' => []]);
    }
    try {
        ensure_point_rewards_table($pdo);
        $rows = $pdo->query("SELECT id, nama, poin_dibutuhkan, jenis_diskon, nilai_diskon, min_belanja, deskripsi, badge, aktif FROM point_rewards ORDER BY poin_dibutuhkan ASC, id DESC")->fetchAll();
        $list = [];
        foreach ($rows as $r) {
            $list[] = [
                'id' => 'PRDB_' . $r['id'],
                'db_id' => (int)$r['id'],
                'name' => $r['nama'],
                'cost' => (int)$r['poin_dibutuhkan'],
                'jenis_diskon' => strtoupper($r['jenis_diskon']) === 'PERSEN' ? 'PERSEN' : 'NOMINAL',
                'nilai_diskon' => (int)$r['nilai_diskon'],
                'min_order' => (int)$r['min_belanja'],
                'desc' => $r['deskripsi'] ?: ($r['min_belanja'] > 0 ? ('Min. belanja Rp ' . number_format($r['min_belanja'], 0, ',', '.')) : 'Tanpa minimum belanja'),
                'badge' => $r['badge'] ?: 'Spesial',
                'aktif' => ((int)$r['aktif'] === 1)
            ];
        }
        send_json(['status' => 'success', 'rewards' => $list]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// 19. CREATE POINT REWARD (Dari Admin Dashboard)
if ($action === 'create_point_reward') {
    $name = trim($input['name'] ?? '');
    $cost = max(1, (int)($input['cost'] ?? 0));
    $jenis = (strtoupper(trim($input['jenis_diskon'] ?? 'NOMINAL')) === 'PERSEN') ? 'PERSEN' : 'NOMINAL';
    $nilai = (float)($input['nilai_diskon'] ?? 0);
    $minOrder = (float)($input['min_order'] ?? 0);
    $desc = trim($input['desc'] ?? '');
    $badge = trim($input['badge'] ?? 'Spesial');

    if (!$name || $cost <= 0 || $nilai <= 0) {
        send_json(['status' => 'error', 'message' => 'Nama voucher, jumlah poin, dan nilai diskon wajib diisi!'], 400);
    }

    if ($desc === '') {
        $desc = $minOrder > 0 ? ('Min. belanja Rp ' . number_format($minOrder, 0, ',', '.')) : 'Tanpa minimum belanja';
    }

    if ($db_connected) {
        try {
            ensure_point_rewards_table($pdo);
            $stmt = $pdo->prepare("INSERT INTO point_rewards (nama, poin_dibutuhkan, jenis_diskon, nilai_diskon, min_belanja, deskripsi, badge, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$name, $cost, $jenis, $nilai, $minOrder, $desc, $badge ?: 'Spesial']);
            $newId = (int)$pdo->lastInsertId();
            send_json([
                'status' => 'success',
                'message' => "Voucher Poin \"$name\" berhasil ditambahkan!",
                'reward' => [
                    'id' => 'PRDB_' . $newId,
                    'db_id' => $newId,
                    'name' => $name,
                    'cost' => $cost,
                    'jenis_diskon' => $jenis,
                    'nilai_diskon' => (int)$nilai,
                    'min_order' => (int)$minOrder,
                    'desc' => $desc,
                    'badge' => $badge ?: 'Spesial',
                    'aktif' => true
                ]
            ]);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    send_json([
        'status' => 'success',
        'message' => "Voucher Poin \"$name\" ditambahkan (offline)!",
        'reward' => [
            'id' => 'PR_' . time(),
            'name' => $name,
            'cost' => $cost,
            'jenis_diskon' => $jenis,
            'nilai_diskon' => (int)$nilai,
            'min_order' => (int)$minOrder,
            'desc' => $desc,
            'badge' => $badge ?: 'Spesial',
            'aktif' => true
        ]
    ]);
}

// 20. TOGGLE POINT REWARD STATUS
if ($action === 'toggle_point_reward') {
    $dbId = (int)($input['db_id'] ?? 0);
    if ($db_connected && $dbId > 0) {
        try {
            ensure_point_rewards_table($pdo);
            $pdo->prepare("UPDATE point_rewards SET aktif = IF(aktif = 1, 0, 1) WHERE id = ?")->execute([$dbId]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => 'Status Voucher Poin diperbarui!']);
}

// Helper: Ensure subscriptions table exists
function ensure_subscriptions_table($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS customer_subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            no_telpon VARCHAR(30) DEFAULT '',
            package_id VARCHAR(50) NOT NULL,
            package_name VARCHAR(120) NOT NULL,
            badge VARCHAR(40) DEFAULT 'Hemat',
            harga_paket INT NOT NULL DEFAULT 0,
            harga_normal INT NOT NULL DEFAULT 0,
            disc_percent INT NOT NULL DEFAULT 0,
            disc_nominal INT NOT NULL DEFAULT 0,
            free_delivery TINYINT(1) DEFAULT 0,
            kuota_total INT NOT NULL DEFAULT 1,
            kuota_sisa INT NOT NULL DEFAULT 1,
            kuota_unit VARCHAR(30) DEFAULT 'Cup',
            applicable_menus TEXT,
            filter_category VARCHAR(60) DEFAULT '',
            payment_method VARCHAR(50) DEFAULT 'QRIS',
            bought_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            expires_at DATETIME NOT NULL,
            aktif TINYINT(1) DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

// 21. AMBIL PAKET LANGGANAN USER
if ($action === 'get_subscriptions') {
    $phone = normalize_phone_rr($_GET['phone'] ?? $input['phone'] ?? '');
    if ($phone === '') {
        send_json(['status' => 'success', 'subscriptions' => []]);
    }
    if ($db_connected) {
        try {
            ensure_subscriptions_table($pdo);
            $stmt = $pdo->prepare("SELECT * FROM customer_subscriptions WHERE no_telpon = ? ORDER BY bought_at DESC, id DESC");
            $stmt->execute([$phone]);
            $rows = $stmt->fetchAll();
            $subs = [];
            foreach ($rows as $row) {
                $subs[] = [
                    'id' => 'SUB_' . $row['id'],
                    'dbId' => (int)$row['id'],
                    'packageId' => $row['package_id'],
                    'name' => $row['package_name'],
                    'badge' => $row['badge'],
                    'hargaPaket' => (int)$row['harga_paket'],
                    'hargaCoret' => (int)$row['harga_normal'],
                    'discPercent' => (int)$row['disc_percent'],
                    'discNominal' => (int)$row['disc_nominal'],
                    'freeDelivery' => (int)$row['free_delivery'] === 1,
                    'kuotaTotal' => (int)$row['kuota_total'],
                    'kuotaSisa' => (int)$row['kuota_sisa'],
                    'kuotaUnit' => $row['kuota_unit'] ?: 'Cup',
                    'menusText' => $row['applicable_menus'] ?: '',
                    'filterCategory' => $row['filter_category'] ?: '',
                    'paymentMethod' => $row['payment_method'] ?: 'QRIS',
                    'boughtAt' => $row['bought_at'],
                    'expiresAt' => $row['expires_at'],
                    'aktif' => (int)$row['aktif'] === 1
                ];
            }
            send_json(['status' => 'success', 'subscriptions' => $subs]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'subscriptions' => []]);
}

// 22. BELI PAKET LANGGANAN BARU
if ($action === 'buy_subscription') {
    $phone = normalize_phone_rr($input['phone'] ?? '');
    $pkgId = trim($input['packageId'] ?? '');
    $pkgName = trim($input['name'] ?? '');
    $badge = trim($input['badge'] ?? 'Hemat');
    $hargaPaket = (int)($input['hargaPaket'] ?? 0);
    $hargaCoret = (int)($input['hargaCoret'] ?? 0);
    $discPercent = (int)($input['discPercent'] ?? 0);
    $discNominal = (int)($input['discNominal'] ?? 0);
    $freeDelivery = !empty($input['freeDelivery']) ? 1 : 0;
    $kuotaTotal = max(1, (int)($input['kuotaTotal'] ?? 1));
    $kuotaUnit = trim($input['kuotaUnit'] ?? 'Cup');
    $durationDays = max(1, (int)($input['durationDays'] ?? 30));
    $menusText = trim($input['menusText'] ?? '');
    $filterCategory = trim($input['filterCategory'] ?? '');
    $paymentMethod = trim($input['paymentMethod'] ?? 'QRIS');

    if ($pkgId === '' || $pkgName === '') {
        send_json(['status' => 'error', 'message' => 'Data paket langganan tidak lengkap'], 400);
    }

    $boughtAt = date('Y-m-d H:i:s');
    $expiresAt = date('Y-m-d H:i:s', strtotime("+{$durationDays} days"));

    if ($db_connected) {
        try {
            ensure_subscriptions_table($pdo);
            $stmt = $pdo->prepare("
                INSERT INTO customer_subscriptions
                (no_telpon, package_id, package_name, badge, harga_paket, harga_normal, disc_percent, disc_nominal, free_delivery, kuota_total, kuota_sisa, kuota_unit, applicable_menus, filter_category, payment_method, bought_at, expires_at, aktif)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([
                $phone, $pkgId, $pkgName, $badge, $hargaPaket, $hargaCoret,
                $discPercent, $discNominal, $freeDelivery, $kuotaTotal, $kuotaTotal,
                $kuotaUnit, $menusText, $filterCategory, $paymentMethod, $boughtAt, $expiresAt
            ]);
            $newId = (int)$pdo->lastInsertId();
            send_json([
                'status' => 'success',
                'message' => "Paket \"$pkgName\" aktif sampai " . date('d M Y', strtotime($expiresAt)) . "!",
                'subscription' => [
                    'id' => 'SUB_' . $newId,
                    'dbId' => $newId,
                    'packageId' => $pkgId,
                    'name' => $pkgName,
                    'badge' => $badge,
                    'hargaPaket' => $hargaPaket,
                    'hargaCoret' => $hargaCoret,
                    'discPercent' => $discPercent,
                    'discNominal' => $discNominal,
                    'freeDelivery' => $freeDelivery === 1,
                    'kuotaTotal' => $kuotaTotal,
                    'kuotaSisa' => $kuotaTotal,
                    'kuotaUnit' => $kuotaUnit,
                    'menusText' => $menusText,
                    'filterCategory' => $filterCategory,
                    'paymentMethod' => $paymentMethod,
                    'boughtAt' => $boughtAt,
                    'expiresAt' => $expiresAt,
                    'aktif' => true
                ]
            ]);
        } catch (Exception $e) {}
    }

    send_json([
        'status' => 'success',
        'message' => "Paket \"$pkgName\" aktif!",
        'subscription' => [
            'id' => 'SUB_' . time(),
            'dbId' => 0,
            'packageId' => $pkgId,
            'name' => $pkgName,
            'badge' => $badge,
            'hargaPaket' => $hargaPaket,
            'hargaCoret' => $hargaCoret,
            'discPercent' => $discPercent,
            'discNominal' => $discNominal,
            'freeDelivery' => $freeDelivery === 1,
            'kuotaTotal' => $kuotaTotal,
            'kuotaSisa' => $kuotaTotal,
            'kuotaUnit' => $kuotaUnit,
            'menusText' => $menusText,
            'filterCategory' => $filterCategory,
            'paymentMethod' => $paymentMethod,
            'boughtAt' => $boughtAt,
            'expiresAt' => $expiresAt,
            'aktif' => true
        ]
    ]);
}

// 23. GUNAKAN 1 KUOTA PAKET LANGGANAN SAAT CHECKOUT
if ($action === 'use_subscription_quota') {
    $dbId = (int)($input['dbId'] ?? 0);
    if ($db_connected && $dbId > 0) {
        try {
            ensure_subscriptions_table($pdo);
            $pdo->prepare("UPDATE customer_subscriptions SET kuota_sisa = GREATEST(0, kuota_sisa - 1) WHERE id = ?")->execute([$dbId]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => 'Kuota langganan terpakai 1x']);
}

// Helper: Ensure master catalog of membership/subscription packages exists
function ensure_subscription_packages_table($pdo) {
    $exists = (bool)$pdo->query("SHOW TABLES LIKE 'subscription_packages'")->fetchColumn();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS subscription_packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            package_code VARCHAR(50) NOT NULL,
            name VARCHAR(120) NOT NULL,
            badge VARCHAR(40) DEFAULT 'Hemat',
            period_label VARCHAR(30) DEFAULT '/bulan',
            harga_paket INT NOT NULL DEFAULT 0,
            harga_coret INT NOT NULL DEFAULT 0,
            duration_days INT NOT NULL DEFAULT 30,
            kuota_total INT NOT NULL DEFAULT 5,
            kuota_unit VARCHAR(30) DEFAULT 'Cup',
            disc_percent INT NOT NULL DEFAULT 0,
            disc_nominal INT NOT NULL DEFAULT 0,
            free_delivery TINYINT(1) NOT NULL DEFAULT 0,
            benefit_text VARCHAR(255) DEFAULT '',
            menus_text TEXT,
            menu_tags TEXT,
            filter_category VARCHAR(60) DEFAULT 'Teman Rasa',
            aktif TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$exists) {
        $defaults = [
            ['SUB_PASS', 'Ruang Rasa Pass', 'Paling Populer', '/bulan', 29000, 65000, 30, 10, 'Transaksi', 30, 0, 1, 'Diskon 30% semua menu + Gratis Ongkir setiap pesan', 'Semua Menu: Kopi, Non-Kopi, Makanan & Toast', json_encode(['Semua Kopi', 'Non-Kopi', 'Makanan', 'Gratis Ongkir']), 'Teman Rasa'],
            ['SUB_COFFEE5', 'Coffee Pass 5 Cup', 'Terlaris', '/5 cup', 69000, 115000, 30, 5, 'Cup', 0, 20000, 0, 'Potongan Rp 20.000 per cup untuk kopi favorit harianmu', 'Es Duo Rasa, Americano Klasik, Duo Latte & Vanilla Latte', json_encode(['Es Duo Rasa', 'Americano Klasik', 'Duo Latte', 'Vanilla Latte']), 'Teman Rasa'],
            ['SUB_TEA4', 'Segar & Toast Pass 4x', 'Hemat 42%', '/4 paket', 49000, 85000, 30, 4, 'Paket', 35, 0, 0, 'Diskon 35% minuman teh segar & roti panggang pilihan', 'Teh Buah Cerita, Lemon Tea, Peach Tea & Klasik Toast', json_encode(['Teh Buah Cerita', 'Lemon Tea', 'Peach Tea', 'Klasik Toast']), 'Segar Rasa'],
            ['SUB_SULTAN10', 'Sultan Bundle 10 Cup', 'Best Value', '/10 cup', 129000, 230000, 45, 10, 'Cup', 0, 23000, 1, 'Potongan Rp 23.000/cup + Gratis Ongkir berlaku 45 hari', 'Semua Minuman Teman Rasa, Segar Rasa & Tanpa Ragu', json_encode(['Teman Rasa', 'Segar Rasa', 'Tanpa Ragu', 'Gratis Ongkir']), 'Teman Rasa'],
        ];
        $ins = $pdo->prepare("
            INSERT INTO subscription_packages
            (package_code, name, badge, period_label, harga_paket, harga_coret, duration_days, kuota_total, kuota_unit, disc_percent, disc_nominal, free_delivery, benefit_text, menus_text, menu_tags, filter_category, aktif)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        foreach ($defaults as $d) {
            $ins->execute($d);
        }
    }
}

// 24. AMBIL KATALOG PAKET MEMBERSHIP / LANGGANAN
if ($action === 'get_subscription_packages') {
    if (!$db_connected) {
        send_json(['status' => 'success', 'db_connected' => false, 'packages' => []]);
    }
    try {
        ensure_subscription_packages_table($pdo);
        $rows = $pdo->query("SELECT * FROM subscription_packages ORDER BY id ASC")->fetchAll();
        $list = [];
        foreach ($rows as $r) {
            $tags = json_decode($r['menu_tags'] ?? '[]', true);
            if (!is_array($tags)) $tags = [];
            $list[] = [
                'packageId' => $r['package_code'] ?: ('SUBPKG_' . $r['id']),
                'db_id' => (int)$r['id'],
                'name' => $r['name'],
                'badge' => $r['badge'] ?: 'Hemat',
                'periodLabel' => $r['period_label'] ?: '/bulan',
                'hargaPaket' => (int)$r['harga_paket'],
                'hargaCoret' => (int)$r['harga_coret'],
                'durationDays' => (int)$r['duration_days'],
                'kuotaTotal' => (int)$r['kuota_total'],
                'kuotaUnit' => $r['kuota_unit'] ?: 'Cup',
                'discPercent' => (int)$r['disc_percent'],
                'discNominal' => (int)$r['disc_nominal'],
                'freeDelivery' => ((int)$r['free_delivery'] === 1),
                'benefitText' => $r['benefit_text'] ?: '',
                'menusText' => $r['menus_text'] ?: '',
                'menuTags' => $tags,
                'filterCategory' => $r['filter_category'] ?: 'Teman Rasa',
                'aktif' => ((int)$r['aktif'] === 1)
            ];
        }
        send_json(['status' => 'success', 'db_connected' => true, 'packages' => $list]);
    } catch (Exception $e) {
        send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

// 25. TAMBAH PAKET MEMBERSHIP (DARI ADMIN PORTAL)
if ($action === 'create_subscription_package') {
    $name = trim($input['name'] ?? '');
    $badge = trim($input['badge'] ?? 'Membership');
    $periodLabel = trim($input['periodLabel'] ?? '/bulan');
    $hargaPaket = max(1000, (int)($input['hargaPaket'] ?? 0));
    $hargaCoret = max($hargaPaket, (int)($input['hargaCoret'] ?? $hargaPaket));
    $durationDays = max(1, (int)($input['durationDays'] ?? 30));
    $kuotaTotal = max(1, (int)($input['kuotaTotal'] ?? 5));
    $kuotaUnit = trim($input['kuotaUnit'] ?? 'Cup');
    $discPercent = max(0, min(100, (int)($input['discPercent'] ?? 0)));
    $discNominal = max(0, (int)($input['discNominal'] ?? 0));
    $freeDelivery = !empty($input['freeDelivery']) ? 1 : 0;
    $benefitText = trim($input['benefitText'] ?? '');
    $menusText = trim($input['menusText'] ?? 'Semua Menu Pilihan');
    $filterCategory = trim($input['filterCategory'] ?? 'Teman Rasa');
    $tags = $input['menuTags'] ?? [];
    if (!is_array($tags) || count($tags) === 0) {
        $tags = array_values(array_filter(array_map('trim', preg_split('/[,&]+/', $menusText))));
        $tags = array_slice($tags, 0, 5);
    }

    if ($name === '' || $hargaPaket <= 0) {
        send_json(['status' => 'error', 'message' => 'Nama paket dan harga paket wajib diisi!'], 400);
    }
    if ($benefitText === '') {
        $discDesc = $discPercent > 0 ? "Diskon {$discPercent}%" : ($discNominal > 0 ? ('Potongan Rp ' . number_format($discNominal, 0, ',', '.')) : 'Harga spesial member');
        $benefitText = $discDesc . ($freeDelivery ? ' + Gratis Ongkir' : '') . " ({$kuotaTotal} {$kuotaUnit})";
    }

    $pkgCode = 'SUB_' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 6)) . '_' . substr((string)time(), -4);

    if ($db_connected) {
        try {
            ensure_subscription_packages_table($pdo);
            $stmt = $pdo->prepare("
                INSERT INTO subscription_packages
                (package_code, name, badge, period_label, harga_paket, harga_coret, duration_days, kuota_total, kuota_unit, disc_percent, disc_nominal, free_delivery, benefit_text, menus_text, menu_tags, filter_category, aktif)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([
                $pkgCode, $name, $badge ?: 'Membership', $periodLabel ?: '/bulan',
                $hargaPaket, $hargaCoret, $durationDays, $kuotaTotal, $kuotaUnit ?: 'Cup',
                $discPercent, $discNominal, $freeDelivery, $benefitText, $menusText,
                json_encode($tags), $filterCategory ?: 'Teman Rasa'
            ]);
            $newId = (int)$pdo->lastInsertId();
            send_json([
                'status' => 'success',
                'message' => "Paket membership \"$name\" berhasil ditambahkan!",
                'package' => [
                    'packageId' => $pkgCode,
                    'db_id' => $newId,
                    'name' => $name,
                    'badge' => $badge ?: 'Membership',
                    'periodLabel' => $periodLabel ?: '/bulan',
                    'hargaPaket' => $hargaPaket,
                    'hargaCoret' => $hargaCoret,
                    'durationDays' => $durationDays,
                    'kuotaTotal' => $kuotaTotal,
                    'kuotaUnit' => $kuotaUnit ?: 'Cup',
                    'discPercent' => $discPercent,
                    'discNominal' => $discNominal,
                    'freeDelivery' => ($freeDelivery === 1),
                    'benefitText' => $benefitText,
                    'menusText' => $menusText,
                    'menuTags' => $tags,
                    'filterCategory' => $filterCategory ?: 'Teman Rasa',
                    'aktif' => true
                ]
            ]);
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    send_json([
        'status' => 'success',
        'message' => "Paket membership \"$name\" ditambahkan (offline)!",
        'package' => [
            'packageId' => $pkgCode,
            'db_id' => 0,
            'name' => $name,
            'badge' => $badge ?: 'Membership',
            'periodLabel' => $periodLabel ?: '/bulan',
            'hargaPaket' => $hargaPaket,
            'hargaCoret' => $hargaCoret,
            'durationDays' => $durationDays,
            'kuotaTotal' => $kuotaTotal,
            'kuotaUnit' => $kuotaUnit ?: 'Cup',
            'discPercent' => $discPercent,
            'discNominal' => $discNominal,
            'freeDelivery' => ($freeDelivery === 1),
            'benefitText' => $benefitText,
            'menusText' => $menusText,
            'menuTags' => $tags,
            'filterCategory' => $filterCategory ?: 'Teman Rasa',
            'aktif' => true
        ]
    ]);
}

// 26. HAPUS PAKET MEMBERSHIP (DARI ADMIN PORTAL)
if ($action === 'delete_subscription_package') {
    $dbId = (int)($input['db_id'] ?? 0);
    $packageId = trim($input['packageId'] ?? '');
    if ($db_connected) {
        try {
            ensure_subscription_packages_table($pdo);
            if ($dbId > 0) {
                $pdo->prepare("DELETE FROM subscription_packages WHERE id = ?")->execute([$dbId]);
            } elseif ($packageId !== '') {
                $pdo->prepare("DELETE FROM subscription_packages WHERE package_code = ?")->execute([$packageId]);
            }
        } catch (Exception $e) {
            send_json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    send_json(['status' => 'success', 'message' => 'Paket membership berhasil dihapus!']);
}

// 27. TOGGLE STATUS PAKET MEMBERSHIP
if ($action === 'toggle_subscription_package') {
    $dbId = (int)($input['db_id'] ?? 0);
    if ($db_connected && $dbId > 0) {
        try {
            ensure_subscription_packages_table($pdo);
            $pdo->prepare("UPDATE subscription_packages SET aktif = IF(aktif = 1, 0, 1) WHERE id = ?")->execute([$dbId]);
        } catch (Exception $e) {}
    }
    send_json(['status' => 'success', 'message' => 'Status paket membership diperbarui!']);
}

// Default response
send_json(['status' => 'error', 'message' => 'Action tidak dikenali'], 400);
?>
