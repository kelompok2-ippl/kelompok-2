<?php
// Mode halaman terpisah: 'customer' (index.php) atau 'admin' (admin.php)
$app_mode = (defined('RUANG_RASA_APP_MODE') && RUANG_RASA_APP_MODE === 'admin') ? 'admin' : 'customer';

// Deteksi URL akses HP: gunakan domain live jika di hosting (InfinityFree), atau IP Wi-Fi jika di XAMPP lokal
$http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['SERVER_PORT'] ?? '') == '443');
$scheme = $is_https ? 'https' : 'http';
$base_path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/ruang_rasa/')), '/') . '/';
$host_no_port = strtolower(explode(':', $http_host)[0]);

if ($host_no_port !== 'localhost' && $host_no_port !== '127.0.0.1') {
    $phone_url = $scheme . '://' . $http_host . $base_path;
} else {
    $wifi_ip = '10.130.0.112';
    if (function_exists('shell_exec') && stripos(PHP_OS, 'WIN') === 0) {
        $ip_out = @shell_exec('ipconfig');
        if ($ip_out && preg_match('/Wireless LAN adapter Wi-Fi:[\s\S]*?IPv4 Address[\. ]+: ([0-9\.]+)/i', $ip_out, $m)) {
            $wifi_ip = trim($m[1]);
        }
    }
    $phone_url = "http://" . $wifi_ip . $base_path;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
  <title><?= $app_mode === 'admin' ? 'Ruang Rasa - Portal Admin & Kasir POS' : 'Ruang Rasa - Mobile Coffee Ordering App' ?></title>

    <!-- PWA & Mobile Native App Metas -->
  <link rel="manifest" href="manifest.json" />
  <meta name="mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <meta name="apple-mobile-web-app-title" content="Ruang Rasa" />
  <meta name="theme-color" content="#E1B358" />
  <meta name="format-detection" content="telephone=no" />
  <link rel="apple-touch-icon" href="icon-192.png" />
  <link rel="icon" type="image/png" sizes="192x192" href="icon-192.png" />

  <!-- Google Fonts: Plus Jakarta Sans & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,700;1,800;1,900&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              gold: '#E1B358',
              goldLight: '#F5D68E',
              goldDark: '#C89333',
              caramel: '#B87B28',
              mint: '#6FE6B7',
              mintSoft: '#A8F0D1',
              mintDark: '#10B981',
              mintPill: '#86EFAC',
              bgBeige: '#FBF4E6',
              cardBeige: '#F8DE9A',
              cardCream: '#FDF7EB',
              dark: '#1C1917',
              espresso: '#2B1810',
              inputBg: '#E9ECEF',
              sidebarBg: '#DCDCDC'
            }
          },
          fontFamily: {
            jakarta: ['"Plus Jakarta Sans"', 'sans-serif'],
            poppins: ['"Poppins"', 'sans-serif']
          },
          boxShadow: {
            'phone': '0 25px 65px -15px rgba(0, 0, 0, 0.5), 0 0 0 10px #1e1e24, 0 0 0 12px #2e2e38',
            'mint-glow': '0 8px 25px -4px rgba(111, 230, 183, 0.65)',
            'card': '0 4px 14px rgba(0, 0, 0, 0.06)'
          }
        }
      }
    };
  </script>

  <!-- React 18, ReactDOM 18, Babel Standalone & Canvas Confetti -->
  <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
  <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
  <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

  <style>
    /* Custom Scrollbar for App */
    ::-webkit-scrollbar {
      width: 4px;
      height: 4px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: rgba(225, 179, 88, 0.35);
      border-radius: 4px;
    }
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* Fine particle dust animation */
    .particle-dust {
      background-image: 
        radial-gradient(circle at 18% 22%, rgba(255, 255, 255, 0.95) 1.5px, transparent 2px),
        radial-gradient(circle at 78% 18%, rgba(168, 240, 209, 0.85) 1.5px, transparent 2.5px),
        radial-gradient(circle at 48% 38%, rgba(255, 255, 255, 0.8) 1.2px, transparent 2px),
        radial-gradient(circle at 88% 42%, rgba(255, 255, 255, 0.9) 1.8px, transparent 2px),
        radial-gradient(circle at 28% 12%, rgba(168, 240, 209, 0.9) 2px, transparent 2.5px),
        radial-gradient(circle at 62% 28%, rgba(255, 255, 255, 0.7) 1.2px, transparent 2px);
      background-size: 100% 100%;
    }

    button:active, .clickable:active {
      transform: scale(0.97);
      transition: transform 0.08s ease-out;
    }

    /* iPhone 13 Mini Frame Styling */
    .iphone-frame {
      width: 375px;
      height: 812px;
      max-height: 94vh;
      border-radius: 48px;
      position: relative;
      background: #FFFFFF;
      box-shadow: 
        0 0 0 2px #3c3c43,
        0 0 0 10px #1e1e24,
        0 25px 65px -12px rgba(0, 0, 0, 0.55),
        0 0 30px rgba(225, 179, 88, 0.2);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    /* Native Mobile App Experience & PWA */
    html, body {
      touch-action: manipulation;
      -webkit-tap-highlight-color: transparent;
      overscroll-behavior-y: contain;
    }

    @media (max-width: 640px) {
      html, body {
        background: #FFFFFF !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100vw !important;
        min-height: 100dvh !important;
        height: 100dvh !important;
        overflow-x: hidden !important;
      }
      #root {
        width: 100vw !important;
        min-height: 100dvh !important;
        height: 100dvh !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 0 !important;
      }
      .desktop-controls {
        display: none !important;
      }
      .desktop-wrapper {
        padding: 0 !important;
        margin: 0 !important;
        width: 100vw !important;
        height: 100dvh !important;
        min-height: 100dvh !important;
      }
      .iphone-frame {
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100dvh !important;
        max-height: 100dvh !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border: none !important;
        padding-top: env(safe-area-inset-top, 0px) !important;
        padding-bottom: env(safe-area-inset-bottom, 0px) !important;
      }
      .iphone-notch {
        display: none !important;
      }
      .iphone-status-bar,
      .iphone-home-indicator {
        display: none !important; /* Hide fake 9:41 bar & fake home indicator on real mobile screens */
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-stone-900 via-neutral-900 to-stone-950 font-poppins text-stone-900 min-h-screen antialiased flex flex-col items-center justify-center p-2 sm:p-4 select-none">

  <!-- Global Server URL & Service Worker Registration -->
  <script>
    window.RUANG_RASA_APP_MODE = <?= json_encode($app_mode) ?>;
    window.SERVER_HP_URL = <?= json_encode($phone_url) ?>;
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('sw.js').catch(() => {});
      });
    }
  </script>

  <!-- React Root Container -->
  <div id="root" class="w-full flex flex-col items-center justify-center">
    <div id="app-loading" class="flex flex-col items-center justify-center min-h-[500px] text-center p-6 select-none">
      <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#E1B358] to-[#F5D68E] flex items-center justify-center text-3xl shadow-xl mb-3 animate-pulse">☕</div>
      <h2 class="text-lg font-extrabold text-white tracking-wide">Ruang Rasa</h2>
      <p class="text-xs text-stone-400 mt-1">Memuat Antarmuka Aplikasi...</p>
    </div>
  </div>

  <!-- Main React Script -->
  <script type="text/babel">
    const { useState, useEffect, useMemo, useRef } = React;

    // Bersihkan storage demo lama & pisahkan cache localStorage per akun pelanggan
    const RESET_KEY = 'ruang_rasa_scratch_v2';
    if (!localStorage.getItem(RESET_KEY)) {
      try {
        localStorage.removeItem('ruang_rasa_customer_reviews');
        localStorage.removeItem('ruang_rasa_menu_ratings');
        localStorage.removeItem('ruang_rasa_rated_orders');
        localStorage.removeItem('ruang_rasa_used_vouchers');
        localStorage.removeItem('ruang_rasa_deleted_orders');
        localStorage.removeItem('ruang_rasa_users');
        localStorage.setItem(RESET_KEY, 'true');
      } catch(e){}
    }
    const SCOPED_KEY = 'ruang_rasa_user_scoped_v1';
    if (!localStorage.getItem(SCOPED_KEY)) {
      try {
        localStorage.removeItem('ruang_rasa_rated_orders');
        localStorage.removeItem('ruang_rasa_used_vouchers');
        localStorage.removeItem('ruang_rasa_deleted_orders');
        localStorage.removeItem('ruang_rasa_point_history');
        localStorage.removeItem('ruang_rasa_redeemed_vouchers');
        localStorage.removeItem('ruang_rasa_subscriptions');
        localStorage.removeItem('ruang_rasa_ewallet_balances');
        localStorage.setItem(SCOPED_KEY, 'true');
      } catch(e){}
    }

    const DEFAULT_EWALLET_BALANCES = { DANA: 250000, GoPay: 300000, OVO: 200000, ShopeePay: 180000, QRIS: 500000 };
    const normalizePhone = (raw) => {
      let p = String(raw || '').replace(/[\s\-]/g, '');
      if (p.startsWith('+62')) p = '0' + p.slice(3);
      else if (p.startsWith('62')) p = '0' + p.slice(2);
      return p;
    };
    const userStorageKey = (base, phone) => {
      const p = normalizePhone(phone);
      return p ? `${base}_${p}` : `${base}_guest`;
    };
    const readUserStorage = (base, phone, fallback) => {
      try {
        const s = localStorage.getItem(userStorageKey(base, phone));
        return s ? JSON.parse(s) : fallback;
      } catch { return fallback; }
    };
    const writeUserStorage = (base, phone, val) => {
      try { localStorage.setItem(userStorageKey(base, phone), JSON.stringify(val)); } catch {}
    };

    // --- ASSETS GAMBAR ---
    const IMAGES = {
      vanillaLatte: 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=500&q=80',
      chocoCrunchy: 'https://images.unsplash.com/photo-1584776296944-ab6fb57b0bdd?auto=format&fit=crop&w=500&q=80',
      comboHero: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=500&q=80',
      espressoBanner: 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80',
      coffeeBeansHeap: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=800&q=80',
      promoKopiSusu: 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&q=80',
      promoOffer30: 'banner_offer30.png'
    };

    function normalizeMenuImageUrl(rawUrl) {
      let val = String(rawUrl || '').trim().replace(/^[\x22\x27]+|[\x22\x27]+$/g, '');
      if (!val) return '';
      if (val.includes('imgurl=')) {
        try {
          const parsed = new URL(val);
          const extracted = parsed.searchParams.get('imgurl');
          if (extracted) val = extracted;
        } catch (e) {}
      }
      return val;
    }

    // --- DATA MENU 8 KATEGORI ---
    const MENU_DATABASE = {
      'Combo Hemat': [
        { id: 'cb1', nama: 'Combo 1', harga: 40000, gambar: IMAGES.chocoCrunchy, isCombo: true, rating: null, terjual: 0 },
        { id: 'cb2', nama: 'Combo 2', harga: 60000, gambar: IMAGES.vanillaLatte, isCombo: true, rating: null, terjual: 0 },
        { id: 'cb3', nama: 'Combo 3', harga: 50000, gambar: IMAGES.comboHero, isCombo: true, rating: null, terjual: 0 },
        { id: 'cb4', nama: 'Combo 4', harga: 50000, gambar: IMAGES.vanillaLatte, isCombo: true, rating: null, terjual: 0 }
      ],
      'Teman Rasa': [
        { id: 'tr1', nama: 'Es Duo Rasa', harga: 17000, gambar: 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tr2', nama: 'Teh Buah Cerita', harga: 15000, gambar: 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tr3', nama: 'Duo Latte', harga: 18000, hargaCoret: 24000, gambar: 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tr4', nama: 'Americano Klasik', harga: 15000, hargaCoret: 18000, gambar: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tr5', nama: 'Vanilla Latte', harga: 23000, gambar: IMAGES.vanillaLatte, rating: null, terjual: 0 }
      ],
      'Rasa Utama': [
        { id: 'ru1', nama: 'Ayam Geprek', harga: 24000, gambar: 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'ru2', nama: 'Rice Bowl Ayam', harga: 24000, gambar: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'ru3', nama: 'Nasi Goreng', harga: 20000, gambar: 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'ru4', nama: 'Mie Goreng', harga: 22000, gambar: 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'ru5', nama: 'Beef Teriyaki', harga: 34000, gambar: 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'ru6', nama: 'Ayam Bakar', harga: 28000, gambar: 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 }
      ],
      'Tanpa Ragu': [
        { id: 'tp1', nama: 'Milo Dinosaurus', harga: 23000, gambar: 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tp2', nama: 'Fresh Lemonade', harga: 18000, gambar: 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tp3', nama: 'Avocado Milk', harga: 24000, gambar: 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tp4', nama: 'Thai Tea', harga: 22000, gambar: 'https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tp5', nama: 'Hazelnut Choco', harga: 25000, gambar: 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'tp6', nama: 'Susu Coklat', harga: 22000, gambar: 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 }
      ],
      'Segar Rasa': [
        { id: 'sr1', nama: 'Lemon Tea', harga: 14000, gambar: 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'sr2', nama: 'Peach Tea', harga: 18000, gambar: 'https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'sr3', nama: 'Lychee Tea', harga: 18000, gambar: 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 }
      ],
      'Ruang Gigit': [
        { id: 'rg1', nama: 'Klasik Toast', harga: 14000, hargaCoret: 18000, gambar: IMAGES.chocoCrunchy, rating: null, terjual: 0 },
        { id: 'rg2', nama: 'Omelate', harga: 25000, hargaCoret: 28000, gambar: 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rg3', nama: 'Crispy Chiken', harga: 32000, gambar: 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rg4', nama: 'Smoked Beef', harga: 35000, gambar: 'https://images.unsplash.com/photo-1509722747041-616f39b57569?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rg5', nama: 'Choco Crunchy', harga: 13000, gambar: IMAGES.chocoCrunchy, rating: null, terjual: 0 },
        { id: 'rg6', nama: 'Choco Cheese', harga: 13000, gambar: IMAGES.comboHero, rating: null, terjual: 0 }
      ],
      'Kunyah Rasa': [
        { id: 'kr1', nama: 'Tahu Walik', harga: 18000, gambar: 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'kr2', nama: 'Cireng', harga: 20000, gambar: 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'kr3', nama: 'French Fries', harga: 18000, gambar: 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'kr4', nama: 'Chiken Nugget', harga: 25000, gambar: 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 }
      ],
      'Rasa Lebih': [
        { id: 'rl1', nama: 'Duo Rasa 1L', harga: 100000, gambar: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rl2', nama: 'Kopi Coklat 1L', harga: 80000, gambar: 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rl3', nama: 'Americano 1L', harga: 65000, gambar: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rl4', nama: 'Cafe Latte 1L', harga: 90000, gambar: 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rl5', nama: 'Hazelnut Latte', harga: 100000, gambar: 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 },
        { id: 'rl6', nama: 'Iced Americano', harga: 16000, gambar: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80', rating: null, terjual: 0 }
      ]
    };

    const SEARCH_SUGGESTIONS = [
      'Americano', 'Iced Americano', 'Americano 1L', 'Avocado Milk', 'Ayam Bakar', 'Ayam Geprek',
      'Cafe Latte 1L', 'Chiken Nugget', 'Choco Cheese', 'Choco Crunchy', 'Cireng', 'Crispy Chiken',
      'Duo Latte', 'Es Duo Rasa', 'Klasik Toast', 'Milo Dinosaurus', 'Vanilla Latte'
    ];

    // METODE PEMBAYARAN
    const PAYMENT_METHODS = [
      { id: 'QRIS', nama: 'QRIS', sub: 'GoPay, OVO, Dana, BCA dll.', icon: '📱', badge: 'Instan Bebas Biaya' },
      { id: 'GOPAY', nama: 'GoPay', sub: 'Saldo: Rp 84.500', icon: '🟢', badge: 'Terhubung' },
      { id: 'OVO', nama: 'OVO Cash', sub: 'Saldo: Rp 45.000', icon: '🟣', badge: 'Terhubung' },
      { id: 'DANA', nama: 'DANA Wallet', sub: 'Saldo: Rp 120.000', icon: '🔵', badge: 'Terhubung' },
      { id: 'BCA_VA', nama: 'BCA Virtual Account', sub: 'Transfer m-BCA / ATM', icon: '🏦', badge: 'Cek Otomatis' },
      { id: 'CASH', nama: 'Tunai di Kasir', sub: 'Bayar saat ambil pesanan', icon: '💵', badge: 'Kasir Counter' }
    ];

    const formatRp = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

    
    // --- DATA INISIAL ADMIN & KASIR ---
    const INITIAL_ORDERS = []; // Dimulai dari kondisi KOSONG untuk demo simulasi dari awal

    const INITIAL_TABLES = [
      { id: 'T01', no: 'Meja 01', kapasitas: 2, status: 'TERSEDIA' },
      { id: 'T02', no: 'Meja 02', kapasitas: 4, status: 'TERSEDIA' },
      { id: 'T03', no: 'Meja 03', kapasitas: 2, status: 'TERSEDIA' },
      { id: 'T04', no: 'Meja 04', kapasitas: 4, status: 'TERSEDIA' },
      { id: 'T05', no: 'Meja 05', kapasitas: 6, status: 'TERSEDIA' },
      { id: 'T06', no: 'Meja 06', kapasitas: 2, status: 'TERSEDIA' },
      { id: 'T07', no: 'Meja 07', kapasitas: 4, status: 'TERSEDIA' },
      { id: 'T08', no: 'Meja 08', kapasitas: 8, status: 'TERSEDIA' }
    ];

    const INITIAL_VOUCHERS = [
      { id: 'V01', code: 'RASA20', name: 'Diskon 20% Pelanggan Setia', tipe: 'voucher', hidden: false, discPercent: 20, minOrder: 20000, sub: 'Min. belanja Rp 20.000', exp: '31 Des 2026', aktif: true },
      { id: 'V02', code: 'NEW50', name: 'Promo Spesial 50% (Kode Rahasia)', tipe: 'promo', hidden: true, discPercent: 50, minOrder: 0, sub: 'Tanpa minimum belanja', exp: '31 Des 2026', aktif: true },
      { id: 'V03', code: 'HEMAT20K', name: 'Potongan Rp 20.000', tipe: 'voucher', hidden: false, discNominal: 20000, minOrder: 50000, sub: 'Min. belanja Rp 50.000', exp: '31 Des 2026', aktif: true },
      { id: 'V04', code: 'DISKON10', name: 'Diskon 10% Treats Everyday', tipe: 'voucher', hidden: false, discPercent: 10, minOrder: 25000, sub: 'Min. belanja Rp 25.000', exp: '28 Feb 2027', aktif: true },
      { id: 'V05', code: 'HEMAT5000', name: 'Potongan Rp 5.000', tipe: 'voucher', hidden: false, discNominal: 5000, minOrder: 20000, sub: 'Min. belanja Rp 20.000', exp: '15 Jan 2027', aktif: true },
      { id: 'V06', code: 'DUORASA', name: 'Promo Rahasia Duo Rasa Rp 5.000', tipe: 'promo', hidden: true, discNominal: 5000, minOrder: 20000, sub: 'Khusus varian Duo Rasa', exp: '31 Des 2026', aktif: true }
    ];

    const INITIAL_POINT_REWARDS = [
      { id: 'PR_5K', name: 'Voucher Potongan Rp 5.000', cost: 100, jenis_diskon: 'NOMINAL', nilai_diskon: 5000, min_order: 15000, desc: 'Min. belanja Rp 15.000', badge: 'Hemat', aktif: true },
      { id: 'PR_12K', name: 'Voucher Potongan Rp 12.000', cost: 200, jenis_diskon: 'NOMINAL', nilai_diskon: 12000, min_order: 30000, desc: 'Min. belanja Rp 30.000', badge: 'Populer', aktif: true },
      { id: 'PR_25P', name: 'Voucher Diskon 25%', cost: 350, jenis_diskon: 'PERSEN', nilai_diskon: 25, min_order: 25000, desc: 'Diskon 25% semua menu', badge: 'Spesial', aktif: true },
      { id: 'PR_25K', name: 'Voucher Spesial Rp 25.000', cost: 500, jenis_diskon: 'NOMINAL', nilai_diskon: 25000, min_order: 30000, desc: 'Setara gratis 1 menu favorit', badge: 'Terbaik', aktif: true }
    ];

    const INITIAL_SUBSCRIPTION_PACKAGES = [
      {
        packageId: 'SUB_PASS',
        name: 'Ruang Rasa Pass',
        badge: 'Paling Populer',
        periodLabel: '/bulan',
        hargaPaket: 29000,
        hargaCoret: 65000,
        durationDays: 30,
        kuotaTotal: 10,
        kuotaUnit: 'Transaksi',
        discPercent: 30,
        discNominal: 0,
        freeDelivery: true,
        benefitText: 'Diskon 30% semua menu + Gratis Ongkir setiap pesan',
        menusText: 'Semua Menu: Kopi, Non-Kopi, Makanan & Toast',
        menuTags: ['Semua Kopi', 'Non-Kopi', 'Makanan', 'Gratis Ongkir'],
        filterCategory: 'Teman Rasa'
      },
      {
        packageId: 'SUB_COFFEE5',
        name: 'Coffee Pass 5 Cup',
        badge: 'Terlaris',
        periodLabel: '/5 cup',
        hargaPaket: 69000,
        hargaCoret: 115000,
        durationDays: 30,
        kuotaTotal: 5,
        kuotaUnit: 'Cup',
        discPercent: 0,
        discNominal: 20000,
        freeDelivery: false,
        benefitText: 'Potongan Rp 20.000 per cup untuk kopi favorit harianmu',
        menusText: 'Es Duo Rasa, Americano Klasik, Duo Latte & Vanilla Latte',
        menuTags: ['Es Duo Rasa', 'Americano Klasik', 'Duo Latte', 'Vanilla Latte'],
        filterCategory: 'Teman Rasa'
      },
      {
        packageId: 'SUB_TEA4',
        name: 'Segar & Toast Pass 4x',
        badge: 'Hemat 42%',
        periodLabel: '/4 paket',
        hargaPaket: 49000,
        hargaCoret: 85000,
        durationDays: 30,
        kuotaTotal: 4,
        kuotaUnit: 'Paket',
        discPercent: 35,
        discNominal: 0,
        freeDelivery: false,
        benefitText: 'Diskon 35% minuman teh segar & roti panggang pilihan',
        menusText: 'Teh Buah Cerita, Lemon Tea, Peach Tea & Klasik Toast',
        menuTags: ['Teh Buah Cerita', 'Lemon Tea', 'Peach Tea', 'Klasik Toast'],
        filterCategory: 'Segar Rasa'
      },
      {
        packageId: 'SUB_SULTAN10',
        name: 'Sultan Bundle 10 Cup',
        badge: 'Best Value',
        periodLabel: '/10 cup',
        hargaPaket: 129000,
        hargaCoret: 230000,
        durationDays: 45,
        kuotaTotal: 10,
        kuotaUnit: 'Cup',
        discPercent: 0,
        discNominal: 23000,
        freeDelivery: true,
        benefitText: 'Potongan Rp 23.000/cup + Gratis Ongkir berlaku 45 hari',
        menusText: 'Semua Minuman Teman Rasa, Segar Rasa & Tanpa Ragu',
        menuTags: ['Teman Rasa', 'Segar Rasa', 'Tanpa Ragu', 'Gratis Ongkir'],
        filterCategory: 'Teman Rasa'
      }
    ];

    
    // ==============================================================
    // MODAL CETAK STRUK KASIR (Thermal Receipt)
    // ==============================================================
    function ThermalReceiptModal({ order, onClose }) {
      if (!order) return null;

      return (
        <div className="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4 animate-fadeIn select-none">
          <div className="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-stone-200 text-stone-900 font-mono text-xs flex flex-col">
            
            {/* Receipt Paper Area */}
            <div id="thermal-receipt" className="bg-[#FAF9F6] p-4 rounded-xl border border-dashed border-stone-400 space-y-3">
              <div className="text-center">
                <h3 className="font-extrabold text-base tracking-wider text-black">RUANG RASA</h3>
                <p className="text-[10px] text-stone-600">Coffee & Eatery Shop</p>
                <p className="text-[9px] text-stone-500">Jl. Overste Isdiman No. 42, Purwokerto</p>
                <p className="text-[9px] text-stone-500">Telp: 0856-4500-6080</p>
              </div>

              <div className="border-t border-b border-dashed border-stone-400 py-1.5 space-y-0.5 text-[10px]">
                <div className="flex justify-between"><span>No. Struk</span><span className="font-bold">{order.id}</span></div>
                <div className="flex justify-between"><span>Tanggal</span><span>{new Date().toLocaleDateString('id-ID')} {order.tanggal}</span></div>
                <div className="flex justify-between"><span>Kasir</span><span>Budi (KAS-01)</span></div>
                <div className="flex justify-between"><span>Pelanggan</span><span>{order.pelanggan || 'Nabila'}</span></div>
                <div className="flex justify-between"><span>Layanan</span><span className="font-bold">{order.moda?.toUpperCase()} ({order.tujuan})</span></div>
              </div>

              {/* Items */}
              <div className="space-y-1.5 text-[10px]">
                {(order.items || []).map((it, idx) => (
                  <div key={idx} className="space-y-0.5">
                    <div className="flex justify-between font-bold">
                      <span>{it.qty}x {it.nama}</span>
                      <span>{formatRp((it.hargaSatuan || 25000) * it.qty)}</span>
                    </div>
                    {it.sub && <div className="text-[8px] text-stone-500 pl-3">↳ {it.sub}</div>}
                  </div>
                ))}
              </div>

              {/* Subtotal & Total */}
              <div className="border-t border-dashed border-stone-400 pt-1.5 space-y-1 text-[10px]">
                <div className="flex justify-between"><span>Subtotal</span><span>{formatRp(order.subtotal || order.total)}</span></div>
                {order.diskon > 0 && (
                  <div className="flex justify-between text-emerald-700 font-bold"><span>Diskon Voucher ({order.voucher || 'Promo'})</span><span>-{formatRp(order.diskon)}</span></div>
                )}
                <div className="flex justify-between"><span>Pajak Resto (0%)</span><span>Rp0</span></div>
                <div className="flex justify-between"><span>Biaya Layanan</span><span>Rp0</span></div>
                <div className="flex justify-between font-extrabold text-xs pt-1 border-t border-stone-300">
                  <span>TOTAL</span>
                  <span>{formatRp(order.total)}</span>
                </div>
                <div className="flex justify-between pt-0.5 text-[10px]">
                  <span>Metode Bayar</span>
                  <span className="font-bold">{order.metodeBayar || 'QRIS'}</span>
                </div>
                <div className="flex justify-between text-[10px]">
                  <span>Status Bayar</span>
                  <span className="font-bold text-emerald-700">{order.statusBayar || 'LUNAS (Terverifikasi)'}</span>
                </div>
              </div>

              <div className="text-center pt-2 border-t border-dashed border-stone-400 text-[9px] text-stone-600 space-y-0.5">
                <p className="font-bold">Terima kasih atas kunjungan Anda!</p>
                <p>Nikmati setiap detik penuh rasa di Ruang Rasa</p>
                <p className="text-[8px] text-stone-500 pt-1">Wi-Fi: RuangRasa_Guest (Pass: rasaenak123)</p>
              </div>
            </div>

            {/* Buttons */}
            <div className="flex gap-2 mt-4">
              <button 
                onClick={() => window.print()} 
                className="flex-1 bg-brand-gold hover:bg-brand-goldDark text-stone-900 font-bold py-2.5 rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-md"
              >
                <span>🖨️ Cetak ke Printer</span>
              </button>
              <button 
                onClick={onClose} 
                className="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 text-stone-800 font-bold rounded-xl text-xs"
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      );
    }

    // ==============================================================
    // LAYAR LOGIN ADMIN & KASIR (DATABASE TABLE: `admin` / `kasir`)
    // ==============================================================
    function AdminLoginScreen({ onSuccess, onBackCustomer, showToast }) {
      const [username, setUsername] = useState('');
      const [password, setPassword] = useState('');
      const [showPass, setShowPass] = useState(false);
      const [error, setError] = useState('');
      const [loading, setLoading] = useState(false);

      const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        const u = username.trim();
        const p = password.trim();
        if (!u || !p) {
          setError('Username dan password admin wajib diisi!');
          return;
        }
        if (window.location.protocol === 'file:') {
          setError('File dibuka langsung dari folder (file://). Salin folder ruang_rasa ke C:\\xampp\\htdocs\\, aktifkan Apache & MySQL di XAMPP, lalu buka http://localhost/ruang_rasa/');
          return;
        }
        setLoading(true);
        try {
          const res = await fetch('api.php?action=login_admin', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username: u, password: p })
          });
          const rawText = await res.text();
          if (res.status === 404) {
            setError('File api.php tidak ditemukan (HTTP 404). Pastikan folder ruang_rasa berada di C:\\xampp\\htdocs\\ruang_rasa\\ dan buka lewat http://localhost/ruang_rasa/ (bukan membuka index.html di luar folder).');
            return;
          }
          const phpOpenTag = '<' + '?php';
          if (rawText.trim().startsWith(phpOpenTag) || rawText.includes(phpOpenTag)) {
            setError('Server tidak menjalankan PHP (seperti Live Server / file HTML). Jalankan Apache & MySQL di XAMPP lalu akses lewat http://localhost/ruang_rasa/');
            return;
          }
          let data = null;
          try {
            data = JSON.parse(rawText);
          } catch (parseErr) {
            const detail = rawText.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 140);
            setError(`Response API tidak valid (HTTP ${res.status} | Path: ${window.location.pathname}). Detail: ${detail || '(response kosong)'}`);
            return;
          }
          if (data && data.status === 'success' && data.admin) {
            if (showToast) showToast(`Selamat datang, ${data.admin.nama}!`);
            onSuccess(data.admin);
          } else {
            setError((data && data.message) || 'Username atau password salah!');
          }
        } catch (err) {
          setError('Gagal terhubung ke server API (' + (err && err.message ? err.message : 'Network error') + '). Pastikan XAMPP Apache aktif dan dibuka lewat http://localhost/ruang_rasa/.');
        } finally {
          setLoading(false);
        }
      };

      return (
        <div className="w-full max-w-md bg-stone-900 text-stone-100 rounded-3xl shadow-2xl border border-stone-800 p-7 my-6 animate-fadeIn font-jakarta">
          <div className="flex flex-col items-center text-center mb-6">
            <div className="w-14 h-14 rounded-2xl bg-gradient-to-tr from-brand-gold to-brand-goldLight flex items-center justify-center text-2xl shadow-lg text-stone-900 mb-3">
              🔐
            </div>
            <span className="text-[10px] font-bold uppercase tracking-widest bg-brand-gold/15 text-brand-goldLight border border-brand-gold/30 px-3 py-0.5 rounded-full mb-2">
              Portal Admin &amp; Kasir POS
            </span>
            <h2 className="text-xl font-extrabold text-white">Login Admin Ruang Rasa</h2>
            <p className="text-xs text-stone-400 mt-1">
              Masuk menggunakan akun admin atau kasir yang terdaftar di database.
            </p>
          </div>

          {error && (
            <div className="mb-4 bg-rose-500/10 border border-rose-500/30 text-rose-300 px-3.5 py-2.5 rounded-xl text-xs font-medium flex items-start gap-2">
              <span>⚠️</span>
              <span>{error}</span>
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label className="text-xs font-bold text-stone-300 block mb-1.5">Username Admin / Kasir</label>
              <input
                type="text"
                value={username}
                onChange={(e) => { setUsername(e.target.value); setError(''); }}
                placeholder="Contoh: admin01"
                autoComplete="username"
                className="w-full bg-stone-950 border border-stone-700 rounded-xl px-4 py-3 text-xs text-white font-medium outline-none focus:border-brand-gold"
              />
            </div>

            <div>
              <label className="text-xs font-bold text-stone-300 block mb-1.5">Password</label>
              <div className="relative">
                <input
                  type={showPass ? 'text' : 'password'}
                  value={password}
                  onChange={(e) => { setPassword(e.target.value); setError(''); }}
                  placeholder="Masukkan password admin"
                  autoComplete="current-password"
                  className="w-full bg-stone-950 border border-stone-700 rounded-xl px-4 py-3 pr-10 text-xs text-white font-medium outline-none focus:border-brand-gold"
                />
                <button
                  type="button"
                  onClick={() => setShowPass(!showPass)}
                  className="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-white text-sm"
                >
                  {showPass ? '🙈' : '👁️'}
                </button>
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="w-full bg-gradient-to-r from-brand-gold to-amber-500 hover:brightness-105 text-stone-950 font-extrabold py-3 rounded-xl text-xs shadow-lg transition flex items-center justify-center gap-2"
            >
              <span>{loading ? 'Memverifikasi Akun...' : '🔓 Masuk ke Portal Admin'}</span>
            </button>
          </form>

          <div className="mt-5 pt-4 border-t border-stone-800 flex items-center justify-center text-center">
            <span className="text-[11px] font-medium text-stone-500">
              Portal Khusus Admin &amp; Kasir • Ruang Rasa POS
            </span>
          </div>
        </div>
      );
    }

    // ==============================================================
    // PORTAL ADMIN & KASIR RUANG RASA (BACK-OFFICE & POS)
    // ==============================================================
    function AdminPortal({ 
      orders, 
      setOrders, 
      menuData, 
      setMenuData, 
      tables, 
      setTables, 
      voucherList, 
      setVoucherList, 
      pointRewards,
      setPointRewards,
      subscriptionPackages,
      setSubscriptionPackages,
      onSwitchCustomer, 
      showToast, 
      onPrintReceipt,
      isTableOccupied,
      adminSession,
      onLogoutAdmin
    }) {
      const [adminTab, setAdminTab] = useState('dashboard');
      const [orderFilter, setOrderFilter] = useState('Semua');
      const [kasirCashCodeInput, setKasirCashCodeInput] = useState('');
      const [kasirCashFeedback, setKasirCashFeedback] = useState({ text: '', type: '' });
      const [cardCashInputs, setCardCashInputs] = useState({});
      const [menuFilterKat, setMenuFilterKat] = useState('Semua');
      const [showAddMenuModal, setShowAddMenuModal] = useState(false);
      const [showAddVoucherModal, setShowAddVoucherModal] = useState(false);
      const [showAddPointRewardModal, setShowAddPointRewardModal] = useState(false);
      const [showAddMembershipModal, setShowAddMembershipModal] = useState(false);
      const [showAddTableModal, setShowAddTableModal] = useState(false);
      const [showCustomerModal, setShowCustomerModal] = useState(false);
      const [showReviewsModal, setShowReviewsModal] = useState(false);
      const [customerList, setCustomerList] = useState([]);
      const [customerReviews, setCustomerReviews] = useState(() => {
        try {
          const s = localStorage.getItem('ruang_rasa_customer_reviews');
          if (s) return JSON.parse(s);
        } catch(e){}
        return []; // Kondisi AWAL KOSONG TOTAL untuk demo dari awal
      });

      useEffect(() => {
        fetch('api.php?action=get_customers')
          .then(r => r.json())
          .then(d => {
            if (d && Array.isArray(d.customers)) {
              setCustomerList(d.customers);
            } else {
              setCustomerList([]);
            }
          })
          .catch(() => {
            setCustomerList([]);
          });
        fetch('api.php?action=get_ratings')
          .then(r => r.json())
          .then(d => {
            if (d && d.status === 'success' && Array.isArray(d.customer_reviews) && d.customer_reviews.length > 0) {
              setCustomerReviews(d.customer_reviews);
              try { localStorage.setItem('ruang_rasa_customer_reviews', JSON.stringify(d.customer_reviews)); } catch {}
            }
          })
          .catch(() => {});
      }, [showReviewsModal]);

      const handleResetAllDemo = () => {
        if (!confirm('Kosongkan semua data transaksi, pelanggan, ulasan dan antrean ke kondisi awal demo (0 pesanan)?')) return;
        fetch('api.php?action=reset_all', { method: 'POST' })
          .then(r => r.json())
          .then(() => {
            setOrders([]);
            setCustomerReviews([]);
            setCustomerList([]);
            setTables(INITIAL_TABLES);
            try {
              localStorage.removeItem('ruang_rasa_customer_reviews');
              localStorage.removeItem('ruang_rasa_menu_ratings');
              localStorage.removeItem('ruang_rasa_rated_orders');
              localStorage.removeItem('ruang_rasa_used_vouchers');
              localStorage.removeItem('ruang_rasa_deleted_orders');
              localStorage.removeItem('ruang_rasa_users');
            } catch(e){}
            showToast('✨ Seluruh data transaksi & demo berhasil dikosongkan total!');
          })
          .catch(() => {
            setOrders([]);
            setCustomerReviews([]);
            setCustomerList([]);
            showToast('Data dikosongkan!');
          });
      };

      // New Menu Form State
      const [newMenu, setNewMenu] = useState({
        nama: '',
        kategori: 'Teman Rasa',
        harga: '',
        gambar: ''
      });
      const [menuImgPreviewError, setMenuImgPreviewError] = useState(false);

      // New Voucher / Promo Form State
      const [newVoucher, setNewVoucher] = useState({
        tipe: 'voucher', // 'voucher' (terlihat) | 'promo' (tidak terlihat di pelanggan)
        code: '',
        name: '',
        discType: 'NOMINAL', // 'NOMINAL' | 'PERSEN'
        discNominal: '',
        minOrder: '',
        exp: '31 Des 2026'
      });

      // New Voucher Poin Form State
      const [newPointReward, setNewPointReward] = useState({
        name: '',
        cost: '',
        jenis_diskon: 'NOMINAL',
        nilai_diskon: '',
        min_order: '',
        desc: '',
        badge: 'Spesial'
      });

      // New Membership / Subscription Package Form State
      const [membershipPickerKat, setMembershipPickerKat] = useState('Semua');
      const [newMembership, setNewMembership] = useState({
        name: '',
        badge: 'Member VIP',
        periodLabel: '/bulan',
        hargaPaket: '',
        hargaCoret: '',
        durationDays: 30,
        kuotaTotal: 5,
        kuotaUnit: 'Cup',
        discType: 'PERSEN',
        discValue: '',
        freeDelivery: true,
        filterCategory: 'Teman Rasa',
        allMenus: true,
        selectedMenus: [],
        menusText: '',
        benefitText: ''
      });

      // New Table Form State
      const [newTable, setNewTable] = useState({
        no: '',
        kapasitas: 4
      });

      // Omzet & KPI
      const [selectedWeekOffset, setSelectedWeekOffset] = useState(0);
      const [showWeekMenu, setShowWeekMenu] = useState(false);
      const [onlyWeeksWithOmzet, setOnlyWeeksWithOmzet] = useState(false);

      const toLocalIsoDate = (inputDate) => {
        const d = inputDate instanceof Date ? inputDate : new Date(inputDate);
        if (isNaN(d.getTime())) return '';
        const pad = (n) => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
      };

      const formatCompactRp = (val) => {
        if (!val || val <= 0) return 'Rp0';
        if (val >= 1000000) return `${(val / 1000000).toFixed(1).replace(/\.0$/, '')}jt`;
        if (val >= 1000) return `${Math.round(val / 1000)}rb`;
        return `${val}`;
      };

      const totalOmzet = orders.reduce((sum, o) => sum + (o.status !== 'Dibatalkan' && o.statusBayar && o.statusBayar.includes("LUNAS") ? (o.total || 0) : 0), 0);

      const salesTrend7Days = useMemo(() => {
        const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
        const now = new Date();
        const todayIso = toLocalIsoDate(now);

        // Kelompokkan omzet lunas berdasarkan tanggal YYYY-MM-DD
        const totalsByDate = {};
        const countByDate = {};
        let minTime = now.getTime();

        orders.forEach(o => {
          if (o.status === 'Dibatalkan') return;
          if (!o.statusBayar || !o.statusBayar.includes('LUNAS')) return;
          let ordIso = o.tglIso || (o.tglWaktu ? String(o.tglWaktu).slice(0, 10) : '');
          if (!/^\d{4}-\d{2}-\d{2}$/.test(ordIso)) {
            ordIso = todayIso;
          }
          totalsByDate[ordIso] = (totalsByDate[ordIso] || 0) + (Number(o.total) || 0);
          countByDate[ordIso] = (countByDate[ordIso] || 0) + 1;
          const t = new Date(`${ordIso}T00:00:00`).getTime();
          if (!isNaN(t) && t < minTime) minTime = t;
        });

        // Bangun daftar minggu-minggu sebelumnya (minimal 8 minggu atau sampai transaksi terlama)
        const weeksFromData = Math.ceil((now.getTime() - minTime) / (7 * 86400000)) + 1;
        const totalWeeksToShow = Math.max(8, selectedWeekOffset + 2, Math.min(52, weeksFromData));
        const weeklyOptions = [];

        for (let w = 0; w < totalWeeksToShow; w++) {
          let wTotal = 0;
          let wTrx = 0;
          let firstLabel = '';
          let lastLabel = '';
          for (let offset = w * 7 + 6; offset >= w * 7; offset--) {
            const dt = new Date(now.getFullYear(), now.getMonth(), now.getDate() - offset);
            const iso = toLocalIsoDate(dt);
            const lbl = `${String(dt.getDate()).padStart(2, '0')} ${monthNames[dt.getMonth()]}`;
            if (!firstLabel) firstLabel = lbl;
            lastLabel = lbl;
            wTotal += (totalsByDate[iso] || 0);
            wTrx += (countByDate[iso] || 0);
          }
          weeklyOptions.push({
            offset: w,
            rangeLabel: `${firstLabel} – ${lastLabel}`,
            subLabel: w === 0 ? 'Minggu Ini' : `${w} Minggu Lalu`,
            weekTotal: wTotal,
            trxCount: wTrx
          });
        }

        // Hitung 7 hari untuk minggu yang sedang dipilih (selectedWeekOffset)
        const baseStart = selectedWeekOffset * 7;
        const days = [];
        for (let i = 6; i >= 0; i--) {
          const offset = baseStart + i;
          const dt = new Date(now.getFullYear(), now.getMonth(), now.getDate() - offset);
          const iso = toLocalIsoDate(dt);
          days.push({
            iso,
            day: dayNames[dt.getDay()],
            shortDate: `${dt.getDate()}/${dt.getMonth() + 1}`,
            labelDate: `${String(dt.getDate()).padStart(2, '0')} ${monthNames[dt.getMonth()]}`,
            val: totalsByDate[iso] || 0,
            trxCount: countByDate[iso] || 0,
            isToday: offset === 0
          });
        }

        const maxVal = Math.max(...days.map(d => d.val), 1);
        const weekTotal = days.reduce((s, d) => s + d.val, 0);
        const todayData = days[days.length - 1];
        const peakDay = days.reduce((best, d) => (d.val > best.val ? d : best), days[0]);
        const weeksWithOmzetCount = weeklyOptions.filter(w => w.weekTotal > 0).length;

        return {
          days: days.map(d => ({
            ...d,
            px: d.val > 0 ? Math.min(136, Math.max(24, Math.round((d.val / maxVal) * 136))) : 8
          })),
          weekTotal,
          avgDaily: Math.round(weekTotal / 7),
          todayOmzet: selectedWeekOffset === 0 && todayData ? todayData.val : 0,
          todayDayName: todayData ? todayData.day : '',
          peakDay,
          rangeLabel: `${days[0].labelDate} – ${days[6].labelDate}`,
          weeklyOptions,
          weeksWithOmzetCount
        };
      }, [orders, selectedWeekOffset]);
      const activeOrdersCount = orders.filter(o => o.status !== 'Selesai').length;
      const pendingVerificationCount = orders.filter(o => o.statusBayar && o.statusBayar.includes('MENUNGGU')).length;
      const countSedangDiracik = orders.filter(o => o.status === 'Sedang Diracik' || o.status === 'Sedang diproses').length;
      const countSiapDiambil = orders.filter(o => o.status === 'Siap Diambil').length;
      const countSelesai = orders.filter(o => o.status === 'Selesai').length;

      const getFilterCount = (filterName) => {
        if (filterName === 'Semua') return orders.length;
        if (filterName === 'Perlu Verifikasi') return pendingVerificationCount;
        if (filterName === 'Sedang Diracik') return countSedangDiracik;
        if (filterName === 'Siap Diambil') return countSiapDiambil;
        if (filterName === 'Selesai') return countSelesai;
        return 0;
      };

      // Handlers Admin & Kasir (Sinkron ke MySQL Backend)
      const handleVerifyCashCode = async (rawCodeInput, targetOrderId = null) => {
        const cleanInput = String(rawCodeInput || '').toUpperCase().trim();
        if (!cleanInput) {
          setKasirCashFeedback({ text: 'Masukkan kode bayar tunai dari HP pelanggan (contoh: RR-CASH-742)!', type: 'error' });
          showToast('Masukkan kode pembayaran tunai terlebih dahulu!');
          return;
        }
        const normalizedCode = cleanInput.startsWith('RR-CASH-') ? cleanInput : `RR-CASH-${cleanInput.replace(/^RR-CASH-/i, '')}`;

        try {
          const r = await fetch('api.php?action=verify_payment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: targetOrderId || '', code: normalizedCode })
          });
          const d = await r.json();
          if (d && d.status === 'success') {
            const matchedId = d.order_id || targetOrderId;
            setOrders(prev => prev.map(o => {
              const matchById = matchedId && o.id === matchedId;
              const matchByCode = o.kodeBayar && (o.kodeBayar.toUpperCase() === normalizedCode || o.kodeBayar.toUpperCase() === cleanInput);
              return (matchById || matchByCode) ? { ...o, statusBayar: 'LUNAS (Terverifikasi)' } : o;
            }));
            fetch('api.php?action=get_orders').then(res => res.json()).then(od => { if (od.orders) setOrders(od.orders); }).catch(() => {});
            setKasirCashCodeInput('');
            if (targetOrderId) setCardCashInputs(prev => ({ ...prev, [targetOrderId]: '' }));
            setKasirCashFeedback({ text: d.message || `✅ Transaksi #${matchedId} Lunas & Berhasil!`, type: 'success' });
            showToast(d.message || `✅ Transaksi #${matchedId} berhasil diverifikasi!`);
            return;
          } else {
            setKasirCashFeedback({ text: d?.message || `Kode "${cleanInput}" tidak cocok!`, type: 'error' });
            showToast(d?.message || 'Kode pembayaran tunai salah!');
            return;
          }
        } catch (err) {
          // Offline fallback check against local orders state
          const localOrd = orders.find(o => {
            if (targetOrderId && o.id !== targetOrderId) return false;
            if (!o.statusBayar?.includes('MENUNGGU')) return false;
            const c = String(o.kodeBayar || '').toUpperCase();
            return c && (c === normalizedCode || c === cleanInput);
          });
          if (!localOrd) {
            setKasirCashFeedback({ text: `Kode "${cleanInput}" tidak ditemukan atau tidak cocok!`, type: 'error' });
            showToast('Kode pembayaran tunai tidak cocok!');
            return;
          }
          setOrders(prev => prev.map(o => o.id === localOrd.id ? { ...o, statusBayar: 'LUNAS (Terverifikasi)' } : o));
          setKasirCashCodeInput('');
          if (targetOrderId) setCardCashInputs(prev => ({ ...prev, [targetOrderId]: '' }));
          setKasirCashFeedback({ text: `✅ Transaksi #${localOrd.id} (${localOrd.kodeBayar}) Lunas!`, type: 'success' });
          showToast(`✅ Transaksi #${localOrd.id} Lunas!`);
        }
      };

      const handleVerifyPayment = (orderId) => {
        setOrders(prev => prev.map(o => o.id === orderId ? { ...o, statusBayar: 'LUNAS (Terverifikasi)', status: 'Sedang Diracik' } : o));
        fetch(`api.php?action=verify_payment&id=${encodeURIComponent(orderId)}`, { 
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: orderId })
        })
          .then(() => fetch('api.php?action=get_orders').then(r=>r.json()).then(d=>{if(d.orders)setOrders(d.orders);}))
          .catch(() => {});
        showToast(`Pembayaran #${orderId} telah diverifikasi Lunas!`);
      };

      const handleUpdateStatus = (orderId, nextStatus) => {
        setOrders(prev => prev.map(o => o.id === orderId ? { ...o, status: nextStatus } : o));
        fetch(`api.php?action=update_order_status&id=${encodeURIComponent(orderId)}&status=${encodeURIComponent(nextStatus)}`, { 
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: orderId, status: nextStatus })
        })
          .then(() => fetch('api.php?action=get_orders').then(r=>r.json()).then(d=>{if(d.orders)setOrders(d.orders);}))
          .catch(() => {});
        showToast(nextStatus === 'Siap Diambil' 
          ? `🔔 Pesanan #${orderId} Siap Diambil! (Pindah ke tab 'Siap Diambil')` 
          : `✅ Pesanan #${orderId} Selesai & Ditutup!`);
      };

      const saveMenuStatesLocally = (statesMap) => {
        try { localStorage.setItem('ruang_rasa_menu_states', JSON.stringify(statesMap)); } catch {}
      };

      const getSavedMenuStates = () => {
        try { return JSON.parse(localStorage.getItem('ruang_rasa_menu_states') || '{}') || {}; } catch { return {}; }
      };

      const handleToggleStock = (kategori, prodId) => {
        const targetProd = (menuData[kategori] || []).find(p => p.id === prodId);
        if (!targetProd) return;
        const nextStatus = (targetProd.status || '').toUpperCase() === 'HABIS' ? 'TERSEDIA' : 'HABIS';
        window.__ruangRasaPauseMenuSyncUntil = Date.now() + 3500;

        setMenuData(prev => {
          const copy = { ...prev };
          copy[kategori] = (copy[kategori] || []).map(p => (
            p.id === prodId ? { ...p, status: nextStatus } : p
          ));
          return copy;
        });

        const existingMap = getSavedMenuStates();
        existingMap[prodId] = {
          ...(existingMap[prodId] || {}),
          id: prodId,
          kategori,
          nama: targetProd.nama || '',
          status: nextStatus
        };
        saveMenuStatesLocally(existingMap);

        fetch('api.php?action=toggle_stock', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            id: prodId,
            kategori,
            nama: targetProd.nama || '',
            status: nextStatus
          })
        })
          .then(() => {
            window.__ruangRasaPauseMenuSyncUntil = 0;
          })
          .catch(() => {});

        showToast(nextStatus === 'HABIS'
          ? `⛔ ${targetProd.nama || 'Menu'} ditandai STOK HABIS di pelanggan.`
          : `✅ ${targetProd.nama || 'Menu'} kini TERSEDIA kembali!`);
      };

      const handleDeleteProduct = (kategori, prodId) => {
        if (confirm('Hapus produk ini dari katalog menu?')) {
          const targetProd = (menuData[kategori] || []).find(p => p.id === prodId);
          window.__ruangRasaPauseMenuSyncUntil = Date.now() + 3500;
          setMenuData(prev => {
            const copy = { ...prev };
            copy[kategori] = (copy[kategori] || []).filter(p => p.id !== prodId);
            return copy;
          });
          const existingMap = getSavedMenuStates();
          existingMap[prodId] = { ...(existingMap[prodId] || {}), id: prodId, kategori, nama: targetProd?.nama || '', isDeleted: true };
          saveMenuStatesLocally(existingMap);

          fetch('api.php?action=delete_menu_item', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: prodId, kategori, nama: targetProd?.nama || '' })
          }).catch(() => {});
          showToast('Produk telah dihapus dari menu.');
        }
      };

      const handleMenuImageFileChange = (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
          const img = new Image();
          img.onload = () => {
            const maxDim = 480;
            let w = img.width, h = img.height;
            if (w > maxDim || h > maxDim) {
              if (w >= h) { h = Math.round((h * maxDim) / w); w = maxDim; }
              else { w = Math.round((w * maxDim) / h); h = maxDim; }
            }
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            canvas.getContext('2d').drawImage(img, 0, 0, w, h);
            const compressed = canvas.toDataURL('image/jpeg', 0.82);
            setMenuImgPreviewError(false);
            setNewMenu(prev => ({ ...prev, gambar: compressed }));
          };
          img.onerror = () => {
            setMenuImgPreviewError(true);
            showToast('File bukan gambar yang valid!');
          };
          img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      };

      const handleAddMenuSubmit = (e) => {
        e.preventDefault();
        if (!newMenu.nama || !newMenu.harga) {
          alert('Mohon isi nama produk dan harga!');
          return;
        }
        const cleanedUrl = normalizeMenuImageUrl(newMenu.gambar);
        window.__ruangRasaPauseMenuSyncUntil = Date.now() + 3500;
        const item = {
          id: 'custom_' + Date.now(),
          nama: newMenu.nama.trim(),
          harga: Number(newMenu.harga),
          gambar: cleanedUrl || IMAGES.vanillaLatte,
          status: 'TERSEDIA',
          isCustom: true
        };
        setMenuData(prev => ({
          ...prev,
          [newMenu.kategori]: [item, ...(prev[newMenu.kategori] || [])]
        }));
        const existingMap = getSavedMenuStates();
        existingMap[item.id] = { ...item, kategori: newMenu.kategori, isCustom: true, isDeleted: false };
        saveMenuStatesLocally(existingMap);

        fetch('api.php?action=create_menu_item', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ ...item, kategori: newMenu.kategori })
        }).catch(() => {});

        setShowAddMenuModal(false);
        setNewMenu({ nama: '', kategori: 'Teman Rasa', harga: '', gambar: '' });
        setMenuImgPreviewError(false);
        showToast(`Menu "${item.nama}" berhasil ditambahkan!`);
      };

      const handleAddVoucherSubmit = (e) => {
        e.preventDefault();
        const nilai = Number(newVoucher.discNominal);
        if (!newVoucher.code || !nilai || nilai <= 0) {
          alert('Mohon isi kode dan nilai diskon!');
          return;
        }
        const isPromo = newVoucher.tipe === 'promo';
        const isPercent = newVoucher.discType === 'PERSEN';
        const cleanCode = newVoucher.code.toUpperCase().trim();
        const item = {
          id: (isPromo ? 'P_' : 'V_') + Date.now(),
          code: cleanCode,
          name: newVoucher.name.trim() || (isPercent ? `${isPromo ? 'Promo' : 'Voucher'} Diskon ${nilai}%` : `${isPromo ? 'Promo' : 'Voucher'} Potongan ${formatRp(nilai)}`),
          tipe: isPromo ? 'promo' : 'voucher',
          hidden: isPromo,
          discPercent: isPercent ? nilai : null,
          discNominal: !isPercent ? nilai : null,
          minOrder: Number(newVoucher.minOrder || 0),
          sub: Number(newVoucher.minOrder || 0) > 0 ? `Min. belanja ${formatRp(Number(newVoucher.minOrder))}` : 'Tanpa minimum belanja',
          exp: newVoucher.exp || '31 Des 2026',
          aktif: true
        };
        setVoucherList(prev => [item, ...prev.filter(v => v.code !== item.code)]);
        fetch('api.php?action=create_voucher', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            code: item.code,
            name: item.name,
            tipe: item.tipe,
            jenis_diskon: isPercent ? 'PERSEN' : 'NOMINAL',
            nilai_diskon: nilai,
            minOrder: item.minOrder
          })
        }).catch(() => {});
        setShowAddVoucherModal(false);
        setNewVoucher({ tipe: 'voucher', code: '', name: '', discType: 'NOMINAL', discNominal: '', minOrder: '', exp: '31 Des 2026' });
        showToast(`${isPromo ? 'Kode Promo Tersembunyi' : 'Voucher Pelanggan'} "${item.code}" berhasil diterbitkan!`);
      };

      const handleToggleVoucher = (vid) => {
        const target = voucherList.find(v => v.id === vid);
        if (!target) return;
        const nextAktif = !target.aktif;
        setVoucherList(prev => prev.map(v => v.id === vid ? { ...v, aktif: nextAktif } : v));
        if (target.code) {
          fetch('api.php?action=toggle_voucher', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              code: target.code,
              name: target.name,
              tipe: target.tipe || (target.hidden ? 'promo' : 'voucher'),
              jenis_diskon: target.discPercent ? 'PERSEN' : 'NOMINAL',
              nilai_diskon: target.discPercent || target.discNominal || 0,
              min_order: target.minOrder || 0,
              next_aktif: nextAktif ? 1 : 0
            })
          }).catch(() => {});
        }
        showToast(nextAktif ? `Voucher ${target.code} diaktifkan!` : `Voucher ${target.code} dinonaktifkan!`);
      };

      const handleAddPointRewardSubmit = async (e) => {
        e.preventDefault();
        const cost = Number(newPointReward.cost);
        const nilai = Number(newPointReward.nilai_diskon);
        const minOrder = Number(newPointReward.min_order || 0);
        if (!newPointReward.name.trim() || !cost || cost <= 0 || !nilai || nilai <= 0) {
          alert('Mohon isi Nama Voucher Poin, Jumlah Poin, dan Nilai Diskon!');
          return;
        }
        const payload = {
          name: newPointReward.name.trim(),
          cost,
          jenis_diskon: newPointReward.jenis_diskon,
          nilai_diskon: nilai,
          min_order: minOrder,
          desc: newPointReward.desc.trim() || (minOrder > 0 ? `Min. belanja ${formatRp(minOrder)}` : 'Tanpa minimum belanja'),
          badge: newPointReward.badge.trim() || 'Spesial'
        };
        let savedReward = { id: 'PR_' + Date.now(), ...payload, aktif: true };
        try {
          const r = await fetch('api.php?action=create_point_reward', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          });
          const d = await r.json();
          if (d?.reward) savedReward = d.reward;
        } catch (err) {}

        setPointRewards(prev => [...prev, savedReward].sort((a, b) => a.cost - b.cost));
        setShowAddPointRewardModal(false);
        setNewPointReward({ name: '', cost: '', jenis_diskon: 'NOMINAL', nilai_diskon: '', min_order: '', desc: '', badge: 'Spesial' });
        showToast(`Voucher Poin "${savedReward.name}" (${savedReward.cost} Poin) berhasil ditambahkan!`);
      };

      const handleTogglePointReward = (rw) => {
        setPointRewards(prev => prev.map(x => x.id === rw.id ? { ...x, aktif: !x.aktif } : x));
        if (rw.db_id) {
          fetch('api.php?action=toggle_point_reward', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ db_id: rw.db_id })
          }).catch(() => {});
        }
        showToast('Status Voucher Poin diperbarui.');
      };

      const handleAddMembershipSubmit = async (e) => {
        e.preventDefault();
        const hargaPaket = Number(newMembership.hargaPaket);
        const hargaCoret = Number(newMembership.hargaCoret || hargaPaket);
        const kuotaTotal = Math.max(1, Number(newMembership.kuotaTotal || 5));
        const durationDays = Math.max(1, Number(newMembership.durationDays || 30));
        const discVal = Number(newMembership.discValue || 0);

        if (!newMembership.name.trim() || !hargaPaket || hargaPaket <= 0) {
          alert('Mohon isi Nama Paket Membership dan Harga Paket!');
          return;
        }

        const discPercent = newMembership.discType === 'PERSEN' ? discVal : 0;
        const discNominal = newMembership.discType === 'NOMINAL' ? discVal : 0;

        if (!newMembership.allMenus && newMembership.selectedMenus.length === 0) {
          alert('Silakan pilih minimal 1 menu yang mendapat potongan promo, atau aktifkan pilihan "Semua Menu"!');
          return;
        }

        const menuTags = newMembership.allMenus
          ? ['Semua Menu']
          : [...newMembership.selectedMenus];
        const menusText = newMembership.allMenus
          ? 'Semua Menu: Kopi, Non-Kopi, Makanan & Toast'
          : newMembership.selectedMenus.join(', ');

        // Deteksi kategori menu pertama yang dipilih untuk filter cepat pelanggan
        let resolvedFilterCat = newMembership.filterCategory || 'Teman Rasa';
        if (!newMembership.allMenus && newMembership.selectedMenus.length > 0) {
          const firstName = newMembership.selectedMenus[0];
          const foundEntry = Object.entries(menuData).find(([, prods]) => (prods || []).some(p => p.nama === firstName));
          if (foundEntry) resolvedFilterCat = foundEntry[0];
        }

        const benefitText = newMembership.benefitText.trim() || (
          (discPercent > 0 ? `Diskon ${discPercent}%` : discNominal > 0 ? `Potongan ${formatRp(discNominal)}` : 'Harga spesial member') +
          (newMembership.freeDelivery ? ' + Gratis Ongkir' : '') +
          ` (${kuotaTotal} ${newMembership.kuotaUnit || 'Cup'})`
        );

        const payload = {
          name: newMembership.name.trim(),
          badge: newMembership.badge.trim() || 'Member VIP',
          periodLabel: newMembership.periodLabel.trim() || '/bulan',
          hargaPaket,
          hargaCoret: Math.max(hargaPaket, hargaCoret),
          durationDays,
          kuotaTotal,
          kuotaUnit: newMembership.kuotaUnit.trim() || 'Cup',
          discPercent,
          discNominal,
          freeDelivery: !!newMembership.freeDelivery,
          filterCategory: resolvedFilterCat,
          menusText,
          menuTags,
          benefitText
        };

        let savedPkg = {
          packageId: 'SUB_' + Date.now(),
          db_id: 0,
          ...payload,
          aktif: true
        };

        try {
          const r = await fetch('api.php?action=create_subscription_package', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          });
          const d = await r.json();
          if (d?.package) savedPkg = d.package;
        } catch (err) {}

        setSubscriptionPackages(prev => [...prev, savedPkg]);
        setShowAddMembershipModal(false);
        setMembershipPickerKat('Semua');
        setNewMembership({
          name: '',
          badge: 'Member VIP',
          periodLabel: '/bulan',
          hargaPaket: '',
          hargaCoret: '',
          durationDays: 30,
          kuotaTotal: 5,
          kuotaUnit: 'Cup',
          discType: 'PERSEN',
          discValue: '',
          freeDelivery: true,
          filterCategory: 'Teman Rasa',
          allMenus: true,
          selectedMenus: [],
          menusText: '',
          benefitText: ''
        });
        showToast(`Paket Membership "${savedPkg.name}" berhasil ditambahkan!`);
      };

      const handleDeleteMembership = async (pkg) => {
        if (!window.confirm(`Hapus paket membership "${pkg.name}" dari katalog pelanggan?`)) return;
        setSubscriptionPackages(prev => prev.filter(p => (pkg.db_id ? p.db_id !== pkg.db_id : p.packageId !== pkg.packageId)));
        try {
          await fetch('api.php?action=delete_subscription_package', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ db_id: pkg.db_id || 0, packageId: pkg.packageId })
          });
        } catch (err) {}
        showToast(`Paket "${pkg.name}" berhasil dihapus.`);
      };

      const handleToggleMembership = (pkg) => {
        setSubscriptionPackages(prev => prev.map(x => (pkg.db_id ? x.db_id === pkg.db_id : x.packageId === pkg.packageId) ? { ...x, aktif: !x.aktif } : x));
        if (pkg.db_id) {
          fetch('api.php?action=toggle_subscription_package', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ db_id: pkg.db_id })
          }).catch(() => {});
        }
        showToast('Status paket membership diperbarui.');
      };

      const handleAddTableSubmit = async (e) => {
        e.preventDefault();
        const rawNo = (newTable.no || '').trim();
        if (!rawNo) {
          alert('Mohon masukkan nomor atau nama meja!');
          return;
        }
        const isOnlyNum = /^\d+$/.test(rawNo);
        const formattedNo = isOnlyNum
          ? ('Meja ' + rawNo.padStart(2, '0'))
          : (rawNo.toLowerCase().startsWith('meja')
              ? rawNo.replace(/^meja\s*/i, (_, __) => 'Meja ').replace(/Meja (\d)$/i, 'Meja 0$1')
              : rawNo);
        const dup = tables.some(t => (t.no || '').trim().toLowerCase() === formattedNo.toLowerCase());
        if (dup) {
          alert(`${formattedNo} sudah ada di daftar meja!`);
          return;
        }
        const kap = Math.max(1, Number(newTable.kapasitas || 4));
        window.__ruangRasaPauseTableSyncUntil = Date.now() + 3500;
        let savedTbl = {
          id: 'T_' + Date.now(),
          db_id: 0,
          no: formattedNo,
          kapasitas: kap,
          status: 'TERSEDIA',
          active_order: null
        };
        try {
          const r = await fetch('api.php?action=create_table', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ no: formattedNo, kapasitas: kap })
          });
          const d = await r.json();
          if (d?.table) savedTbl = d.table;
        } catch (err) {}

        setTables(prev => prev.some(t => t.no.toLowerCase() === savedTbl.no.toLowerCase()) ? prev : [...prev, savedTbl]);
        setShowAddTableModal(false);
        setNewTable({ no: '', kapasitas: 4 });
        showToast(`${savedTbl.no} (${savedTbl.kapasitas} kursi) berhasil ditambahkan!`);
      };

      const handleDeleteTable = async (tbl) => {
        if (!tbl) return;
        if (!confirm(`Hapus ${tbl.no} dari daftar meja gerai?`)) return;
        window.__ruangRasaPauseTableSyncUntil = Date.now() + 3500;
        setTables(prev => prev.filter(t => t.id !== tbl.id && t.no !== tbl.no));
        try {
          await fetch('api.php?action=delete_table', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ db_id: tbl.db_id || 0, no: tbl.no })
          });
        } catch (err) {}
        showToast(`🗑️ ${tbl.no} berhasil dihapus!`);
      };

      const handleToggleTableStatus = (tid, forceStatus = null) => {
        const tbl = tables.find(t => t.id === tid || t.no === tid);
        if (!tbl) return;
        const nextStatus = forceStatus || (tbl.status === 'TERSEDIA' ? 'DIGUNAKAN' : 'TERSEDIA');
        setTables(prev => prev.map(t => (t.id === tbl.id ? { ...t, status: nextStatus, active_order: nextStatus === 'TERSEDIA' ? null : t.active_order } : t)));
        fetch('api.php?action=toggle_table', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ db_id: tbl.db_id || 0, no: tbl.no, status: nextStatus })
        })
          .then(() => fetch('api.php?action=get_tables').then(r => r.json()).then(d => { if (d.tables && d.tables.length > 0) setTables(d.tables); }))
          .catch(() => {});
        showToast(nextStatus === 'TERSEDIA'
          ? `✅ ${tbl.no} diaktifkan kembali dan siap dipakai tamu baru!`
          : `🔴 ${tbl.no} ditandai sedang terisi.`);
      };

      const handleActivateTableByNo = (tblNo) => {
        if (!tblNo) return;
        const norm = tblNo.trim().toLowerCase();
        const digits = (norm.match(/\d+/) || [''])[0].replace(/^0+/, '');
        const matchTbl = tables.find(t => {
          const tn = (t.no || '').trim().toLowerCase();
          const td = (tn.match(/\d+/) || [''])[0].replace(/^0+/, '');
          return tn === norm || (digits && td && digits === td);
        });
        if (matchTbl) {
          handleToggleTableStatus(matchTbl.id, 'TERSEDIA');
        }
      };

      // Export CSV
      const handleExportCSV = () => {
        const headers = ['Kode Order', 'Waktu', 'Pelanggan', 'Moda', 'Tujuan / Meja', 'Metode Bayar', 'Total (Rp)', 'Status Dapur', 'Status Bayar', 'Rincian Menu'];
        const rows = orders.map(o => [
          `"${o.id}"`,
          `"${o.tanggal}"`,
          `"${o.pelanggan || 'Pelanggan'}"`,
          `"${o.moda}"`,
          `"${o.tujuan}"`,
          `"${o.metodeBayar}"`,
          o.total,
          `"${o.status}"`,
          `"${o.statusBayar}"`,
          `"${(o.items || []).map(i => `${i.qty}x ${i.nama}`).join('; ')}"`
        ]);

        const csvStr = '\uFEFF' + [headers.join(','), ...rows.map(r => r.join(','))].join('\r\n');
        const blob = new Blob([csvStr], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `laporan_penjualan_ruang_rasa_${new Date().toISOString().slice(0,10)}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        showToast('Laporan CSV berhasil diunduh!');
      };

      // Filtered Orders
      const filteredOrders = orders.filter(o => {
        if (orderFilter === 'Semua') return true;
        if (orderFilter === 'Perlu Verifikasi') return o.statusBayar && o.statusBayar.includes('MENUNGGU');
        if (orderFilter === 'Sedang Diracik') return o.status === 'Sedang Diracik' || o.status === 'Sedang diproses';
        if (orderFilter === 'Siap Diambil') return o.status === 'Siap Diambil';
        if (orderFilter === 'Selesai') return o.status === 'Selesai';
        return true;
      });

      return (
        <div className="w-full max-w-6xl bg-stone-900 text-stone-100 rounded-3xl shadow-2xl border border-stone-800 overflow-hidden flex flex-col my-2 animate-fadeIn font-jakarta">
          
          {/* HEADER ADMIN */}
          <header className="px-6 py-4 bg-stone-950/80 border-b border-stone-800 flex flex-wrap items-center justify-between gap-4">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-2xl bg-gradient-to-tr from-brand-gold to-brand-goldLight flex items-center justify-center text-xl shadow-md">
                ☕
              </div>
              <div>
                <div className="flex items-center gap-2">
                  <h2 className="text-base font-extrabold tracking-wide text-white">Ruang Rasa</h2>
                  <span className="text-[10px] bg-brand-gold/20 text-brand-goldLight border border-brand-gold/40 font-bold px-2 py-0.5 rounded-full">
                    Back Office & Kasir POS
                  </span>
                </div>
                <p className="text-xs text-stone-400">Sistem Operasional & Analisis Penjualan Gerai</p>
              </div>
            </div>

            <div className="flex items-center gap-3 flex-wrap">
              <div className="hidden sm:flex items-center gap-2 bg-stone-900 px-3 py-1.5 rounded-xl border border-stone-800 text-xs">
                <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span className="text-stone-300">
                  {adminSession?.role || 'ADMIN'}: <strong className="text-white">{adminSession?.nama || 'Admin'}</strong>
                  <span className="text-stone-500 ml-1">(@{adminSession?.username || 'admin01'})</span>
                </span>
              </div>

              <button 
                onClick={onLogoutAdmin}
                className="bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 font-bold px-3 py-2 rounded-xl text-xs transition border border-rose-500/30 flex items-center gap-1"
                title="Logout dari Portal Admin"
              >
                <span>🚪 Logout Admin</span>
              </button>

              <button 
                onClick={handleResetAllDemo}
                className="bg-stone-800 hover:bg-stone-700 text-stone-300 font-bold px-3 py-2 rounded-xl text-xs transition border border-stone-700 flex items-center gap-1"
                title="Kosongkan seluruh data demo, riwayat, ulasan & antrean untuk mulai demo dari awal"
              >
                <span>🔄 Reset Kosong Total</span>
              </button>
            </div>
          </header>

          {/* TAB NAVIGATION */}
          <nav className="px-6 bg-stone-950 border-b border-stone-800 flex gap-2 overflow-x-auto no-scrollbar text-xs font-bold">
            <button 
              onClick={() => setAdminTab('dashboard')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'dashboard' ? 'border-brand-gold text-brand-goldLight' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>📊 Dashboard & Statistik</span>
            </button>

            <button 
              onClick={() => setAdminTab('kasir')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'kasir' ? 'border-brand-gold text-brand-goldLight' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>🛎️ Antrean Kasir & Dapur</span>
              {activeOrdersCount > 0 && (
                <span className="bg-red-500 text-white text-[10px] font-black px-1.5 py-0.2 rounded-full">
                  {activeOrdersCount}
                </span>
              )}
            </button>

            <button 
              onClick={() => setAdminTab('menu')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'menu' ? 'border-brand-gold text-brand-goldLight' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>☕ Kelola Menu & Stok</span>
            </button>

            <button 
              onClick={() => setAdminTab('meja')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'meja' ? 'border-brand-gold text-brand-goldLight' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>🪑 Daftar Meja</span>
            </button>

            <button 
              onClick={() => setAdminTab('voucher')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'voucher' ? 'border-brand-gold text-brand-goldLight' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>🏷️ Promo & Voucher</span>
            </button>

            <button 
              onClick={() => setAdminTab('membership')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'membership' ? 'border-brand-mint text-brand-mint' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>⭐ Membership</span>
            </button>

            <button 
              onClick={() => setAdminTab('laporan')} 
              className={`py-3 px-3.5 border-b-2 transition flex items-center gap-2 whitespace-nowrap ${adminTab === 'laporan' ? 'border-brand-gold text-brand-goldLight' : 'border-transparent text-stone-400 hover:text-stone-200'}`}
            >
              <span>📄 Laporan & Ekspor CSV</span>
            </button>
          </nav>

          {/* MAIN CONTENT AREA */}
          <div className="p-6 overflow-y-auto no-scrollbar max-h-[720px] bg-stone-900/50">

            {/* ============================================================== */}
            {/* 1. DASHBOARD & STATISTIK (FR-27, FR-29)                         */}
            {/* ============================================================== */}
            {adminTab === 'dashboard' && (
              <div className="space-y-6">
                
                {/* 4 KPI CARDS */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                  
                  <div className="bg-stone-950/80 border border-stone-800 rounded-2xl p-4 flex flex-col justify-between">
                    <div className="flex items-center justify-between text-stone-400 text-xs mb-2">
                      <span>Total Omzet Penjualan</span>
                      <span className="p-2 rounded-xl bg-amber-500/10 text-brand-gold">💰</span>
                    </div>
                    <div>
                      <h3 className="text-2xl font-black text-white">{formatRp(totalOmzet)}</h3>
                      <p className="text-[10px] text-brand-mint font-bold mt-1">{orders.length > 0 ? "Hari ini (" + orders.filter(o => o.statusBayar && o.statusBayar.includes("LUNAS")).length + " pesanan lunas)" : "Siap mencatat penjualan demo"}</p>
                    </div>
                  </div>

                  <div className="bg-stone-950/80 border border-stone-800 rounded-2xl p-4 flex flex-col justify-between">
                    <div className="flex items-center justify-between text-stone-400 text-xs mb-2">
                      <span>Total Transaksi Masuk</span>
                      <span className="p-2 rounded-xl bg-emerald-500/10 text-brand-mint">🧾</span>
                    </div>
                    <div>
                      <h3 className="text-2xl font-black text-white">{orders.length} Transaksi</h3>
                      <p className="text-[10px] text-brand-mintSoft font-bold mt-1">{activeOrdersCount} pesanan sedang diproses</p>
                    </div>
                  </div>

                  <div 
                    onClick={() => setShowCustomerModal(true)}
                    className="bg-stone-950/80 border border-stone-800 hover:border-blue-500/60 rounded-2xl p-4 flex flex-col justify-between cursor-pointer transition group shadow-md"
                    title="Klik untuk melihat daftar akun pelanggan yang telah terdaftar"
                  >
                    <div className="flex items-center justify-between text-stone-400 text-xs mb-2">
                      <span className="group-hover:text-blue-400 font-semibold transition">Pelanggan Terdaftar</span>
                      <span className="p-2 rounded-xl bg-blue-500/10 text-blue-400 group-hover:scale-110 transition">👥</span>
                    </div>
                    <div>
                      <h3 className="text-2xl font-black text-white">{customerList.length} Pelanggan</h3>
                      <p className="text-[10px] text-blue-400/90 font-medium mt-1 flex items-center gap-1">
                        <span>{customerList.length > 0 ? `Lihat daftar member (${customerList.length} akun)` : 'Belum ada member terdaftar'}</span> <span className="text-xs">›</span>
                      </p>
                    </div>
                  </div>

                  <div 
                    onClick={() => setShowReviewsModal(true)}
                    className="bg-stone-950/80 border border-stone-800 hover:border-amber-400/60 rounded-2xl p-4 flex flex-col justify-between cursor-pointer transition group shadow-md"
                    title="Klik untuk melihat akun pelanggan yang memberi rating & ulasan"
                  >
                    <div className="flex items-center justify-between text-stone-400 text-xs mb-2">
                      <span className="group-hover:text-amber-400 font-semibold transition">Rating & Kepuasan</span>
                      <span className="p-2 rounded-xl bg-yellow-500/10 text-yellow-400 group-hover:scale-110 transition">⭐</span>
                    </div>
                    <div>
                      <h3 className="text-2xl font-black text-white">
                        {customerReviews.length > 0 
                          ? (customerReviews.reduce((sum, r) => sum + (parseFloat(r.rating) || 5), 0) / customerReviews.length).toFixed(1) + ' / 5.0'
                          : '- / 5.0'}
                      </h3>
                      <p className="text-[10px] text-amber-400/90 font-medium mt-1 flex items-center gap-1">
                        <span>{customerReviews.length > 0 ? `Lihat ${customerReviews.length} ulasan pembeli` : '0 ulasan (Belum ada pesanan)'}</span> <span className="text-xs">›</span>
                      </p>
                    </div>
                  </div>

                </div>

                {/* GRAFIK 7 HARI & TOP 5 PRODUK */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                  
                  {/* Grafik 7 Hari Penjualan */}
                  <div className="lg:col-span-2 bg-stone-950/80 border border-stone-800 rounded-2xl p-5 flex flex-col justify-between relative">
                    <div className="flex flex-wrap items-center justify-between gap-2 mb-4">
                      <div>
                        <div className="flex items-center gap-2">
                          <h4 className="text-sm font-extrabold text-white">
                            {selectedWeekOffset === 0 ? 'Tren Penjualan 7 Hari Terakhir' : `Riwayat Penjualan (${selectedWeekOffset} Minggu Lalu)`}
                          </h4>
                          {selectedWeekOffset > 0 && (
                            <button
                              type="button"
                              onClick={() => { setSelectedWeekOffset(0); setShowWeekMenu(false); }}
                              className="text-[10px] font-bold text-brand-mint hover:underline"
                            >
                              Ke Minggu Ini
                            </button>
                          )}
                        </div>
                        <p className="text-xs text-stone-400">
                          Rekapitulasi omzet gerai Ruang Rasa • {salesTrend7Days.weeksWithOmzetCount} minggu memiliki omzet
                        </p>
                      </div>

                      {/* Menu Kecil Pilih Minggu & Lihat Minggu dengan Omzet */}
                      <div className="relative flex items-center gap-1">
                        <button
                          type="button"
                          onClick={() => setSelectedWeekOffset(w => w + 1)}
                          title="Minggu Sebelumnya"
                          className="w-7 h-7 rounded-lg bg-stone-900 hover:bg-stone-800 border border-stone-700 text-stone-300 hover:text-white text-xs font-bold flex items-center justify-center transition"
                        >
                          ‹
                        </button>
                        <button
                          type="button"
                          onClick={() => setShowWeekMenu(s => !s)}
                          title="Klik untuk lihat daftar minggu & riwayat omzet mingguan"
                          className="text-xs text-brand-gold bg-brand-gold/10 hover:bg-brand-gold/20 px-2.5 py-1.5 rounded-lg border border-brand-gold/30 font-bold flex items-center gap-1.5 transition"
                        >
                          <span>📅 {salesTrend7Days.rangeLabel}</span>
                          <span className="text-[10px] opacity-80">{showWeekMenu ? '▴' : '▾'}</span>
                        </button>
                        <button
                          type="button"
                          disabled={selectedWeekOffset === 0}
                          onClick={() => setSelectedWeekOffset(w => Math.max(0, w - 1))}
                          title="Minggu Berikutnya"
                          className="w-7 h-7 rounded-lg bg-stone-900 hover:bg-stone-800 border border-stone-700 text-stone-300 hover:text-white text-xs font-bold flex items-center justify-center transition disabled:opacity-35 disabled:cursor-not-allowed"
                        >
                          ›
                        </button>

                        {/* Popover Menu Kecil Daftar Minggu Sebelumnya & Status Omzet */}
                        {showWeekMenu && (
                          <div className="absolute right-0 top-full mt-2 w-72 sm:w-80 bg-stone-900 border border-stone-700 rounded-2xl shadow-2xl p-3 z-30">
                            <div className="flex items-center justify-between pb-2 mb-2 border-b border-stone-800">
                              <div>
                                <p className="text-xs font-extrabold text-white">Pilih Periode Mingguan</p>
                                <p className="text-[10px] text-stone-400">Ketuk minggu untuk lihat grafik omzetnya</p>
                              </div>
                              <button
                                type="button"
                                onClick={() => setShowWeekMenu(false)}
                                className="w-6 h-6 rounded-full bg-stone-800 text-stone-400 hover:text-white text-xs font-bold flex items-center justify-center"
                              >
                                ✕
                              </button>
                            </div>

                            {/* Filter Cepat: Semua Minggu vs Hanya Minggu yang Ada Omzet */}
                            <div className="grid grid-cols-2 gap-1.5 mb-2.5 text-[10px]">
                              <button
                                type="button"
                                onClick={() => setOnlyWeeksWithOmzet(false)}
                                className={`py-1.5 px-2 rounded-lg font-bold border transition ${!onlyWeeksWithOmzet ? 'bg-brand-gold/20 border-brand-gold/50 text-brand-goldLight' : 'bg-stone-950 border-stone-800 text-stone-400 hover:text-white'}`}
                              >
                                Semua ({salesTrend7Days.weeklyOptions.length})
                              </button>
                              <button
                                type="button"
                                onClick={() => setOnlyWeeksWithOmzet(true)}
                                className={`py-1.5 px-2 rounded-lg font-bold border transition ${onlyWeeksWithOmzet ? 'bg-emerald-500/20 border-emerald-500/50 text-emerald-300' : 'bg-stone-950 border-stone-800 text-stone-400 hover:text-white'}`}
                              >
                                ✓ Ada Omzet ({salesTrend7Days.weeksWithOmzetCount})
                              </button>
                            </div>

                            <div className="max-h-56 overflow-y-auto no-scrollbar space-y-1.5">
                              {salesTrend7Days.weeklyOptions
                                .filter(w => !onlyWeeksWithOmzet || w.weekTotal > 0)
                                .map(w => {
                                  const isSelected = w.offset === selectedWeekOffset;
                                  const hasRev = w.weekTotal > 0;
                                  return (
                                    <button
                                      key={w.offset}
                                      type="button"
                                      onClick={() => { setSelectedWeekOffset(w.offset); setShowWeekMenu(false); }}
                                      className={`w-full text-left px-3 py-2 rounded-xl border transition flex items-center justify-between gap-2 ${
                                        isSelected
                                          ? 'bg-brand-gold/15 border-brand-gold/60'
                                          : 'bg-stone-950/70 border-stone-800 hover:border-stone-600'
                                      }`}
                                    >
                                      <div>
                                        <div className="flex items-center gap-1.5">
                                          <span className={`w-2 h-2 rounded-full ${hasRev ? 'bg-emerald-400' : 'bg-stone-600'}`}></span>
                                          <span className="text-[11px] font-bold text-white">{w.rangeLabel}</span>
                                        </div>
                                        <p className="text-[9px] text-stone-400 pl-3.5">
                                          {w.subLabel} {hasRev ? `• ${w.trxCount} transaksi` : '• Tidak ada transaksi'}
                                        </p>
                                      </div>
                                      <span className={`text-[11px] font-extrabold whitespace-nowrap ${hasRev ? 'text-emerald-400' : 'text-stone-500'}`}>
                                        {hasRev ? formatRp(w.weekTotal) : 'Rp0'}
                                      </span>
                                    </button>
                                  );
                                })}
                              {onlyWeeksWithOmzet && salesTrend7Days.weeksWithOmzetCount === 0 && (
                                <p className="text-[11px] text-stone-500 text-center py-4">Belum ada minggu dengan transaksi lunas.</p>
                              )}
                            </div>
                          </div>
                        )}
                      </div>
                    </div>

                    {/* Visual Bar Chart (Sesuai Tanggal & Hari Nyata 7 Hari Terakhir) */}
                    <div className="h-52 w-full flex items-end justify-between gap-2.5 pt-5 pb-2 px-1 border-b border-stone-800">
                      {salesTrend7Days.days.map((item) => {
                        const hasSales = item.val > 0;
                        return (
                          <div
                            key={item.iso}
                            title={`${item.day}, ${item.labelDate}: ${formatRp(item.val)} (${item.trxCount} transaksi lunas)`}
                            className="flex-1 h-full flex flex-col justify-end items-center gap-1 group cursor-pointer"
                          >
                            <span className={`text-[9px] font-bold transition whitespace-nowrap mb-0.5 ${hasSales ? (item.isToday ? 'text-brand-goldLight' : 'text-emerald-300 opacity-90 group-hover:opacity-100') : 'text-stone-600 opacity-0 group-hover:opacity-100'}`}>
                              {hasSales ? formatCompactRp(item.val) : 'Rp0'}
                            </span>
                            <div 
                              style={{ height: `${item.px}px` }} 
                              className={`w-full rounded-t-lg transition-all duration-300 relative ${
                                item.isToday && hasSales
                                  ? 'bg-gradient-to-t from-[#B87B28] via-[#E1B358] to-[#F5D68E] shadow-md shadow-brand-gold/30'
                                  : hasSales
                                    ? 'bg-gradient-to-t from-emerald-700 via-emerald-500 to-brand-mint shadow-sm shadow-emerald-500/20'
                                    : item.isToday
                                      ? 'bg-stone-800 border border-brand-gold/40'
                                      : 'bg-stone-800/80 hover:bg-stone-700'
                              }`}
                            >
                              {item.isToday && (
                                <div className={`absolute -top-1.5 left-1/2 -translate-x-1/2 w-2 h-2 rounded-full shadow-xs ${hasSales ? 'bg-white' : 'bg-brand-gold'}`}></div>
                              )}
                            </div>
                            <div className="text-center leading-tight mt-1">
                              <span className={`text-[10px] font-bold block ${item.isToday ? 'text-brand-gold' : (hasSales ? 'text-emerald-300' : 'text-stone-400')}`}>
                                {item.day}
                              </span>
                              <span className="text-[8px] text-stone-500 block">
                                {item.isToday ? 'Hari Ini' : item.shortDate}
                              </span>
                            </div>
                          </div>
                        );
                      })}
                    </div>

                    <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-stone-400 pt-3">
                      <div className="flex items-center gap-3">
                        <span>Total 7 Hari: <strong className="text-white">{formatRp(salesTrend7Days.weekTotal)}</strong></span>
                        <span>• Rata-rata/Hari: <strong>{formatRp(salesTrend7Days.avgDaily)}</strong></span>
                      </div>
                      {selectedWeekOffset === 0 ? (
                        <span className={salesTrend7Days.todayOmzet > 0 ? 'text-emerald-400 font-bold' : 'text-stone-500 font-medium'}>
                          {salesTrend7Days.todayOmzet > 0
                            ? `Omzet ${salesTrend7Days.todayDayName} (Hari Ini): ${formatRp(salesTrend7Days.todayOmzet)} (${Math.round((salesTrend7Days.todayOmzet / 1500000) * 100)}% Target)`
                            : `Belum ada transaksi lunas hari ini (${salesTrend7Days.todayDayName})`}
                        </span>
                      ) : (
                        <span className={salesTrend7Days.peakDay && salesTrend7Days.peakDay.val > 0 ? 'text-emerald-400 font-bold' : 'text-stone-500 font-medium'}>
                          {salesTrend7Days.peakDay && salesTrend7Days.peakDay.val > 0
                            ? `Puncak Omzet: ${salesTrend7Days.peakDay.day}, ${salesTrend7Days.peakDay.labelDate} (${formatRp(salesTrend7Days.peakDay.val)})`
                            : 'Tidak ada omzet pada minggu ini'}
                        </span>
                      )}
                    </div>
                  </div>

                  {/* 5 Menu Terlaris (Top 5 Real-Time) */}
                  <div className="bg-stone-950/80 border border-stone-800 rounded-2xl p-5 flex flex-col justify-between">
                    <div>
                      <div className="flex items-center justify-between mb-1">
                        <h4 className="text-sm font-extrabold text-white">5 Menu Terlaris (Top 5)</h4>
                        <span className="text-[10px] bg-brand-gold/10 text-brand-gold font-bold px-2 py-0.5 rounded-full border border-brand-gold/20">Live Ranking</span>
                      </div>
                      <p className="text-xs text-stone-400 mb-4">Produk dengan akumulasi pesanan tertinggi</p>
                    </div>

                    <div className="space-y-2.5">
                      {(() => {
                        const itemSales = {};
                        orders.forEach(o => {
                          (o.items || []).forEach(it => {
                            const key = it.nama || 'Menu';
                            if (!itemSales[key]) {
                              itemSales[key] = { name: key, cat: it.sub || 'Menu Terjual', sold: 0, total: 0 };
                            }
                            itemSales[key].sold += (it.qty || 1);
                            itemSales[key].total += (it.qty || 1) * (it.hargaSatuan || 23000);
                          });
                        });

                        const top5 = Object.values(itemSales).sort((a, b) => b.sold - a.sold).slice(0, 5);

                        if (top5.length === 0) {
                          return (
                            <div className="text-center py-8 bg-stone-900/40 rounded-xl border border-dashed border-stone-800 text-stone-400">
                              <span className="text-2xl block mb-1">☕</span>
                              <p className="text-xs font-bold text-stone-300">Belum Ada Transaksi Masuk</p>
                              <p className="text-[10px] text-stone-500 mt-1 max-w-xs mx-auto">
                                Peringkat 5 menu terlaris akan otomatis terisi begitu ada pesanan dari pelanggan.
                              </p>
                            </div>
                          );
                        }

                        return top5.map((prod, idx) => (
                          <div key={idx} className="flex items-center justify-between p-2.5 rounded-xl bg-stone-900/60 border border-stone-800/80 hover:border-brand-gold/40 transition group">
                            <div className="flex items-center gap-2.5">
                              <span className={`w-6 h-6 rounded-lg font-bold text-xs flex items-center justify-center ${idx === 0 ? 'bg-brand-gold text-stone-950 font-black shadow-xs' : (idx === 1 ? 'bg-stone-300 text-stone-900 font-black' : (idx === 2 ? 'bg-amber-700 text-white font-bold' : 'bg-stone-800 text-stone-300'))}`}>
                                {idx + 1}
                              </span>
                              <div>
                                <p className="text-xs font-bold text-white group-hover:text-brand-goldLight transition">{prod.name}</p>
                                <p className="text-[10px] text-stone-400">{prod.cat} • {prod.sold} porsi terjual</p>
                              </div>
                            </div>
                            <span className="text-xs font-extrabold text-brand-goldLight">{formatRp(prod.total)}</span>
                          </div>
                        ));
                      })()}
                    </div>
                  </div>

                </div>

              </div>
            )}

            {/* ============================================================== */}
            {/* 2. ANTREAN KASIR & LIVE POS (FR-20 s/d FR-25)                    */}
            {/* ============================================================== */}
            {adminTab === 'kasir' && (
              <div className="space-y-4">

                {/* TERMINAL VERIFIKASI KODE TUNAI / CASH KASIR */}
                <div className="bg-gradient-to-r from-stone-950 via-stone-900 to-emerald-950/50 border border-brand-mint/40 rounded-2xl p-4 shadow-md">
                  <div className="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                    <div>
                      <h4 className="text-sm font-extrabold text-white flex items-center gap-2">
                        <span>💵</span>
                        <span>Verifikasi Kode Pembayaran Cash (Kasir)</span>
                      </h4>
                      <p className="text-xs text-stone-400">
                        Minta kode <span className="font-mono text-amber-300 font-bold">RR-CASH-XXX</span> dari HP pelanggan, lalu ketikkan di sini agar transaksi menjadi Berhasil &amp; Lunas.
                      </p>
                    </div>
                    <span className="text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 px-2.5 py-1 rounded-full">
                      ⏳ {orders.filter(o => o.statusBayar?.includes('MENUNGGU')).length} Menunggu Verifikasi
                    </span>
                  </div>

                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      handleVerifyCashCode(kasirCashCodeInput);
                    }}
                    className="flex flex-wrap sm:flex-nowrap gap-2"
                  >
                    <input
                      type="text"
                      value={kasirCashCodeInput}
                      onChange={(e) => {
                        setKasirCashCodeInput(e.target.value.toUpperCase());
                        if (kasirCashFeedback.text) setKasirCashFeedback({ text: '', type: '' });
                      }}
                      placeholder="Masukkan Kode Cash pelanggan (cth: RR-CASH-482 atau 482)"
                      className="flex-1 bg-stone-950 border border-stone-700 focus:border-brand-mint rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-white uppercase outline-none placeholder:normal-case placeholder:font-sans placeholder:font-normal placeholder:text-stone-500"
                    />
                    <button
                      type="submit"
                      className="bg-brand-mint hover:bg-emerald-400 text-stone-950 font-extrabold text-xs px-5 py-2.5 rounded-xl shadow-xs transition whitespace-nowrap"
                    >
                      ✓ Verifikasi &amp; Terima Tunai
                    </button>
                  </form>

                  {kasirCashFeedback.text && (
                    <div className={`mt-2.5 px-3 py-2 rounded-xl text-xs font-bold border ${kasirCashFeedback.type === 'success' ? 'bg-emerald-500/15 border-emerald-500/40 text-emerald-300' : 'bg-rose-500/15 border-rose-500/40 text-rose-300'}`}>
                      {kasirCashFeedback.text}
                    </div>
                  )}
                </div>
                
                {/* Order Filter Bar */}
                <div className="flex flex-wrap items-center justify-between gap-3 bg-stone-950/70 p-3 rounded-2xl border border-stone-800">
                  <div className="flex items-center gap-1.5 flex-wrap">
                    {['Semua', 'Perlu Verifikasi', 'Sedang Diracik', 'Siap Diambil', 'Selesai'].map(f => {
                      const count = getFilterCount(f);
                      return (
                        <button 
                          key={f}
                          onClick={() => setOrderFilter(f)}
                          className={`px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 ${orderFilter === f ? 'bg-brand-gold text-stone-900 shadow-sm' : 'bg-stone-900 text-stone-300 hover:bg-stone-800'}`}
                        >
                          <span>{f}</span>
                          <span className={`text-[10px] px-1.5 py-0.5 rounded-full font-extrabold ${orderFilter === f ? 'bg-stone-900/30 text-stone-950' : 'bg-stone-800 text-stone-400'}`}>
                            {count}
                          </span>
                        </button>
                      );
                    })}
                  </div>

                  <span className="text-xs text-stone-400">
                    Menampilkan <strong>{filteredOrders.length}</strong> pesanan
                  </span>
                </div>

                {/* Orders List */}
                {filteredOrders.length === 0 ? (
                  <div className="text-center py-16 bg-stone-950/40 rounded-3xl border border-dashed border-stone-800">
                    <span className="text-4xl block mb-2">📦</span>
                    <p className="text-sm font-bold text-stone-300">Tidak ada pesanan dalam kategori ini</p>
                    <p className="text-xs text-stone-500 mt-1">Pesanan yang dibuat dari aplikasi pelanggan akan langsung muncul di sini.</p>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {filteredOrders.map(ord => (
                      <div key={ord.id} className="bg-stone-950/90 border border-stone-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg hover:border-stone-700 transition">
                        
                        <div>
                          {/* Header Card */}
                          <div className="flex items-start justify-between pb-2.5 border-b border-stone-800 mb-3">
                            <div>
                              <div className="flex items-center gap-2">
                                <span className="font-mono font-bold text-sm text-white">{ord.id}</span>
                                <span className="text-[10px] text-stone-400">• {ord.tanggal}</span>
                              </div>
                              <p className="text-xs font-medium text-stone-300 mt-0.5">👤 {ord.pelanggan || 'Pelanggan Walk-In'}</p>
                            </div>

                            <span className={`text-[10px] font-bold px-2.5 py-1 rounded-full ${ord.status === 'Selesai' ? 'bg-stone-800 text-stone-400' : (ord.status === 'Siap Diambil' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30 animate-pulse')}`}>
                              {ord.status}
                            </span>
                          </div>

                          {/* Moda & Status Bayar */}
                          <div className="flex items-center justify-between text-xs mb-3 bg-stone-900/80 p-2.5 rounded-xl border border-stone-800/80">
                            <div>
                              <span className="text-[10px] text-stone-400 block">Layanan:</span>
                              <strong className="text-white">{ord.moda} ({ord.tujuan})</strong>
                            </div>
                            <div className="text-right">
                              <span className="text-[10px] text-stone-400 block">Metode / Bayar:</span>
                              <span className={`text-[10px] font-bold ${ord.statusBayar?.includes('MENUNGGU') ? 'text-amber-400' : 'text-emerald-400'}`}>
                                {ord.metodeBayar} • {ord.statusBayar}
                              </span>
                            </div>
                          </div>

                          {/* Rincian Items */}
                          <div className="space-y-1.5 mb-3">
                            {(ord.items || []).map((it, i) => (
                              <div key={i} className="flex justify-between text-xs text-stone-300">
                                <span>{it.qty}x {it.nama}</span>
                                <span className="font-mono text-stone-400">{formatRp((it.hargaSatuan || 25000) * it.qty)}</span>
                              </div>
                            ))}
                          </div>
                        </div>

                        {/* Footer Card & Kasir Actions */}
                        <div className="pt-3 border-t border-stone-800 flex flex-col gap-2">
                          <div className="flex justify-between items-center text-sm">
                            <span className="text-stone-400 font-medium">Total Tagihan:</span>
                            <span className="font-black text-brand-goldLight text-base">{formatRp(ord.total)}</span>
                          </div>

                          <div className="flex flex-wrap gap-2 pt-1">
                            {/* Verifikasi Bayar: Jika Tunai/Cash wajib input kode pelanggan terlebih dahulu */}
                            {ord.statusBayar?.includes('MENUNGGU') && (
                              (ord.kodeBayar || ord.metodeBayar === 'CASH' || (ord.metodeBayar || '').toLowerCase().includes('tunai')) ? (
                                <form
                                  onSubmit={(e) => {
                                    e.preventDefault();
                                    handleVerifyCashCode(cardCashInputs[ord.id] || '', ord.id);
                                  }}
                                  className="w-full flex items-center gap-1.5 bg-amber-500/10 border border-amber-500/30 rounded-xl p-1.5"
                                >
                                  <input
                                    type="text"
                                    value={cardCashInputs[ord.id] || ''}
                                    onChange={(e) => setCardCashInputs(prev => ({ ...prev, [ord.id]: e.target.value.toUpperCase() }))}
                                    placeholder="Ketik kode RR-CASH-XXX"
                                    className="flex-1 min-w-0 bg-stone-950 border border-stone-700 focus:border-brand-mint rounded-lg px-2.5 py-1.5 text-xs font-mono font-bold text-white uppercase outline-none placeholder:normal-case placeholder:font-sans placeholder:font-normal placeholder:text-stone-500"
                                  />
                                  <button
                                    type="submit"
                                    className="bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-1.5 px-3 rounded-lg text-xs transition whitespace-nowrap"
                                  >
                                    ✓ Konfirmasi Kode
                                  </button>
                                </form>
                              ) : (
                                <button 
                                  onClick={() => handleVerifyPayment(ord.id)}
                                  className="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-1.5 px-3 rounded-xl text-xs transition"
                                >
                                  ✓ Verifikasi Lunas
                                </button>
                              )
                            )}

                            {/* Alur Dapur */}
                            {ord.status !== 'Selesai' && ord.status !== 'Siap Diambil' && (
                              <button 
                                onClick={() => handleUpdateStatus(ord.id, 'Siap Diambil')}
                                className="flex-1 bg-blue-600 hover:bg-blue-500 text-white font-bold py-1.5 px-3 rounded-xl text-xs transition"
                              >
                                🔔 Siap Diambil
                              </button>
                            )}

                            {ord.status === 'Siap Diambil' && (
                              <button 
                                onClick={() => handleUpdateStatus(ord.id, 'Selesai')}
                                className="flex-1 bg-stone-700 hover:bg-stone-600 text-white font-bold py-1.5 px-3 rounded-xl text-xs transition"
                              >
                                ✅ Tandai Selesai
                              </button>
                            )}

                            {/* Tombol Aktifkan Meja bila tamu Dine In sudah selesai makan */}
                            {ord.moda === 'Dine In' && isTableOccupied && isTableOccupied(ord.tujuan) && (
                              <button
                                onClick={() => handleActivateTableByNo(ord.tujuan)}
                                className="px-3 py-1.5 bg-emerald-500/20 hover:bg-emerald-500 text-emerald-300 hover:text-stone-950 border border-emerald-500/40 font-bold rounded-xl text-xs transition flex items-center gap-1"
                                title={`Aktifkan kembali ${ord.tujuan} agar tersedia`}
                              >
                                <span>🪑 Aktifkan {ord.tujuan}</span>
                              </button>
                            )}

                            {/* Tombol Cetak Struk */}
                            <button 
                              onClick={() => onPrintReceipt(ord)}
                              className="px-3 py-1.5 bg-stone-800 hover:bg-stone-700 text-stone-200 border border-stone-700 font-bold rounded-xl text-xs transition flex items-center gap-1"
                            >
                              <span>🖨️ Struk</span>
                            </button>
                          </div>
                        </div>

                      </div>
                    ))}
                  </div>
                )}

              </div>
            )}

            {/* ============================================================== */}
            {/* 3. KELOLA MENU & STOK (FR-28, FR-29)                           */}
            {/* ============================================================== */}
            {adminTab === 'menu' && (
              <div className="space-y-4">
                
                {/* Header Menu & Tambah */}
                <div className="flex flex-wrap items-center justify-between gap-3 bg-stone-950/70 p-3.5 rounded-2xl border border-stone-800">
                  <div className="flex items-center gap-1.5 overflow-x-auto no-scrollbar max-w-2xl py-1">
                    {['Semua', ...Object.keys(menuData)].map(kat => (
                      <button 
                        key={kat}
                        onClick={() => setMenuFilterKat(kat)}
                        className={`px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap ${menuFilterKat === kat ? 'bg-brand-gold text-stone-900 shadow-sm' : 'bg-stone-900 text-stone-300 hover:bg-stone-800'}`}
                      >
                        {kat}
                      </button>
                    ))}
                  </div>

                  <button 
                    onClick={() => setShowAddMenuModal(true)}
                    className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold px-3.5 py-1.5 rounded-xl text-xs transition flex items-center gap-1 shadow-sm"
                  >
                    <span>+ Tambah Menu Baru</span>
                  </button>
                </div>

                {/* Grid Produk */}
                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
                  {Object.keys(menuData)
                    .filter(kat => menuFilterKat === 'Semua' || menuFilterKat === kat)
                    .flatMap(kat => menuData[kat].map(item => ({ ...item, kategori: kat })))
                    .map(prod => (
                      <div key={prod.id} className="bg-stone-950/90 border border-stone-800 rounded-2xl p-3 flex flex-col justify-between hover:border-stone-700 transition">
                        <div>
                          <div className="relative w-full h-28 rounded-xl overflow-hidden mb-2 bg-stone-900">
                            <img src={prod.gambar || IMAGES.vanillaLatte} alt={prod.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className="w-full h-full object-cover" />
                            <span className="absolute top-1.5 left-1.5 text-[9px] bg-stone-900/80 backdrop-blur-xs text-stone-300 px-2 py-0.5 rounded-md">
                              {prod.kategori}
                            </span>
                            {prod.status === 'HABIS' && (
                              <div className="absolute inset-0 bg-red-950/70 backdrop-blur-xs flex items-center justify-center">
                                <span className="bg-red-600 text-white font-bold text-xs px-2.5 py-1 rounded-lg">STOK HABIS</span>
                              </div>
                            )}
                          </div>

                          <h5 className="font-bold text-sm text-white mb-0.5">{prod.nama}</h5>
                          <p className="font-extrabold text-brand-gold text-xs">{formatRp(prod.harga)}</p>
                        </div>

                        <div className="flex items-center justify-between gap-2 pt-3 border-t border-stone-800 mt-2">
                          <button 
                            onClick={() => handleToggleStock(prod.kategori, prod.id)}
                            className={`flex-1 py-1 px-2 rounded-lg text-[10px] font-bold transition ${prod.status === 'HABIS' ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-600/30' : 'bg-red-600/20 text-red-300 border border-red-500/30 hover:bg-red-600/30'}`}
                          >
                            {prod.status === 'HABIS' ? 'Set: Tersedia' : 'Set: Habis'}
                          </button>

                          <button 
                            onClick={() => handleDeleteProduct(prod.kategori, prod.id)}
                            className="p-1.5 bg-stone-800 hover:bg-red-900/40 text-stone-400 hover:text-red-300 rounded-lg text-xs"
                            title="Hapus Menu"
                          >
                            🗑️
                          </button>
                        </div>
                      </div>
                    ))}
                </div>

              </div>
            )}

            {/* ============================================================== */}
            {/* 4. MANAJEMEN MEJA & CETAK QR MEJA (FR-30)                       */}
            {/* ============================================================== */}
            {adminTab === 'meja' && (
              <div className="space-y-4">
                
                <div className="flex flex-wrap items-center justify-between gap-3 bg-stone-950/70 p-3.5 rounded-2xl border border-stone-800">
                  <div>
                    <h4 className="text-sm font-extrabold text-white">Daftar Meja Gerai (Dine In)</h4>
                    <p className="text-xs text-stone-400">Otomatis terisi saat pelanggan pesan Dine In — klik "Aktifkan Meja" bila tamu sudah selesai</p>
                  </div>
                  <div className="flex items-center gap-2">
                    <span className="text-[11px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 px-2.5 py-1 rounded-xl">
                      🟢 {tables.filter(t => !(isTableOccupied ? isTableOccupied(t.no) : t.status === 'DIGUNAKAN')).length} Tersedia
                    </span>
                    <span className="text-[11px] font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30 px-2.5 py-1 rounded-xl">
                      🔴 {tables.filter(t => (isTableOccupied ? isTableOccupied(t.no) : t.status === 'DIGUNAKAN')).length} Terisi
                    </span>
                    <button 
                      onClick={() => setShowAddTableModal(true)}
                      className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold px-3.5 py-1.5 rounded-xl text-xs transition"
                    >
                      + Tambah Meja
                    </button>
                  </div>
                </div>

                {tables.length === 0 ? (
                  <div className="bg-stone-950/70 border border-stone-800 rounded-2xl p-8 text-center text-stone-400 text-xs">
                    Belum ada meja terdaftar. Klik tombol <strong className="text-brand-mint">+ Tambah Meja</strong> untuk membuat meja baru.
                  </div>
                ) : (
                  <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    {tables.map(tbl => {
                      const occupied = isTableOccupied ? isTableOccupied(tbl.no) : (tbl.status === 'DIGUNAKAN');
                      const activeOrd = orders.find(o => o.moda === 'Dine In' && o.status !== 'Dibatalkan' && ((tbl.active_order && o.id === tbl.active_order) || (o.tujuan && o.tujuan.toLowerCase() === tbl.no.toLowerCase())));
                      return (
                        <div key={tbl.id} className={`bg-stone-950/90 border rounded-2xl p-4 flex flex-col justify-between text-center transition ${occupied ? 'border-rose-500/40 ring-1 ring-rose-500/15' : 'border-stone-800 hover:border-stone-700'}`}>
                          <div>
                            <div className="w-12 h-12 rounded-2xl mx-auto mb-2 bg-stone-900 flex items-center justify-center text-xl">
                              🪑
                            </div>
                            <h5 className="font-black text-base text-white">{tbl.no}</h5>
                            <p className="text-xs text-stone-400 mb-1">{tbl.kapasitas} Kursi</p>
                            
                            <span className={'inline-block text-[10px] font-bold px-2.5 py-0.5 rounded-full ' + (occupied ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30')}>
                              {occupied ? '🔴 DIGUNAKAN' : '🟢 TERSEDIA'}
                            </span>
                            {occupied && (
                              <p className="text-[10px] text-amber-400 font-mono mt-1 font-bold truncate">
                                {tbl.active_order ? ('Tamu: #' + tbl.active_order) : (activeOrd ? ('Tamu: #' + activeOrd.id) : 'Sedang digunakan tamu')}
                              </p>
                            )}
                          </div>

                          <div className="flex gap-2 pt-3 border-t border-stone-800 mt-3">
                            <button 
                              onClick={() => handleToggleTableStatus(tbl.id)}
                              className={'flex-1 py-1.5 font-bold rounded-lg text-[10px] transition ' + (occupied ? 'bg-brand-mint hover:bg-emerald-400 text-stone-950 shadow-xs' : 'bg-stone-800 hover:bg-stone-700 text-stone-300')}
                            >
                              {occupied ? '✓ Aktifkan Meja' : 'Tandai Terisi'}
                            </button>
                            <button 
                              onClick={() => handleDeleteTable(tbl)}
                              className="p-1.5 bg-stone-800 hover:bg-red-900/40 text-stone-400 hover:text-red-300 rounded-lg text-xs transition"
                              title={`Hapus ${tbl.no}`}
                            >
                              🗑️
                            </button>
                          </div>
                        </div>
                      );
                    })}
                  </div>
                )}

              </div>
            )}

            {/* ============================================================== */}
            {/* 5. PROMO & VOUCHER TERPISAH (FR-31)                            */}
            {/* ============================================================== */}
            {adminTab === 'voucher' && (
              <div className="space-y-6">
                
                <div className="flex flex-wrap items-center justify-between gap-3 bg-stone-950/70 p-3.5 rounded-2xl border border-stone-800">
                  <div>
                    <h4 className="text-sm font-extrabold text-white">Manajemen Voucher &amp; Kode Promo</h4>
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    <button 
                      onClick={() => {
                        setNewVoucher({ tipe: 'voucher', code: '', name: '', discType: 'NOMINAL', discNominal: '', minOrder: '', exp: '31 Des 2026' });
                        setShowAddVoucherModal(true);
                      }}
                      className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold px-3.5 py-1.5 rounded-xl text-xs transition shadow-xs"
                    >
                      + Tambah Voucher
                    </button>
                    <button 
                      onClick={() => {
                        setNewVoucher({ tipe: 'promo', code: '', name: '', discType: 'PERSEN', discNominal: '', minOrder: '', exp: '31 Des 2026' });
                        setShowAddVoucherModal(true);
                      }}
                      className="bg-brand-gold hover:bg-amber-400 text-stone-900 font-bold px-3.5 py-1.5 rounded-xl text-xs transition shadow-xs"
                    >
                      + Tambah Kode Promo
                    </button>
                    <button 
                      onClick={() => {
                        setNewPointReward({ name: '', cost: '', jenis_diskon: 'NOMINAL', nilai_diskon: '', min_order: '', desc: '', badge: 'Spesial' });
                        setShowAddPointRewardModal(true);
                      }}
                      className="bg-sky-400 hover:bg-sky-300 text-stone-950 font-bold px-3.5 py-1.5 rounded-xl text-xs transition shadow-xs"
                    >
                      + Tambah Voucher Poin
                    </button>
                  </div>
                </div>

                {/* BAGIAN 1: VOUCHER PELANGGAN */}
                <div>
                  <div className="flex items-center justify-between mb-2.5">
                    <div className="flex items-center gap-2">
                      <span className="text-sm">🎟️</span>
                      <h5 className="text-xs font-extrabold text-white uppercase tracking-wider">Voucher Pelanggan</h5>
                    </div>
                    <span className="text-[10px] text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">
                      {voucherList.filter(v => !v.hidden && v.tipe !== 'promo').length} Voucher
                    </span>
                  </div>
                  <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {voucherList.filter(v => !v.hidden && v.tipe !== 'promo').map(vc => (
                      <div key={vc.id} className="bg-stone-950/90 border border-stone-800 rounded-2xl p-4 flex flex-col justify-between">
                        <div>
                          <div className="flex items-center justify-between mb-2">
                            <span className="font-mono font-black text-brand-mint text-sm bg-emerald-500/10 px-2 py-0.5 rounded-lg border border-emerald-500/20">
                              {vc.code}
                            </span>
                            <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${vc.aktif ? 'bg-emerald-500/20 text-emerald-400' : 'bg-stone-800 text-stone-500'}`}>
                              {vc.aktif ? 'Aktif' : 'Non-aktif'}
                            </span>
                          </div>
                          <h5 className="font-bold text-white text-sm">{vc.name}</h5>
                          <p className="text-xs text-stone-400 mt-1">Min. Belanja: {formatRp(vc.minOrder)}</p>
                          <p className="text-[10px] text-stone-500 mt-0.5">Berlaku s/d: {vc.exp}</p>
                        </div>

                        <div className="pt-3 border-t border-stone-800 mt-3 flex justify-between items-center">
                          <button 
                            onClick={() => handleToggleVoucher(vc.id)}
                            className="text-xs font-bold text-stone-300 hover:text-white underline"
                          >
                            {vc.aktif ? 'Nonaktifkan' : 'Aktifkan'}
                          </button>
                          <span className="text-xs font-bold text-brand-mint">
                            {vc.discNominal ? formatRp(vc.discNominal) : `${vc.discPercent}% OFF`}
                          </span>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>

                {/* BAGIAN 2: KODE PROMO KHUSUS */}
                <div>
                  <div className="flex items-center justify-between mb-2.5">
                    <div className="flex items-center gap-2">
                      <span className="text-sm">🤫</span>
                      <h5 className="text-xs font-extrabold text-amber-300 uppercase tracking-wider">Kode Promo Khusus</h5>
                    </div>
                    <span className="text-[10px] text-amber-300 font-bold bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-500/20">
                      {voucherList.filter(v => v.hidden || v.tipe === 'promo').length} Kode Promo
                    </span>
                  </div>
                  <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {voucherList.filter(v => v.hidden || v.tipe === 'promo').map(vc => (
                      <div key={vc.id} className="bg-stone-950/90 border border-amber-500/30 rounded-2xl p-4 flex flex-col justify-between">
                        <div>
                          <div className="flex items-center justify-between mb-2">
                            <span className="font-mono font-black text-brand-gold text-sm bg-brand-gold/10 px-2 py-0.5 rounded-lg border border-brand-gold/30">
                              {vc.code}
                            </span>
                            <div className="flex items-center gap-1">
                              <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/20">
                                🔒 Tersembunyi
                              </span>
                              <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${vc.aktif ? 'bg-emerald-500/20 text-emerald-400' : 'bg-stone-800 text-stone-500'}`}>
                                {vc.aktif ? 'Aktif' : 'Non-aktif'}
                              </span>
                            </div>
                          </div>
                          <h5 className="font-bold text-white text-sm">{vc.name}</h5>
                          <p className="text-xs text-stone-400 mt-1">Min. Belanja: {formatRp(vc.minOrder)}</p>
                          <p className="text-[10px] text-stone-500 mt-0.5">Hanya bisa dipakai jika pelanggan mengetik kode</p>
                        </div>

                        <div className="pt-3 border-t border-stone-800 mt-3 flex justify-between items-center">
                          <div className="flex items-center gap-3">
                            <button 
                              onClick={() => handleToggleVoucher(vc.id)}
                              className="text-xs font-bold text-stone-300 hover:text-white underline"
                            >
                              {vc.aktif ? 'Nonaktifkan' : 'Aktifkan'}
                            </button>
                            <button
                              onClick={() => {
                                if (navigator.clipboard) navigator.clipboard.writeText(vc.code).catch(()=>{});
                                showToast(`Kode promo "${vc.code}" disalin!`);
                              }}
                              className="text-[10px] font-bold text-amber-300 hover:text-amber-200"
                            >
                              📋 Salin
                            </button>
                          </div>
                          <span className="text-xs font-bold text-brand-goldLight">
                            {vc.discNominal ? formatRp(vc.discNominal) : `${vc.discPercent}% OFF`}
                          </span>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>

                {/* BAGIAN 3: KATALOG VOUCHER TUKAR POIN (LOYALTY MEMBERSHIP) */}
                <div>
                  <div className="flex items-center justify-between mb-2.5">
                    <div className="flex items-center gap-2">
                      <span className="text-sm">🪙</span>
                      <h5 className="text-xs font-extrabold text-sky-300 uppercase tracking-wider">Katalog Voucher Tukar Poin (Menu Loyalty)</h5>
                    </div>
                    <span className="text-[10px] text-sky-300 font-bold bg-sky-500/10 px-2 py-0.5 rounded-full border border-sky-500/20">
                      {pointRewards.length} Voucher Poin
                    </span>
                  </div>
                  <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {pointRewards.map(rw => (
                      <div key={rw.id} className="bg-stone-950/90 border border-sky-500/30 rounded-2xl p-4 flex flex-col justify-between">
                        <div>
                          <div className="flex items-center justify-between mb-2">
                            <span className="font-mono font-black text-sky-300 text-xs bg-sky-500/10 px-2.5 py-0.5 rounded-lg border border-sky-500/30">
                              🪙 {rw.cost} Poin
                            </span>
                            <div className="flex items-center gap-1">
                              <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-stone-800 text-stone-300">
                                {rw.badge || 'Spesial'}
                              </span>
                              <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${rw.aktif !== false ? 'bg-emerald-500/20 text-emerald-400' : 'bg-stone-800 text-stone-500'}`}>
                                {rw.aktif !== false ? 'Aktif' : 'Non-aktif'}
                              </span>
                            </div>
                          </div>
                          <h5 className="font-bold text-white text-sm">{rw.name}</h5>
                          <p className="text-xs text-stone-400 mt-1">{rw.desc}</p>
                        </div>

                        <div className="pt-3 border-t border-stone-800 mt-3 flex justify-between items-center">
                          <button 
                            onClick={() => handleTogglePointReward(rw)}
                            className="text-xs font-bold text-stone-300 hover:text-white underline"
                          >
                            {rw.aktif !== false ? 'Nonaktifkan' : 'Aktifkan'}
                          </button>
                          <span className="text-xs font-bold text-sky-300">
                            {rw.jenis_diskon === 'PERSEN' ? `${rw.nilai_diskon}% OFF` : formatRp(rw.nilai_diskon)}
                          </span>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>

              </div>
            )}

            {/* ============================================================== */}
            {/* 5B. MANAJEMEN PAKET MEMBERSHIP / LANGGANAN                     */}
            {/* ============================================================== */}
            {adminTab === 'membership' && (
              <div className="space-y-5">
                <div className="flex flex-wrap items-center justify-between gap-3 bg-stone-950/70 p-4 rounded-2xl border border-stone-800">
                  <div>
                    <h4 className="text-sm font-extrabold text-white flex items-center gap-2">
                      <span>⭐</span>
                      <span>Manajemen Paket Membership &amp; Langganan</span>
                    </h4>
                    <p className="text-xs text-stone-400 mt-0.5">
                      Tambah atau hapus paket membership yang tampil di tab Katalog Paket aplikasi pelanggan ({subscriptionPackages.length} paket terdaftar).
                    </p>
                  </div>
                  <button
                    onClick={() => setShowAddMembershipModal(true)}
                    className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold px-4 py-2 rounded-xl text-xs transition shadow-xs"
                  >
                    + Tambah Membership
                  </button>
                </div>

                {subscriptionPackages.length === 0 ? (
                  <div className="bg-stone-950/70 border border-dashed border-stone-700 rounded-2xl p-8 text-center">
                    <p className="text-2xl mb-2">⭐</p>
                    <p className="text-sm font-bold text-stone-300">Belum ada paket membership</p>
                    <p className="text-xs text-stone-500 mt-1 mb-4">Klik "+ Tambah Membership" untuk membuat paket langganan baru.</p>
                    <button
                      onClick={() => setShowAddMembershipModal(true)}
                      className="bg-brand-mint text-stone-900 font-bold text-xs px-4 py-2 rounded-xl"
                    >
                      + Tambah Membership
                    </button>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {subscriptionPackages.map(pkg => {
                      const savePct = pkg.hargaCoret > pkg.hargaPaket ? Math.round(((pkg.hargaCoret - pkg.hargaPaket) / pkg.hargaCoret) * 100) : 0;
                      const discountLabel = pkg.discPercent > 0
                        ? `Diskon ${pkg.discPercent}%`
                        : pkg.discNominal > 0
                          ? `Potongan ${formatRp(pkg.discNominal)}`
                          : pkg.freeDelivery
                            ? 'Gratis Ongkir'
                            : 'Harga Member';
                      return (
                        <div key={pkg.db_id || pkg.packageId} className="bg-stone-950/90 border border-emerald-500/30 rounded-2xl p-4 flex flex-col justify-between">
                          <div>
                            <div className="flex items-start justify-between gap-2 mb-2">
                              <div>
                                <div className="flex items-center gap-1.5 flex-wrap mb-1">
                                  <span className="text-[10px] font-bold px-2 py-0.5 rounded-full bg-brand-mint/20 text-brand-mint border border-brand-mint/30">
                                    {pkg.badge}
                                  </span>
                                  <span className="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    🎟️ {discountLabel}
                                  </span>
                                  {savePct > 0 && (
                                    <span className="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300">
                                      Hemat {savePct}%
                                    </span>
                                  )}
                                  {pkg.freeDelivery && (
                                    <span className="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-300">
                                      Gratis Ongkir
                                    </span>
                                  )}
                                  <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${pkg.aktif !== false ? 'bg-emerald-500/20 text-emerald-400' : 'bg-stone-800 text-stone-500'}`}>
                                    {pkg.aktif !== false ? 'Aktif' : 'Non-aktif'}
                                  </span>
                                </div>
                                <h5 className="font-extrabold text-white text-base">{pkg.name}</h5>
                              </div>
                              <div className="text-right flex-shrink-0">
                                <p className="text-[11px] text-stone-500 line-through">{formatRp(pkg.hargaCoret)}</p>
                                <p className="text-sm font-black text-brand-mint">
                                  {formatRp(pkg.hargaPaket)}
                                  <span className="text-[10px] font-normal text-stone-400">{pkg.periodLabel}</span>
                                </p>
                              </div>
                            </div>

                            <p className="text-xs text-stone-300 bg-stone-900 border border-stone-800 rounded-xl px-3 py-2 mb-2.5">
                              🎁 {pkg.benefitText}
                            </p>

                            <div className="grid grid-cols-3 gap-2 text-[11px] mb-2.5">
                              <div className="bg-amber-500/10 border border-amber-500/20 rounded-xl px-2.5 py-1.5">
                                <span className="text-amber-300/80 block text-[9px]">Voucher Klaim</span>
                                <span className="font-extrabold text-amber-200">{discountLabel}</span>
                              </div>
                              <div className="bg-stone-900/80 border border-stone-800 rounded-xl px-2.5 py-1.5">
                                <span className="text-stone-500 block text-[9px]">Masa Berlaku</span>
                                <span className="font-bold text-stone-200">{pkg.durationDays} Hari</span>
                              </div>
                              <div className="bg-stone-900/80 border border-stone-800 rounded-xl px-2.5 py-1.5">
                                <span className="text-stone-500 block text-[9px]">Kuota Klaim</span>
                                <span className="font-bold text-stone-200">{pkg.kuotaTotal} {pkg.kuotaUnit}</span>
                              </div>
                            </div>

                            <p className="text-[11px] text-stone-400 leading-snug">
                              <span className="font-bold text-stone-300">Menu berlaku:</span> {pkg.menusText}
                            </p>
                          </div>

                          <div className="pt-3 border-t border-stone-800 mt-3 flex justify-between items-center gap-2">
                            <button
                              onClick={() => handleToggleMembership(pkg)}
                              className="text-xs font-bold text-stone-300 hover:text-white underline"
                            >
                              {pkg.aktif !== false ? 'Nonaktifkan' : 'Aktifkan'}
                            </button>
                            <button
                              onClick={() => handleDeleteMembership(pkg)}
                              className="bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white border border-rose-500/30 font-bold text-xs px-3 py-1.5 rounded-lg transition"
                            >
                              🗑️ Hapus Paket
                            </button>
                          </div>
                        </div>
                      );
                    })}
                  </div>
                )}
              </div>
            )}

            {/* ============================================================== */}
            {/* 6. LAPORAN & EKSPOR CSV (FR-26, FR-33)                         */}
            {/* ============================================================== */}
            {adminTab === 'laporan' && (
              <div className="space-y-4">
                
                <div className="flex flex-wrap items-center justify-between gap-3 bg-stone-950/70 p-4 rounded-2xl border border-stone-800">
                  <div>
                    <h4 className="text-sm font-extrabold text-white">Laporan Rekapitulasi Penjualan</h4>
                    <p className="text-xs text-stone-400">Daftar transaksi kasir terintegrasi dengan opsi unduh spreadsheet CSV</p>
                  </div>

                  <div className="flex gap-2">
                    <button 
                      onClick={handleExportCSV}
                      className="bg-brand-gold hover:bg-brand-goldDark text-stone-900 font-bold px-4 py-2 rounded-xl text-xs transition flex items-center gap-1.5 shadow-md"
                    >
                      <span>📥 Ekspor ke CSV / Excel</span>
                    </button>
                    <button 
                      onClick={() => window.print()}
                      className="bg-stone-800 hover:bg-stone-700 text-stone-200 font-bold px-3 py-2 rounded-xl text-xs transition"
                    >
                      🖨️ Cetak Rekap
                    </button>
                  </div>
                </div>

                {/* Tabel Laporan */}
                <div className="bg-stone-950/90 border border-stone-800 rounded-2xl overflow-hidden">
                  <div className="overflow-x-auto">
                    <table className="w-full text-left text-xs text-stone-300">
                      <thead className="bg-stone-900 text-stone-400 text-[10px] uppercase font-bold border-b border-stone-800">
                        <tr>
                          <th className="p-3">Kode Order</th>
                          <th className="p-3">Waktu</th>
                          <th className="p-3">Pelanggan</th>
                          <th className="p-3">Moda</th>
                          <th className="p-3">Metode Bayar</th>
                          <th className="p-3">Total Belanja</th>
                          <th className="p-3">Status</th>
                          <th className="p-3 text-right">Aksi</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-stone-800/60 font-mono">
                        {orders.map((ord, idx) => (
                          <tr key={idx} className="hover:bg-stone-900/40 transition">
                            <td className="p-3 font-bold text-white">{ord.id}</td>
                            <td className="p-3 text-stone-400">{ord.tanggal}</td>
                            <td className="p-3 font-sans text-stone-200">{ord.pelanggan || 'Nabila'}</td>
                            <td className="p-3 font-sans">{ord.moda}</td>
                            <td className="p-3 font-sans">
                              <span className="text-brand-mint font-bold">{ord.metodeBayar}</span>
                            </td>
                            <td className="p-3 font-bold text-brand-goldLight">{formatRp(ord.total)}</td>
                            <td className="p-3 font-sans">
                              <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${ord.status === 'Selesai' ? 'bg-stone-800 text-stone-400' : 'bg-emerald-500/20 text-emerald-400'}`}>
                                {ord.status}
                              </span>
                            </td>
                            <td className="p-3 text-right font-sans">
                              <button 
                                onClick={() => onPrintReceipt(ord)}
                                className="text-xs text-brand-gold hover:underline font-bold"
                              >
                                Struk
                              </button>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>

              </div>
            )}

          </div>

          {/* ============================================================== */}
          {/* MODALS UNTUK FITUR TAMBAH DATA ADMIN                            */}
          {/* ============================================================== */}

          {/* Modal Tambah Menu Baru */}
          {showAddMenuModal && (
            <div className="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-700 rounded-3xl p-5 max-w-md w-full text-white shadow-2xl">
                <h4 className="text-base font-extrabold mb-3">Tambah Menu Baru</h4>
                <form onSubmit={handleAddMenuSubmit} className="space-y-3 text-xs">
                  <div>
                    <label className="text-stone-400 block mb-1">Nama Produk:</label>
                    <input 
                      type="text" 
                      value={newMenu.nama}
                      onChange={(e) => setNewMenu({ ...newMenu, nama: e.target.value })}
                      placeholder="Contoh: Caramel Macchiato" 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div>
                    <label className="text-stone-400 block mb-1">Kategori:</label>
                    <select 
                      value={newMenu.kategori}
                      onChange={(e) => setNewMenu({ ...newMenu, kategori: e.target.value })}
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    >
                      {Object.keys(menuData).map(k => (
                        <option key={k} value={k}>{k}</option>
                      ))}
                    </select>
                  </div>
                  <div>
                    <label className="text-stone-400 block mb-1">Harga (Rp):</label>
                    <input 
                      type="number" 
                      value={newMenu.harga}
                      onChange={(e) => setNewMenu({ ...newMenu, harga: e.target.value })}
                      placeholder="25000" 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div>
                    <div className="flex items-center justify-between mb-1">
                      <label className="text-stone-400">URL Foto Produk (atau Upload):</label>
                      {newMenu.gambar && (
                        <button
                          type="button"
                          onClick={() => { setNewMenu({ ...newMenu, gambar: '' }); setMenuImgPreviewError(false); }}
                          className="text-[10px] text-amber-300 hover:underline font-bold"
                        >
                          Kosongkan
                        </button>
                      )}
                    </div>
                    <input 
                      type="text" 
                      value={newMenu.gambar}
                      onChange={(e) => {
                        setMenuImgPreviewError(false);
                        setNewMenu({ ...newMenu, gambar: normalizeMenuImageUrl(e.target.value) });
                      }}
                      placeholder="Tempel link gambar langsung (.jpg / .png) atau biarkan kosong"
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                    <div className="mt-2 flex items-center gap-2">
                      <label className="cursor-pointer bg-stone-800 hover:bg-stone-700 border border-stone-600 text-stone-200 px-3 py-1.5 rounded-xl text-[11px] font-bold transition inline-flex items-center gap-1.5">
                        <span>📁 Pilih Foto dari Laptop</span>
                        <input type="file" accept="image/*" onChange={handleMenuImageFileChange} className="hidden" />
                      </label>
                      <button
                        type="button"
                        onClick={() => { setMenuImgPreviewError(false); setNewMenu({ ...newMenu, gambar: IMAGES.vanillaLatte }); }}
                        className="bg-stone-800/70 hover:bg-stone-700 border border-stone-700 text-stone-300 px-2.5 py-1.5 rounded-xl text-[11px] font-medium"
                      >
                        Foto Default
                      </button>
                    </div>
                    {newMenu.gambar && (
                      <div className="mt-2.5 bg-stone-950/70 border border-stone-800 rounded-xl p-2 flex items-center gap-3">
                        {!menuImgPreviewError ? (
                          <img
                            src={normalizeMenuImageUrl(newMenu.gambar)}
                            alt="Preview Menu"
                            referrerPolicy="no-referrer"
                            onLoad={() => setMenuImgPreviewError(false)}
                            onError={() => setMenuImgPreviewError(true)}
                            className="w-12 h-12 rounded-lg object-cover bg-stone-900 flex-shrink-0 border border-stone-700"
                          />
                        ) : (
                          <div className="w-12 h-12 rounded-lg bg-rose-950/60 border border-rose-500/40 flex items-center justify-center text-lg flex-shrink-0">⚠️</div>
                        )}
                        <div className="min-w-0">
                          {menuImgPreviewError ? (
                            <p className="text-[10px] text-rose-300 font-semibold leading-snug">
                              URL gambar gagal dimuat! Pastikan link berujung file gambar (klik kanan gambar di Google/Web → <strong>Copy image address</strong>), atau pilih foto langsung dari laptop.
                            </p>
                          ) : (
                            <p className="text-[10px] text-emerald-300 font-semibold">
                              ✓ Preview gambar siap ditampilkan.
                            </p>
                          )}
                        </div>
                      </div>
                    )}
                  </div>
                  <div className="flex gap-2 pt-3">
                    <button type="submit" className="flex-1 bg-brand-gold text-stone-900 font-bold py-2.5 rounded-xl">Simpan Menu</button>
                    <button type="button" onClick={() => { setShowAddMenuModal(false); setMenuImgPreviewError(false); }} className="px-4 bg-stone-800 text-stone-400 rounded-xl">Batal</button>
                  </div>
                </form>
              </div>
            </div>
          )}

          {/* Modal Tambah Voucher / Kode Promo Terpisah */}
          {showAddVoucherModal && (
            <div className="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-700 rounded-3xl p-5 max-w-md w-full text-white shadow-2xl">
                <div className="flex items-center justify-between mb-3">
                  <h4 className="text-base font-extrabold">
                    {newVoucher.tipe === 'promo' ? '🤫 Tambah Kode Promo' : '🎟️ Tambah Voucher Pelanggan'}
                  </h4>
                  <button type="button" onClick={() => setShowAddVoucherModal(false)} className="text-stone-400 hover:text-white text-sm font-bold">✕</button>
                </div>

                {/* Pilihan Mode: Voucher vs Promo */}
                <div className="grid grid-cols-2 gap-2 p-1 bg-stone-950 rounded-xl border border-stone-800 mb-3 text-xs font-bold">
                  <button
                    type="button"
                    onClick={() => setNewVoucher({ ...newVoucher, tipe: 'voucher' })}
                    className={`py-2 rounded-lg transition ${newVoucher.tipe === 'voucher' ? 'bg-brand-mint text-stone-900' : 'text-stone-400 hover:text-white'}`}
                  >
                    🎟️ Voucher
                  </button>
                  <button
                    type="button"
                    onClick={() => setNewVoucher({ ...newVoucher, tipe: 'promo' })}
                    className={`py-2 rounded-lg transition ${newVoucher.tipe === 'promo' ? 'bg-brand-gold text-stone-900' : 'text-stone-400 hover:text-white'}`}
                  >
                    🤫 Kode Promo
                  </button>
                </div>

                <form onSubmit={handleAddVoucherSubmit} className="space-y-3 text-xs">
                  <div>
                    <label className="text-stone-400 block mb-1">Kode {newVoucher.tipe === 'promo' ? 'Promo' : 'Voucher'}:</label>
                    <input 
                      type="text" 
                      value={newVoucher.code}
                      onChange={(e) => setNewVoucher({ ...newVoucher, code: e.target.value.toUpperCase() })}
                      placeholder={newVoucher.tipe === 'promo' ? 'Contoh: PROMO50 / VIP10K' : 'Contoh: HEMAT30K'} 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white uppercase font-mono font-bold outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div>
                    <label className="text-stone-400 block mb-1">Nama / Keterangan:</label>
                    <input 
                      type="text" 
                      value={newVoucher.name}
                      onChange={(e) => setNewVoucher({ ...newVoucher, name: e.target.value })}
                      placeholder={newVoucher.tipe === 'promo' ? 'Contoh: Promo Spesial Akhir Pekan' : 'Contoh: Voucher Hemat Pelanggan'} 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Jenis Diskon:</label>
                      <select
                        value={newVoucher.discType}
                        onChange={(e) => setNewVoucher({ ...newVoucher, discType: e.target.value })}
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                      >
                        <option value="NOMINAL">Potongan Rp</option>
                        <option value="PERSEN">Persen (%)</option>
                      </select>
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">{newVoucher.discType === 'PERSEN' ? 'Diskon (%)' : 'Potongan (Rp)'}:</label>
                      <input 
                        type="number" 
                        value={newVoucher.discNominal}
                        onChange={(e) => setNewVoucher({ ...newVoucher, discNominal: e.target.value })}
                        placeholder={newVoucher.discType === 'PERSEN' ? '25' : '20000'} 
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                      />
                    </div>
                  </div>
                  <div>
                    <label className="text-stone-400 block mb-1">Min. Belanja (Rp):</label>
                    <input 
                      type="number" 
                      value={newVoucher.minOrder}
                      onChange={(e) => setNewVoucher({ ...newVoucher, minOrder: e.target.value })}
                      placeholder="0 (kosongkan jika tanpa minimal)" 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div className="flex gap-2 pt-2">
                    <button type="submit" className={`flex-1 font-bold py-2.5 rounded-xl text-stone-900 ${newVoucher.tipe === 'promo' ? 'bg-brand-gold hover:bg-amber-400' : 'bg-brand-mint hover:bg-emerald-400'}`}>
                      {newVoucher.tipe === 'promo' ? 'Terbitkan Kode Promo' : 'Terbitkan Voucher'}
                    </button>
                    <button type="button" onClick={() => setShowAddVoucherModal(false)} className="px-4 bg-stone-800 text-stone-400 rounded-xl">Batal</button>
                  </div>
                </form>
              </div>
            </div>
          )}

          {/* Modal Tambah Voucher Poin (Loyalty Membership) */}
          {showAddPointRewardModal && (
            <div className="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-700 rounded-3xl p-5 max-w-md w-full text-white shadow-2xl">
                <div className="flex items-center justify-between mb-3">
                  <h4 className="text-base font-extrabold text-sky-300">🪙 Tambah Voucher Poin</h4>
                  <button type="button" onClick={() => setShowAddPointRewardModal(false)} className="text-stone-400 hover:text-white text-sm font-bold">✕</button>
                </div>

                <p className="text-[10px] text-stone-400 mb-3 bg-stone-950/60 px-3 py-2 rounded-xl border border-stone-800">
                  🎁 Voucher ini muncul di halaman <strong>Loyalty Membership → Tukar Poin jadi Voucher</strong> untuk ditukarkan pelanggan menggunakan Rasa Point mereka.
                </p>

                <form onSubmit={handleAddPointRewardSubmit} className="space-y-3 text-xs">
                  <div>
                    <label className="text-stone-400 block mb-1">Nama Voucher Poin:</label>
                    <input 
                      type="text" 
                      value={newPointReward.name}
                      onChange={(e) => setNewPointReward({ ...newPointReward, name: e.target.value })}
                      placeholder="Contoh: Voucher Potongan Rp 15.000" 
                      required
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-sky-400"
                    />
                  </div>
                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Butuh Berapa Poin:</label>
                      <input 
                        type="number" 
                        value={newPointReward.cost}
                        onChange={(e) => setNewPointReward({ ...newPointReward, cost: e.target.value })}
                        placeholder="Contoh: 250" 
                        required
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white font-mono font-bold outline-none focus:border-sky-400"
                      />
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">Label Badge:</label>
                      <input 
                        type="text" 
                        value={newPointReward.badge}
                        onChange={(e) => setNewPointReward({ ...newPointReward, badge: e.target.value })}
                        placeholder="Hemat / Populer / VIP" 
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-sky-400"
                      />
                    </div>
                  </div>
                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Jenis Diskon:</label>
                      <select
                        value={newPointReward.jenis_diskon}
                        onChange={(e) => setNewPointReward({ ...newPointReward, jenis_diskon: e.target.value })}
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-sky-400"
                      >
                        <option value="NOMINAL">Potongan Rp</option>
                        <option value="PERSEN">Persen (%)</option>
                      </select>
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">{newPointReward.jenis_diskon === 'PERSEN' ? 'Diskon (%)' : 'Potongan (Rp)'}:</label>
                      <input 
                        type="number" 
                        value={newPointReward.nilai_diskon}
                        onChange={(e) => setNewPointReward({ ...newPointReward, nilai_diskon: e.target.value })}
                        placeholder={newPointReward.jenis_diskon === 'PERSEN' ? '20' : '15000'} 
                        required
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-sky-400"
                      />
                    </div>
                  </div>
                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Min. Belanja (Rp):</label>
                      <input 
                        type="number" 
                        value={newPointReward.min_order}
                        onChange={(e) => setNewPointReward({ ...newPointReward, min_order: e.target.value })}
                        placeholder="0" 
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-sky-400"
                      />
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">Keterangan (Opsional):</label>
                      <input 
                        type="text" 
                        value={newPointReward.desc}
                        onChange={(e) => setNewPointReward({ ...newPointReward, desc: e.target.value })}
                        placeholder="Min. belanja Rp 25rb" 
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-sky-400"
                      />
                    </div>
                  </div>
                  <div className="flex gap-2 pt-2">
                    <button type="submit" className="flex-1 bg-sky-400 hover:bg-sky-300 text-stone-950 font-bold py-2.5 rounded-xl">Simpan Voucher Poin</button>
                    <button type="button" onClick={() => setShowAddPointRewardModal(false)} className="px-4 bg-stone-800 text-stone-400 rounded-xl">Batal</button>
                  </div>
                </form>
              </div>
            </div>
          )}

          {/* Modal Tambah Paket Membership / Langganan */}
          {showAddMembershipModal && (
            <div className="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-700 rounded-3xl p-5 max-w-md w-full text-white shadow-2xl max-h-[90vh] overflow-y-auto no-scrollbar">
                <div className="flex items-center justify-between mb-3">
                  <h4 className="text-base font-extrabold text-brand-mint">⭐ Tambah Paket Membership</h4>
                  <button type="button" onClick={() => setShowAddMembershipModal(false)} className="text-stone-400 hover:text-white text-sm font-bold">✕</button>
                </div>

                <form onSubmit={handleAddMembershipSubmit} className="space-y-3 text-xs">
                  <div>
                    <label className="text-stone-400 block mb-1">Nama Paket Membership:</label>
                    <input
                      type="text"
                      value={newMembership.name}
                      onChange={(e) => setNewMembership({ ...newMembership, name: e.target.value })}
                      placeholder="Contoh: Member VIP Bulanan / Coffee Pass 8 Cup"
                      required
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Harga Paket (Rp):</label>
                      <input
                        type="number"
                        value={newMembership.hargaPaket}
                        onChange={(e) => setNewMembership({ ...newMembership, hargaPaket: e.target.value })}
                        placeholder="29000"
                        required
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white font-bold outline-none focus:border-brand-mint"
                      />
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">Harga Coret / Normal (Rp):</label>
                      <input
                        type="number"
                        value={newMembership.hargaCoret}
                        onChange={(e) => setNewMembership({ ...newMembership, hargaCoret: e.target.value })}
                        placeholder="65000"
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Label Badge:</label>
                      <input
                        type="text"
                        value={newMembership.badge}
                        onChange={(e) => setNewMembership({ ...newMembership, badge: e.target.value })}
                        placeholder="Member VIP / Populer"
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      />
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">Label Periode:</label>
                      <input
                        type="text"
                        value={newMembership.periodLabel}
                        onChange={(e) => setNewMembership({ ...newMembership, periodLabel: e.target.value })}
                        placeholder="/bulan atau /5 cup"
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-3 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Masa (Hari):</label>
                      <input
                        type="number"
                        value={newMembership.durationDays}
                        onChange={(e) => setNewMembership({ ...newMembership, durationDays: e.target.value })}
                        required
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      />
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">Jatah Kuota:</label>
                      <input
                        type="number"
                        value={newMembership.kuotaTotal}
                        onChange={(e) => setNewMembership({ ...newMembership, kuotaTotal: e.target.value })}
                        required
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      />
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">Satuan Kuota:</label>
                      <select
                        value={newMembership.kuotaUnit}
                        onChange={(e) => setNewMembership({ ...newMembership, kuotaUnit: e.target.value })}
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      >
                        <option value="Cup">Cup</option>
                        <option value="Transaksi">Transaksi</option>
                        <option value="Paket">Paket</option>
                      </select>
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="text-stone-400 block mb-1">Jenis Diskon Klaim:</label>
                      <select
                        value={newMembership.discType}
                        onChange={(e) => setNewMembership({ ...newMembership, discType: e.target.value })}
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      >
                        <option value="PERSEN">Persen (%)</option>
                        <option value="NOMINAL">Potongan Rp</option>
                      </select>
                    </div>
                    <div>
                      <label className="text-stone-400 block mb-1">{newMembership.discType === 'PERSEN' ? 'Nilai Diskon (%)' : 'Potongan (Rp)'}:</label>
                      <input
                        type="number"
                        value={newMembership.discValue}
                        onChange={(e) => setNewMembership({ ...newMembership, discValue: e.target.value })}
                        placeholder={newMembership.discType === 'PERSEN' ? '30' : '20000'}
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-2 items-center">
                    <div>
                      <label className="text-stone-400 block mb-1">Kategori Filter Menu:</label>
                      <select
                        value={newMembership.filterCategory}
                        onChange={(e) => setNewMembership({ ...newMembership, filterCategory: e.target.value })}
                        className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                      >
                        <option value="Teman Rasa">Teman Rasa (Kopi)</option>
                        <option value="Segar Rasa">Segar Rasa (Teh & Segar)</option>
                        <option value="Tanpa Ragu">Tanpa Ragu (Non-Kopi)</option>
                        <option value="Rasa Utama">Rasa Utama (Makanan)</option>
                        <option value="Kunyah Rasa">Kunyah Rasa (Snack)</option>
                        <option value="Combo Hemat">Combo Hemat</option>
                      </select>
                    </div>
                    <label className="flex items-center gap-2 bg-stone-800/80 border border-stone-700 rounded-xl px-3 py-2.5 mt-4 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={newMembership.freeDelivery}
                        onChange={(e) => setNewMembership({ ...newMembership, freeDelivery: e.target.checked })}
                        className="accent-emerald-400 w-4 h-4"
                      />
                      <span className="font-bold text-emerald-300">🚚 Gratis Ongkir</span>
                    </label>
                  </div>

                  <div>
                    <div className="flex items-center justify-between mb-1.5">
                      <label className="text-stone-400 font-bold">Menu yang Dipotong Promo:</label>
                      <span className="text-[10px] font-bold text-brand-mint">
                        {newMembership.allMenus ? 'Semua Menu Aktif' : `${newMembership.selectedMenus.length} Menu Dipilih`}
                      </span>
                    </div>

                    {/* Toggle Mode Semua Menu vs Pilih Menu Tertentu */}
                    <div className="grid grid-cols-2 gap-2 mb-2">
                      <button
                        type="button"
                        onClick={() => setNewMembership(prev => ({ ...prev, allMenus: true }))}
                        className={`py-2 px-2.5 rounded-xl border text-[11px] font-bold transition ${
                          newMembership.allMenus
                            ? 'bg-brand-mint/20 border-brand-mint text-brand-mint'
                            : 'bg-stone-800 border-stone-700 text-stone-400 hover:text-white'
                        }`}
                      >
                        🌟 Semua Menu
                      </button>
                      <button
                        type="button"
                        onClick={() => setNewMembership(prev => ({ ...prev, allMenus: false }))}
                        className={`py-2 px-2.5 rounded-xl border text-[11px] font-bold transition ${
                          !newMembership.allMenus
                            ? 'bg-brand-mint/20 border-brand-mint text-brand-mint'
                            : 'bg-stone-800 border-stone-700 text-stone-400 hover:text-white'
                        }`}
                      >
                        🎯 Pilih Menu Tertentu
                      </button>
                    </div>

                    {!newMembership.allMenus && (
                      <div className="bg-stone-950/80 border border-stone-700 rounded-2xl p-2.5 space-y-2">
                        {/* Filter Kategori Picker */}
                        <div className="flex items-center gap-1 overflow-x-auto no-scrollbar pb-1">
                          {['Semua', ...Object.keys(menuData)].map(kat => (
                            <button
                              key={kat}
                              type="button"
                              onClick={() => setMembershipPickerKat(kat)}
                              className={`px-2 py-1 rounded-lg text-[10px] font-bold whitespace-nowrap transition ${
                                membershipPickerKat === kat
                                  ? 'bg-brand-mint text-stone-950'
                                  : 'bg-stone-800 text-stone-400 hover:text-white'
                              }`}
                            >
                              {kat}
                            </button>
                          ))}
                        </div>

                        {/* Aksi Cepat Pilih Semua / Reset */}
                        <div className="flex items-center justify-between text-[10px] px-0.5">
                          <button
                            type="button"
                            onClick={() => {
                              const visibleProds = membershipPickerKat === 'Semua'
                                ? Object.values(menuData).flat()
                                : (menuData[membershipPickerKat] || []);
                              const visibleNames = visibleProds.map(p => p.nama);
                              setNewMembership(prev => ({
                                ...prev,
                                selectedMenus: [...new Set([...prev.selectedMenus, ...visibleNames])]
                              }));
                            }}
                            className="text-brand-mint font-bold hover:underline"
                          >
                            ✓ Pilih Semua di {membershipPickerKat}
                          </button>
                          {newMembership.selectedMenus.length > 0 && (
                            <button
                              type="button"
                              onClick={() => setNewMembership(prev => ({ ...prev, selectedMenus: [] }))}
                              className="text-rose-400 font-bold hover:underline"
                            >
                              Reset ({newMembership.selectedMenus.length})
                            </button>
                          )}
                        </div>

                        {/* Daftar Checkbox Menu Otomatis */}
                        <div className="max-h-36 overflow-y-auto no-scrollbar grid grid-cols-2 gap-1.5">
                          {(membershipPickerKat === 'Semua'
                            ? Object.values(menuData).flat()
                            : (menuData[membershipPickerKat] || [])
                          ).map(prod => {
                            const isPicked = newMembership.selectedMenus.includes(prod.nama);
                            return (
                              <button
                                key={prod.id}
                                type="button"
                                onClick={() => {
                                  setNewMembership(prev => ({
                                    ...prev,
                                    selectedMenus: prev.selectedMenus.includes(prod.nama)
                                      ? prev.selectedMenus.filter(n => n !== prod.nama)
                                      : [...prev.selectedMenus, prod.nama]
                                  }));
                                }}
                                className={`flex items-center justify-between gap-1 px-2 py-1.5 rounded-xl border text-left transition ${
                                  isPicked
                                    ? 'bg-emerald-500/20 border-emerald-400 text-emerald-200'
                                    : 'bg-stone-900 border-stone-800 text-stone-300 hover:border-stone-600'
                                }`}
                              >
                                <span className="text-[10px] font-bold truncate">
                                  {isPicked ? '✓ ' : '+ '}{prod.nama}
                                </span>
                                <span className="text-[9px] text-stone-400 flex-shrink-0">{formatRp(prod.harga)}</span>
                              </button>
                            );
                          })}
                        </div>
                      </div>
                    )}
                  </div>

                  <div>
                    <label className="text-stone-400 block mb-1">Keterangan Manfaat (Opsional):</label>
                    <input
                      type="text"
                      value={newMembership.benefitText}
                      onChange={(e) => setNewMembership({ ...newMembership, benefitText: e.target.value })}
                      placeholder="Otomatis terisi jika dikosongkan"
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div className="flex gap-2 pt-2">
                    <button type="submit" className="flex-1 bg-brand-mint hover:bg-emerald-400 text-stone-950 font-bold py-2.5 rounded-xl">Simpan Membership</button>
                    <button type="button" onClick={() => setShowAddMembershipModal(false)} className="px-4 bg-stone-800 text-stone-400 rounded-xl">Batal</button>
                  </div>
                </form>
              </div>
            </div>
          )}

          {/* Modal Tambah Meja */}
          {showAddTableModal && (
            <div className="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-700 rounded-3xl p-5 max-w-sm w-full text-white shadow-2xl">
                <h4 className="text-base font-extrabold mb-3">Tambah Meja Gerai</h4>
                <form onSubmit={handleAddTableSubmit} className="space-y-3 text-xs">
                  <div>
                    <label className="text-stone-400 block mb-1">Nomor / Nama Meja:</label>
                    <input 
                      type="text" 
                      value={newTable.no}
                      onChange={(e) => setNewTable({ ...newTable, no: e.target.value })}
                      placeholder="Contoh: 09 atau Meja 09" 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div>
                    <label className="text-stone-400 block mb-1">Kapasitas Kursi:</label>
                    <input 
                      type="number" 
                      min="1"
                      max="20"
                      value={newTable.kapasitas}
                      onChange={(e) => setNewTable({ ...newTable, kapasitas: e.target.value })}
                      placeholder="4" 
                      className="w-full bg-stone-800 border border-stone-700 rounded-xl p-2.5 text-white outline-none focus:border-brand-gold"
                    />
                  </div>
                  <div className="flex gap-2 pt-3">
                    <button type="submit" className="flex-1 bg-brand-mint text-stone-900 font-bold py-2.5 rounded-xl">Simpan Meja</button>
                    <button type="button" onClick={() => setShowAddTableModal(false)} className="px-4 bg-stone-800 text-stone-400 rounded-xl">Batal</button>
                  </div>
                </form>
              </div>
            </div>
          )}

          {/* Modal Daftar Akun Pelanggan Terdaftar */}
          {showCustomerModal && (
            <div className="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-800 rounded-3xl max-w-2xl w-full p-6 text-white shadow-2xl flex flex-col max-h-[90vh]">
                <div className="flex items-start justify-between pb-3 border-b border-stone-800">
                  <div>
                    <div className="flex items-center gap-2">
                      <span className="text-xl">👥</span>
                      <h4 className="text-base font-extrabold text-white">Daftar Pelanggan Terdaftar (Member)</h4>
                      <span className="bg-blue-500/20 text-blue-400 border border-blue-500/30 text-[10px] font-bold px-2 py-0.5 rounded-full">
                        {customerList.length > 0 ? customerList.length : 4} Akun Aktif
                      </span>
                    </div>
                    <p className="text-xs text-stone-400 mt-1">
                      Data akun pelanggan yang telah mendaftar di sistem Ruang Rasa & mengumpulkan Taste Point.
                    </p>
                  </div>
                  <button 
                    onClick={() => setShowCustomerModal(false)}
                    className="w-8 h-8 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-400 hover:text-white flex items-center justify-center font-bold text-xs"
                  >
                    ✕
                  </button>
                </div>

                <div className="overflow-y-auto no-scrollbar py-3 flex-1 space-y-2.5">
                  {customerList.length === 0 ? (
                    <div className="text-center py-12 bg-stone-950/60 rounded-2xl border border-dashed border-stone-800 text-stone-400">
                      <span className="text-3xl block mb-2">👥</span>
                      <p className="text-sm font-bold text-stone-300">Belum Ada Pelanggan Terdaftar</p>
                      <p className="text-xs text-stone-500 mt-1 max-w-sm mx-auto">
                        Akun yang didaftarkan melalui menu registrasi di aplikasi pelanggan akan langsung muncul di sini secara real-time.
                      </p>
                    </div>
                  ) : (
                    customerList.map((cust, idx) => (
                    <div key={idx} className="bg-stone-950/80 border border-stone-800/90 rounded-2xl p-3.5 flex flex-wrap items-center justify-between gap-3 hover:border-stone-700 transition">
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-600 to-amber-800 flex items-center justify-center font-bold text-white shadow-xs">
                          {(cust.nama || 'P').charAt(0).toUpperCase()}
                        </div>
                        <div>
                          <div className="flex items-center gap-2">
                            <span className="font-bold text-white text-sm">{cust.nama}</span>
                            <span className="text-[10px] bg-stone-800 text-stone-400 font-mono px-1.5 py-0.5 rounded">
                              ID: #{cust.id_pelanggan || (idx + 1)}
                            </span>
                          </div>
                          <div className="flex items-center gap-2 text-xs text-stone-400 mt-0.5">
                            <span>📞 {cust.no_telpon || cust.phone || '-'}</span>
                            <span>•</span>
                            <span className="text-stone-400 text-[11px]">Terdaftar: {cust.tgl_daftar || 'Member Aktif'}</span>
                          </div>
                        </div>
                      </div>

                      <div className="flex items-center gap-4">
                        <div className="text-right">
                          <span className="text-xs font-black text-brand-gold flex items-center gap-1 justify-end">
                            <span>✨</span> {cust.rasa_point || cust.points || 50} Poin
                          </span>
                          <span className="text-[10px] text-emerald-400 font-bold block">
                            ● Status: Aktif
                          </span>
                        </div>
                        <a 
                          href={`https://wa.me/${(cust.no_telpon || cust.phone || '').replace(/^0/, '62')}`} 
                          target="_blank" 
                          rel="noreferrer"
                          className="px-2.5 py-1.5 bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 border border-emerald-500/30 rounded-xl text-xs font-bold transition flex items-center gap-1"
                          title="Hubungi WhatsApp"
                        >
                          <span>💬 WA</span>
                        </a>
                      </div>
                    </div>
                  ))
                )}
              </div>

                <div className="pt-3 border-t border-stone-800 flex justify-end">
                  <button 
                    onClick={() => setShowCustomerModal(false)}
                    className="px-5 py-2 bg-stone-800 hover:bg-stone-700 text-white font-bold rounded-xl text-xs transition"
                  >
                    Tutup
                  </button>
                </div>
              </div>
            </div>
          )}

          {/* Modal Daftar Akun yang Memberikan Rating & Kepuasan */}
          {showReviewsModal && (
            <div className="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
              <div className="bg-stone-900 border border-stone-800 rounded-3xl max-w-2xl w-full p-6 text-white shadow-2xl flex flex-col max-h-[90vh]">
                <div className="flex items-start justify-between pb-3 border-b border-stone-800">
                  <div>
                    <div className="flex items-center gap-2">
                      <span className="text-xl">⭐</span>
                      <h4 className="text-base font-extrabold text-white">Akun Pelanggan Pemberi Rating & Ulasan</h4>
                      <span className="bg-yellow-500/20 text-yellow-400 border border-yellow-500/30 text-[10px] font-bold px-2 py-0.5 rounded-full">
                        {customerReviews.length} Ulasan Terverifikasi
                      </span>
                    </div>
                    <p className="text-xs text-stone-400 mt-1">
                      Daftar akun pembeli yang telah memberikan rating bintang dan ulasan setelah pesanannya selesai.
                    </p>
                  </div>
                  <button 
                    onClick={() => setShowReviewsModal(false)}
                    className="w-8 h-8 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-400 hover:text-white flex items-center justify-center font-bold text-xs"
                  >
                    ✕
                  </button>
                </div>

                <div className="overflow-y-auto no-scrollbar py-3 flex-1 space-y-3">
                  {customerReviews.length === 0 ? (
                    <div className="text-center py-10 bg-stone-950/60 rounded-2xl border border-dashed border-stone-800">
                      <span className="text-3xl block mb-2">⭐</span>
                      <p className="text-sm font-bold text-stone-300">Belum ada ulasan yang masuk</p>
                      <p className="text-xs text-stone-500 mt-1">Ulasan dari pelanggan di tab History pesanan akan tercatat di sini secara otomatis.</p>
                    </div>
                  ) : (
                    customerReviews.map((rev, idx) => (
                      <div key={idx} className="bg-stone-950/80 border border-stone-800/90 rounded-2xl p-4 space-y-2.5 hover:border-stone-700 transition">
                        <div className="flex items-start justify-between">
                          <div className="flex items-center gap-3">
                            <div className="w-9 h-9 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center font-bold text-sm">
                              {(rev.nama || 'U').charAt(0).toUpperCase()}
                            </div>
                            <div>
                              <div className="flex items-center gap-2">
                                <span className="font-bold text-white text-xs">{rev.nama}</span>
                                <span className="text-[10px] text-stone-400 font-mono">({rev.phone || '081234567890'})</span>
                              </div>
                              <div className="flex items-center gap-2 text-[10px] text-stone-400 mt-0.5">
                                <span className="text-brand-gold font-mono font-bold">Pesanan: #{rev.orderId}</span>
                                <span>•</span>
                                <span>{rev.tgl}</span>
                              </div>
                            </div>
                          </div>

                          <div className="flex items-center gap-1 bg-amber-500/10 border border-amber-500/20 px-2.5 py-1 rounded-xl">
                            <span className="text-amber-400 font-black text-xs">★ {rev.rating || 5}.0</span>
                            <span className="text-[10px] text-stone-400">/ 5</span>
                          </div>
                        </div>

                        <div className="bg-stone-900/70 p-2.5 rounded-xl border border-stone-800/70 text-xs text-stone-300">
                          <span className="text-stone-400 text-[10px] block mb-0.5 font-semibold">Menu yang dinilai:</span>
                          <span className="font-medium text-white">{rev.items}</span>
                        </div>

                        {rev.tags && rev.tags.length > 0 && (
                          <div className="flex flex-wrap gap-1.5 pt-1">
                            {rev.tags.map((tag, tIdx) => (
                              <span key={tIdx} className="text-[10px] font-semibold bg-stone-900 text-amber-300/90 border border-amber-500/20 px-2 py-0.5 rounded-lg">
                                {tag}
                              </span>
                            ))}
                          </div>
                        )}

                        {rev.saran && (
                          <div className="bg-emerald-950/30 border border-emerald-500/25 rounded-xl p-2.5 text-xs">
                            <span className="text-[10px] font-bold text-emerald-400 block mb-0.5">💬 Saran &amp; Masukan Pelanggan:</span>
                            <p className="text-stone-200 italic leading-relaxed">"{rev.saran}"</p>
                          </div>
                        )}
                      </div>
                    ))
                  )}
                </div>

                <div className="pt-3 border-t border-stone-800 flex justify-end">
                  <button 
                    onClick={() => setShowReviewsModal(false)}
                    className="px-5 py-2 bg-stone-800 hover:bg-stone-700 text-white font-bold rounded-xl text-xs transition"
                  >
                    Tutup
                  </button>
                </div>
              </div>
            </div>
          )}

        </div>
      );
    }


    
    // ==============================================================
    // MODAL SCAN QR CODE UNTUK BUKA DI HP (SMARTPHONE)
    // ==============================================================
    function HpQrModal({ isOpen, onClose, serverUrl }) {
      if (!isOpen) return null;
      const [copied, setCopied] = useState(false);

      const handleCopy = () => {
        if (navigator.clipboard) {
          navigator.clipboard.writeText(serverUrl);
        }
        setCopied(true);
        setTimeout(() => setCopied(false), 2500);
      };

      const qrImgUrl = `https://api.qrserver.com/v1/create-qr-code/?size=280x280&margin=8&data=${encodeURIComponent(serverUrl)}`;

      return (
        <div className="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4 animate-fadeIn select-none font-jakarta">
          <div className="bg-stone-900 border border-stone-800 rounded-3xl max-w-sm w-full p-6 text-white shadow-2xl relative flex flex-col items-center text-center">
            <button
              onClick={onClose}
              className="absolute top-4 right-4 w-8 h-8 rounded-full bg-stone-800 text-stone-400 hover:text-white flex items-center justify-center font-bold text-xs"
            >
              ✕
            </button>

            <div className="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-gold to-brand-goldLight text-stone-900 flex items-center justify-center text-2xl mb-3 shadow-lg">
              📱
            </div>

            <h3 className="text-lg font-black text-white">Buka di HP (Smartphone)</h3>
            <p className="text-xs text-stone-400 mt-1 max-w-xs">
              Akses langsung dari browser HP Anda untuk pengalaman aplikasi mobile sesungguhnya.
            </p>

            {/* QR Code */}
            <div className="my-4 p-3 bg-white rounded-2xl shadow-xl border-4 border-brand-gold/30">
              <img
                src={qrImgUrl}
                alt="QR Code HP"
                className="w-52 h-52 rounded-xl object-contain mx-auto"
              />
            </div>

            {/* URL Box & Copy Button */}
            <div className="w-full bg-stone-950 border border-stone-800 rounded-2xl p-2.5 flex items-center justify-between gap-2 mb-3">
              <div className="text-left overflow-hidden pl-1">
                <span className="text-[9px] text-stone-500 block font-mono">TAUTAN WI-FI LAN</span>
                <span className="text-xs font-mono font-bold text-brand-mint truncate block">{serverUrl}</span>
              </div>
              <button
                onClick={handleCopy}
                className={`px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1 flex-shrink-0 ${copied ? 'bg-emerald-600 text-white' : 'bg-stone-800 hover:bg-stone-700 text-stone-200 border border-stone-700'}`}
              >
                <span>{copied ? '✓ Disalin' : '📋 Salin'}</span>
              </button>
            </div>

            {/* Instructions */}
            <div className="w-full bg-stone-950/60 border border-stone-800/80 rounded-2xl p-3 text-left text-xs space-y-1.5 mb-4">
              <div className="flex items-start gap-2">
                <span className="w-4 h-4 rounded-full bg-brand-gold/20 text-brand-gold font-bold text-[10px] flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                <p className="text-stone-300 text-[11px] leading-tight">Pastikan HP & Laptop terhubung ke <strong className="text-white">Wi-Fi yang sama</strong>.</p>
              </div>
              <div className="flex items-start gap-2">
                <span className="w-4 h-4 rounded-full bg-brand-gold/20 text-brand-gold font-bold text-[10px] flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                <p className="text-stone-300 text-[11px] leading-tight">Buka kamera HP atau browser Chrome/Safari, lalu <strong className="text-white">scan QR Code</strong> di atas.</p>
              </div>
              <div className="flex items-start gap-2">
                <span className="w-4 h-4 rounded-full bg-brand-gold/20 text-brand-gold font-bold text-[10px] flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                <p className="text-stone-300 text-[11px] leading-tight">Di HP: Ketuk menu ⋮ ➔ <strong className="text-brand-mint">"Tambahkan ke Layar Utama"</strong> (Install App) agar jadi aplikasi sungguhan!</p>
              </div>
            </div>

            <button
              onClick={onClose}
              className="w-full py-2.5 rounded-xl bg-stone-800 hover:bg-stone-700 text-white font-bold text-xs transition"
            >
              Tutup
            </button>
          </div>
        </div>
      );
    }

    // KAMUS DWI-BAHASA (INDONESIA & ENGLISH)
    const DICT = {
      ID: {
        nav_home: 'Home',
        nav_menu: 'Menu',
        nav_qr: 'Qr code',
        nav_order: 'Pesanan',
        nav_profile: 'Profile',
        hi_guest: 'Hi, Pelanggan (Ketuk Masuk)',
        promo_badge: 'PROMO Spesial',
        promo_title: 'DISKON 20%',
        promo_sub: 'Kopi Susu',
        taste_exp: 'Exp',
        taste_point: 'Taste Point',
        points: 'Points',
        subscriber: 'Subscriber',
        subscriptions: 'Langganan',
        your_voucher: 'Your Voucher',
        voucher_count: 'Voucher',
        referral: 'Referral',
        invite_friends: 'Undang Temanmu',
        for_you_today: 'For You Today',
        take_away: 'Take Away',
        dine_in: 'Dine In',
        delivery: 'Delivery',
        specials_today: 'Spesial hari ini',
        view_all: 'Lihat Semua →',
        terjual: 'terjual',
        cat_all: 'Semua',
        search_placeholder: 'Cari menu favoritmu...',
        menu_not_found: 'tidak ditemukan',
        no_reviews_yet: 'Belum ada ulasan',
        add_to_cart: 'Tambah ke Keranjang',
        cart_orders: 'Keranjang Pesanan',
        items: 'Item',
        checkout: 'Lanjut',
        choose_flavor: 'Pilihan racikan sesuai selera',
        food_choose_flavor: 'Pilihan level pedas, porsi & pelengkap',
        spiciness: 'Level Pedas',
        portion: 'Porsi',
        rice_choice: 'Pilihan Nasi',
        sauce_choice: 'Pilihan Saus',
        extra_topping: 'Ekstra Topping',
        drink_topping: 'Topping Minuman',
        toast_style: 'Tingkat Panggang',
        combo_heading: 'Pilih minuman dan toast favoritmu',
        temp: 'Suhu',
        size: 'Ukuran',
        blend: 'Biji Kopi',
        sweetness: 'Kemanisan',
        milk: 'Pilihan Susu',
        order_detail: 'Detail Pesanan',
        your_order: 'Pesanan Kamu',
        order_notes: 'Catatan untuk Barista/Dapur (opsional)',
        order_notes_placeholder: 'Contoh: Kurangi es batu, sedotan kertas...',
        promo_voucher: 'Voucher Promo',
        use_voucher: 'Gunakan Voucher Diskon',
        payment_method: 'Pilih Metode Pembayaran',
        payment_summary: 'Ringkasan Pembayaran',
        subtotal: 'Subtotal Produk',
        discount: 'Diskon Voucher',
        total_pay: 'Total Bayar',
        pay_now: 'Bayar Sekarang',
        verifying_pay: 'Memverifikasi Pembayaran...',
        ongoing: 'Ongoing',
        history: 'History',
        rate_order: 'Beri Penilaian',
        rated: 'Sudah Dinilai',
        order_completed: 'Selesai',
        order_brewing: 'Sedang Diracik',
        order_ready: 'Siap Diambil',
        confirm_finish: 'Konfirmasi Selesai ✓',
        clear_history: 'Bersihkan Riwayat',
        no_ongoing: 'Belum ada pesanan aktif saat ini.',
        no_history: 'Belum ada riwayat pesanan.',
        explore_menu: 'Jelajahi Menu',
        rate_title: 'Beri Penilaian Rasa',
        rate_sub: 'Seberapa puas Anda dengan pesanan ini?',
        rate_submit: 'Kirim Penilaian',
        rate_cancel: 'Batal',
        user_profile: 'Profil Pengguna',
        verified_member: 'Member Ruang Rasa Terverifikasi',
        edit_profile: 'Ubah Profil',
        save_changes: 'Simpan Perubahan',
        logout: 'Keluar Akun',
        switch_lang: 'Bahasa / Language',
        app_version: 'Versi Aplikasi 2.4.0 (PWA Mobile)'
      },
      EN: {
        nav_home: 'Home',
        nav_menu: 'Menu',
        nav_qr: 'QR Code',
        nav_order: 'Orders',
        nav_profile: 'Profile',
        hi_guest: 'Hi, Guest (Tap to Log In)',
        promo_badge: 'Special PROMO',
        promo_title: '20% DISCOUNT',
        promo_sub: 'Milk Coffee',
        taste_exp: 'Exp',
        taste_point: 'Taste Points',
        points: 'Points',
        subscriber: 'Subscriber',
        subscriptions: 'Subscriptions',
        your_voucher: 'Your Voucher',
        voucher_count: 'Vouchers',
        referral: 'Referral',
        invite_friends: 'Invite Friends',
        for_you_today: 'For You Today',
        take_away: 'Take Away',
        dine_in: 'Dine In',
        delivery: 'Delivery',
        specials_today: "Today's Specials",
        view_all: 'View All →',
        terjual: 'sold',
        cat_all: 'All',
        search_placeholder: 'Search your favorite menu...',
        menu_not_found: 'not found',
        no_reviews_yet: 'No reviews yet',
        add_to_cart: 'Add to Cart',
        cart_orders: 'Cart Orders',
        items: 'Items',
        checkout: 'Checkout',
        choose_flavor: 'Customized to your taste',
        food_choose_flavor: 'Customize spice, portion & sides',
        spiciness: 'Spiciness Level',
        portion: 'Portion',
        rice_choice: 'Rice Choice',
        sauce_choice: 'Sauce Choice',
        extra_topping: 'Extra Topping',
        drink_topping: 'Drink Topping',
        toast_style: 'Toast Style',
        combo_heading: 'Choose your favorite drink and toast',
        temp: 'Temp',
        size: 'Size',
        blend: 'Coffee Blend',
        sweetness: 'Sweetness',
        milk: 'Milk Choice',
        order_detail: 'Order Details',
        your_order: 'Your Order',
        order_notes: 'Notes for Barista/Kitchen (optional)',
        order_notes_placeholder: 'e.g. Less ice, paper straw...',
        promo_voucher: 'Promo Voucher',
        use_voucher: 'Apply Discount Voucher',
        payment_method: 'Select Payment Method',
        payment_summary: 'Payment Summary',
        subtotal: 'Product Subtotal',
        discount: 'Voucher Discount',
        total_pay: 'Total Amount',
        pay_now: 'Pay Now',
        verifying_pay: 'Verifying Payment...',
        ongoing: 'Ongoing',
        history: 'History',
        rate_order: 'Leave Review',
        rated: 'Reviewed',
        order_completed: 'Completed',
        order_brewing: 'Brewing',
        order_ready: 'Ready for Pickup',
        confirm_finish: 'Mark Completed ✓',
        clear_history: 'Clear History',
        no_ongoing: 'No active orders at the moment.',
        no_history: 'No order history yet.',
        explore_menu: 'Explore Menu',
        rate_title: 'Rate Your Experience',
        rate_sub: 'How satisfied were you with this order?',
        rate_submit: 'Submit Review',
        rate_cancel: 'Cancel',
        user_profile: 'User Profile',
        verified_member: 'Verified Ruang Rasa Member',
        edit_profile: 'Edit Profile',
        save_changes: 'Save Changes',
        logout: 'Log Out',
        switch_lang: 'Language / Bahasa',
        app_version: 'App Version 2.4.0 (PWA Mobile)'
      }
    };

    const CATEGORY_NAMES = {
      ID: {
        'Promo & Voucher': 'Promo & Voucher',
        'Semua': 'Semua',
        'Combo Hemat': 'Combo Hemat',
        'Teman Rasa': 'Teman Rasa',
        'Rasa Utama': 'Rasa Utama',
        'Tanpa Ragu': 'Tanpa Ragu',
        'Segar Rasa': 'Segar Rasa',
        'Ruang Gigit': 'Ruang Gigit',
        'Kunyah Rasa': 'Kunyah Rasa',
        'Kudapan Rasa': 'Kudapan Rasa',
        'Rasa Lebih': 'Rasa Lebih',
        'Ekstra Rasa': 'Ekstra Rasa'
      },
      EN: {
        'Promo & Voucher': 'Promos & Vouchers',
        'Semua': 'All Menus',
        'Combo Hemat': 'Value Combo',
        'Teman Rasa': 'Coffee Series',
        'Rasa Utama': 'Main Courses',
        'Tanpa Ragu': 'Non-Coffee',
        'Segar Rasa': 'Fresh Tea',
        'Ruang Gigit': 'Toast & Bites',
        'Kunyah Rasa': 'Snacks',
        'Kudapan Rasa': 'Snacks',
        'Rasa Lebih': '1L & Bottled',
        'Ekstra Rasa': 'Toppings & Extra'
      }
    };

    function App() {
      // Halaman terpisah: 'customer' (index.php) | 'admin' (admin.php)
      const appMode = window.RUANG_RASA_APP_MODE === 'admin' ? 'admin' : 'customer';
      const [adminSession, setAdminSession] = useState(() => {
        try {
          const s = localStorage.getItem('ruang_rasa_admin_session');
          return s ? JSON.parse(s) : null;
        } catch { return null; }
      });
      const getInitialMenuData = () => {
        let saved = null;
        let savedStates = null;
        try { saved = JSON.parse(localStorage.getItem('ruang_rasa_menu_ratings') || '{}'); } catch(e){}
        try { savedStates = JSON.parse(localStorage.getItem('ruang_rasa_menu_states') || '{}'); } catch(e){}
        const base = JSON.parse(JSON.stringify(MENU_DATABASE));
        for (const cat in base) {
          base[cat] = base[cat]
            .filter(prod => !(savedStates && savedStates[prod.id]?.isDeleted))
            .map(prod => {
              const st = savedStates && (savedStates[prod.id] || savedStates[prod.nama]);
              const s = saved && (saved[prod.id] || saved[prod.nama]);
              return {
                ...prod,
                status: st?.status || prod.status || 'TERSEDIA',
                ...(s ? { rating: s.rating, terjual: s.terjual, reviewCount: s.reviewCount } : {})
              };
            });
        }
        if (savedStates) {
          Object.values(savedStates).forEach(st => {
            if (st && st.isCustom && !st.isDeleted && st.kategori) {
              if (!base[st.kategori]) base[st.kategori] = [];
              if (!base[st.kategori].some(p => p.id === st.id)) {
                base[st.kategori].unshift({
                  id: st.id,
                  nama: st.nama,
                  harga: st.harga,
                  gambar: st.gambar || IMAGES.vanillaLatte,
                  status: st.status || 'TERSEDIA',
                  isCustom: true
                });
              }
            }
          });
        }
        return base;
      };
      const [menuData, setMenuData] = useState(getInitialMenuData);
      const [orders, setOrders] = useState(INITIAL_ORDERS);
      const [tables, setTables] = useState(INITIAL_TABLES);
      const [voucherList, setVoucherList] = useState(INITIAL_VOUCHERS);
      const [pointRewards, setPointRewards] = useState(INITIAL_POINT_REWARDS);
      const [subscriptionPackages, setSubscriptionPackages] = useState(INITIAL_SUBSCRIPTION_PACKAGES);
      const [receiptOrder, setReceiptOrder] = useState(null);

      // Screen Navigation
      // 'splash' | 'login1' | 'masuk' | 'daftar' | 'home' | 'menu' | 'detail_combo' | 'detail_vanilla' | 
      // 'detail_pesanan' | 'pembayaran' | 'order' | 'profile' | 'qr' | 'loyalty' | 'rasa_point' | 'langganan' | 'voucher' | 'referral'
      const [currentScreen, setCurrentScreen] = useState('splash');
      const [splashStep, setSplashStep] = useState(1);

      // User Profile
      const [user, setUser] = useState({
        nama: '',
        phone: '',
        points: 0,
        exp: 0,
        vouchers: 0,
        subscriber: 0,
        referralCode: ''
      });
      const activePhoneRef = useRef('');
      activePhoneRef.current = normalizePhone(user.phone);
      const customerOrders = useMemo(() => {
        const cleanPhone = normalizePhone(user.phone);
        if (!cleanPhone) return [];
        return orders.filter(o => {
          if (o.phone) return normalizePhone(o.phone) === cleanPhone;
          const m = String(o.pelanggan || '').match(/((\+?62|0)8[0-9]{7,12})/);
          return m ? normalizePhone(m[1]) === cleanPhone : false;
        });
      }, [orders, user.phone]);
      const [loginPhone, setLoginPhone] = useState('');
      const [loginPassword, setLoginPassword] = useState('');
      const [showLoginPass, setShowLoginPass] = useState(false);
      const [regPhone, setRegPhone] = useState('');
      const [regName, setRegName] = useState('');
      const [regPass, setRegPass] = useState('');
      const [regReferral, setRegReferral] = useState('');
      const [regReferralStatus, setRegReferralStatus] = useState(null);
      const [regReferralApplied, setRegReferralApplied] = useState(false);

      // Language Toggle & Dictionary Helper
      const [lang, setLang] = useState(() => {
        try { return localStorage.getItem('ruang_rasa_lang') || 'ID'; } catch(e){ return 'ID'; }
      });
      const toggleLang = () => {
        setLang(prev => {
          const next = prev === 'ID' ? 'EN' : 'ID';
          try { localStorage.setItem('ruang_rasa_lang', next); } catch(e){}
          return next;
        });
      };
      const t = (k) => DICT[lang]?.[k] || DICT['ID']?.[k] || k;

      // Ambil rating & penjualan menu terbaru dari API backend saat pertama kali dibuka
      useEffect(() => {
        fetch('api.php?action=get_ratings')
          .then(r => r.json())
          .then(d => {
            if (d && d.status === 'success' && d.menu_ratings && Object.keys(d.menu_ratings).length > 0) {
              setMenuData(prev => {
                const next = { ...prev };
                let updated = false;
                Object.keys(next).forEach(cat => {
                  next[cat] = next[cat].map(prod => {
                    const mr = d.menu_ratings[prod.nama] || d.menu_ratings[prod.id];
                    if (mr) {
                      updated = true;
                      return {
                        ...prod,
                        rating: mr.rating,
                        terjual: mr.terjual,
                        reviewCount: mr.reviewCount
                      };
                    }
                    return prod;
                  });
                });
                return updated ? next : prev;
              });
            }
          })
          .catch(() => {});
      }, []);

      // Popups
      const [showHpModal, setShowHpModal] = useState(false);
      // State Konfirmasi Kode Pendaftaran (OTP)
      const [otpCode, setOtpCode] = useState('4821');
      const [otpInputs, setOtpInputs] = useState(['', '', '', '']);
      const [otpTimer, setOtpTimer] = useState(45);
      const [otpError, setOtpError] = useState('');
      const [smsNotif, setSmsNotif] = useState(null);
      const [authMode, setAuthMode] = useState('daftar'); // 'daftar' | 'masuk_otp' | 'lupa_password'
      const [forgotPhone, setForgotPhone] = useState('');
      const [forgotNewPass, setForgotNewPass] = useState('');
      const [forgotConfirmPass, setForgotConfirmPass] = useState('');
      const [showForgotPass, setShowForgotPass] = useState(false);
      const [forgotStep, setForgotStep] = useState('phone'); // 'phone' | 'new_password'
      const [forgotError, setForgotError] = useState('');

      // State Validasi & Akun Terdaftar
      const [registeredUsers, setRegisteredUsers] = useState(() => {
        try { return JSON.parse(localStorage.getItem('ruang_rasa_users') || '[]'); } catch { return []; }
      });
      const [loginError, setLoginError] = useState('');
      const [regError, setRegError] = useState('');
      const [isSubmittingAuth, setIsSubmittingAuth] = useState(false);

      const [popupLoginSuccess, setPopupLoginSuccess] = useState(false);
      const [popupRegSuccess, setPopupRegSuccess] = useState(false);
      const [popupOrderSuccess, setPopupOrderSuccess] = useState(false);
      const [popupRating, setPopupRating] = useState(false);
      const [ratingStars, setRatingStars] = useState(0);
      const [ratingTags, setRatingTags] = useState([]);
      const [ratingSuggestion, setRatingSuggestion] = useState('');
      const [selectedOrderForRating, setSelectedOrderForRating] = useState(null);

      const toggleRatingTag = (tag) => {
        setRatingTags(prev => prev.includes(tag) ? prev.filter(t => t !== tag) : [...prev, tag]);
      };
      const [shareSheetOpen, setShareSheetOpen] = useState(false);
      const [referralInfoOpen, setReferralInfoOpen] = useState(false);
      const [addressModalOpen, setAddressModalOpen] = useState(false);
      const [paymentModalOpen, setPaymentModalOpen] = useState(false);
      const [notifModalOpen, setNotifModalOpen] = useState(false);
      const [editProfileOpen, setEditProfileOpen] = useState(false);

      // Mini Toast
      const [toastMsg, setToastMsg] = useState('');
      const showToast = (msg) => {
        setToastMsg(msg);
        setTimeout(() => setToastMsg(''), 2500);
      };

      // Order Mode & Address
      const [orderModa, setOrderModa] = useState('Dine In');
      const [deliveryAddress, setDeliveryAddress] = useState('');
      const [tableNo, setTableNo] = useState('');
      const [pickupStore, setPickupStore] = useState('Ruang Rasa Store - Jl. Sudirman No. 12');
      const [pickupTime, setPickupTime] = useState('Ambil Langsung (±10-15 mnt)');

      // Cek apakah meja sedang aktif digunakan berdasarkan status meja di database (tetap terisi sampai Admin mengaktifkan kembali)
      const isTableOccupied = (tblNo) => {
        if (!tblNo) return false;
        const norm = tblNo.trim().toLowerCase();
        const digits = (norm.match(/\d+/) || [''])[0].replace(/^0+/, '');
        const tblObj = tables.find(t => {
          const tn = (t.no || '').trim().toLowerCase();
          const td = (tn.match(/\d+/) || [''])[0].replace(/^0+/, '');
          return tn === norm || (digits && td && digits === td);
        });
        return Boolean(tblObj && tblObj.status === 'DIGUNAKAN');
      };

      // Selected Payment Method
      const generateCashCode = () => `RR-CASH-${Math.floor(100 + Math.random() * 899)}`;
      const [selectedPayment, setSelectedPayment] = useState(PAYMENT_METHODS[0]); // Default: QRIS
      const [cashPayCode, setCashPayCode] = useState(generateCashCode);
      const [pendingCashOrder, setPendingCashOrder] = useState(null);
      const [isVerifyingPayment, setIsVerifyingPayment] = useState(false);
      const [countdownSeconds, setCountdownSeconds] = useState(895); // ~14:55 menit

      // Otomatis buka popup Transaksi Berhasil begitu Kasir memasukkan Kode Tunai (statusBayar berubah ke LUNAS)
      useEffect(() => {
        if (!pendingCashOrder) return;
        const matched = orders.find(o => o.id === pendingCashOrder.id);
        if (matched && matched.statusBayar && matched.statusBayar.includes('LUNAS')) {
          const ptsEarned = pendingCashOrder.pts || 0;
          const xpVal = pendingCashOrder.xp || 0;
          setLastEarnedPoints({ pts: ptsEarned, xp: xpVal });
          if (ptsEarned > 0) {
            setUser(u => {
              const nextPts = (u.points || 0) + ptsEarned;
              const nextXp = Math.min(100, (u.exp || 0) + xpVal);
              setRegisteredUsers(prevUsers => {
                const upd = prevUsers.map(ru => ru.phone === u.phone ? { ...ru, points: nextPts, exp: nextXp } : ru);
                try { localStorage.setItem('ruang_rasa_users', JSON.stringify(upd)); } catch {}
                return upd;
              });
              return { ...u, points: nextPts, exp: nextXp };
            });
            addPointHistoryEntry({
              id: 'PH_' + Date.now(),
              tipe: 'EARN',
              poin: ptsEarned,
              keterangan: `Belanja menu (#${pendingCashOrder.id})`,
              waktu: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'
            });
          }
          setPendingCashOrder(null);
          setPopupOrderSuccess(true);
          if (window.confetti) {
            window.confetti({ particleCount: 85, spread: 70, origin: { y: 0.6 } });
          }
          showToast('✅ Pembayaran Tunai dikonfirmasi Kasir! Transaksi Berhasil!');
        }
      }, [orders, pendingCashOrder]);

      // Auto-Slide Banner Promo di Halaman Home
      const [heroSlideIdx, setHeroSlideIdx] = useState(0);
      const HERO_SLIDES_COUNT = 3;
      useEffect(() => {
        if (currentScreen !== 'home') return;
        const sliderTimer = setInterval(() => {
          setHeroSlideIdx(prev => (prev + 1) % HERO_SLIDES_COUNT);
        }, 3500);
        return () => clearInterval(sliderTimer);
      }, [currentScreen]);

      // Timer Hitung Mundur Kode OTP
      useEffect(() => {
        let timer = null;
        if (currentScreen === 'verifikasi_otp' && otpTimer > 0) {
          timer = setInterval(() => {
            setOtpTimer(t => (t > 0 ? t - 1 : 0));
          }, 1000);
        }
        return () => clearInterval(timer);
      }, [currentScreen, otpTimer]);

      // Auto dismiss notifikasi SMS simulasi
      useEffect(() => {
        if (smsNotif) {
          const t = setTimeout(() => setSmsNotif(null), 9000);
          return () => clearTimeout(t);
        }
      }, [smsNotif]);

      // Fungsi Validasi Format Indonesia
      const validatePhone = (phone) => {
        if (!phone || !phone.trim()) return { valid: false, msg: 'Nomor telepon wajib diisi!' };
        let clean = phone.replace(/[\s\-]/g, '');
        if (clean.startsWith('+62')) clean = '0' + clean.slice(3);
        else if (clean.startsWith('62')) clean = '0' + clean.slice(2);

        if (!/^08[1-9][0-9]{7,11}$/.test(clean)) {
          return {
            valid: false,
            msg: 'Format nomor HP tidak valid! Gunakan format nomor HP Indonesia (contoh: 081234567890, 10-13 digit angka).'
          };
        }
        return { valid: true, cleanPhone: clean };
      };

      const validateName = (name) => {
        if (!name || name.trim().length < 3) {
          return { valid: false, msg: 'Nama lengkap minimal 3 karakter!' };
        }
        if (!/[a-zA-Z]/.test(name) || /^[0-9\s\-]+$/.test(name.trim())) {
          return { valid: false, msg: 'Nama tidak boleh hanya berupa angka atau simbol! Masukkan nama yang benar (contoh: Prabowo, Devi Yuliana).' };
        }
        return { valid: true, cleanName: name.trim() };
      };

      const validatePassword = (pass) => {
        if (!pass || pass.length < 6) {
          return { valid: false, msg: 'Password terlalu pendek! Minimal 6 karakter.' };
        }
        return { valid: true };
      };

      // Handler Pendaftaran (Validasi Ketat Sebelum Kirim OTP)
      const handleStartRegister = async (e) => {
        e?.preventDefault();
        setRegError('');

        // 1. Validasi telepon
        const phoneRes = validatePhone(regPhone);
        if (!phoneRes.valid) {
          setRegError(phoneRes.msg);
          showToast(phoneRes.msg);
          return;
        }

        // 2. Validasi nama
        const nameRes = validateName(regName);
        if (!nameRes.valid) {
          setRegError(nameRes.msg);
          showToast(nameRes.msg);
          return;
        }

        // 3. Validasi password
        const passRes = validatePassword(regPass);
        if (!passRes.valid) {
          setRegError(passRes.msg);
          showToast(passRes.msg);
          return;
        }

        // 3b. Validasi kode referral jika diisi
        const cleanRef = regReferral.toUpperCase().trim();
        if (cleanRef) {
          const refRes = await validateReferralInput(cleanRef);
          if (!refRes.valid) {
            setRegError(refRes.msg);
            showToast(refRes.msg);
            return;
          }
        } else {
          setRegReferralStatus(null);
          setRegReferralApplied(false);
        }

        const cleanPhone = phoneRes.cleanPhone;

        // 4. Cek ke backend MySQL terlebih dahulu sebagai sumber utama (hindari deadlock dengan cache localStorage)
        let dbChecked = false;
        try {
          setIsSubmittingAuth(true);
          const resp = await fetch('api.php?action=check_phone', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: cleanPhone })
          });
          const checkData = await resp.json();
          if (checkData && checkData.db_connected) {
            dbChecked = true;
            if (checkData.exists) {
              setRegError(`Nomor HP ${cleanPhone} sudah terdaftar atas nama "${checkData.nama}"! Silakan langsung Masuk.`);
              setIsSubmittingAuth(false);
              return;
            }
            // DB aktif dan nomor belum terdaftar di DB: bersihkan sisa cache localStorage untuk nomor ini agar bisa daftar ulang
            setRegisteredUsers(prev => {
              const cleaned = prev.filter(u => u.phone !== cleanPhone);
              if (cleaned.length !== prev.length) {
                try { localStorage.setItem('ruang_rasa_users', JSON.stringify(cleaned)); } catch {}
              }
              return cleaned;
            });
          }
        } catch (err) {
        } finally {
          setIsSubmittingAuth(false);
        }

        // Fallback offline: cek localStorage hanya jika MySQL tidak terhubung
        if (!dbChecked) {
          const existingLocal = registeredUsers.find(u => u.phone === cleanPhone);
          if (existingLocal) {
            setRegError(`Nomor HP ${cleanPhone} sudah terdaftar atas nama "${existingLocal.nama}"! Silakan langsung Masuk.`);
            return;
          }
        }

        // Lolos validasi: generate kode OTP
        const code = Math.floor(1000 + Math.random() * 9000).toString();
        setOtpCode(code);
        setOtpInputs(['', '', '', '']);
        setOtpTimer(45);
        setOtpError('');
        setAuthMode('daftar');

        setSmsNotif({
          code: code,
          phone: cleanPhone,
          time: 'Baru saja'
        });

        setCurrentScreen('verifikasi_otp');
        showToast('Kode verifikasi SMS telah dikirimkan!');
      };

      const handleResendOtp = () => {
        const code = Math.floor(1000 + Math.random() * 9000).toString();
        setOtpCode(code);
        setOtpInputs(['', '', '', '']);
        setOtpTimer(45);
        setOtpError('');
        setSmsNotif({
          code: code,
          phone: authMode === 'daftar' ? regPhone : (authMode === 'lupa_password' ? forgotPhone : loginPhone),
          time: 'Baru saja'
        });
        showToast('Kode verifikasi baru telah dikirim ulang!');
      };

      const handleAutoFillOtp = () => {
        if (!otpCode || otpCode.length !== 4) return;
        setOtpInputs(otpCode.split(''));
        setOtpError('');
      };

      const validateReferralInput = async (rawCode) => {
        const cleanRef = (rawCode || regReferral).toUpperCase().trim();
        if (!cleanRef) {
          setRegReferralStatus(null);
          return { valid: true };
        }
        if (cleanRef === 'HAI6J5') {
          const ok = { valid: true, msg: 'Kode referral HAI6J5 valid! Bonus Diskon 50% + 50 Poin menanti saat daftar.' };
          setRegReferralStatus(ok);
          return ok;
        }
        const localOwner = registeredUsers.find(u => {
          const rc = (u.referralCode || '').toUpperCase().trim();
          return rc !== '' && rc === cleanRef;
        });
        if (localOwner) {
          const ok = { valid: true, msg: `Kode referral milik ${localOwner.nama} valid! Bonus Diskon 50% + 50 Poin.` };
          setRegReferralStatus(ok);
          return ok;
        }
        try {
          const resp = await fetch('api.php?action=check_referral', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ code: cleanRef })
          });
          const data = await resp.json();
          if (data.valid) {
            const ok = { valid: true, msg: data.message || 'Kode referral valid! Bonus Diskon 50% + 50 Poin.' };
            setRegReferralStatus(ok);
            return ok;
          } else {
            const fail = { valid: false, msg: data.message || `Kode referral "${cleanRef}" tidak ditemukan!` };
            setRegReferralStatus(fail);
            return fail;
          }
        } catch (e) {
          const fail = { valid: false, msg: `Kode referral "${cleanRef}" tidak valid! Gunakan HAI6J5 atau kode teman yang terdaftar.` };
          setRegReferralStatus(fail);
          return fail;
        }
      };

      // Handler Verifikasi Kode OTP & Aktivasi Akun
      const handleVerifyOtp = async () => {
        const entered = otpInputs.join('');
        if (entered.length < 4) {
          setOtpError('Mohon isi 4 digit kode verifikasi!');
          return;
        }
        if (entered !== otpCode) {
          setOtpError('Kode verifikasi tidak sesuai. Periksa SMS yang masuk!');
          return;
        }

        const phoneRes = validatePhone(
          authMode === 'daftar' ? regPhone : (authMode === 'lupa_password' ? forgotPhone : loginPhone)
        );
        const activePhone = phoneRes.cleanPhone;

        // Jika OTP untuk Lupa Password -> lanjutkan ke form buat password baru
        if (authMode === 'lupa_password') {
          setForgotPhone(activePhone);
          setForgotNewPass('');
          setForgotConfirmPass('');
          setForgotError('');
          setForgotStep('new_password');
          setCurrentScreen('lupa_password');
          showToast('Nomor HP terverifikasi! Silakan buat password baru.');
          return;
        }

        // Jika masuk menggunakan OTP (bukan daftar baru), ambil akun yang sudah ada lalu login
        if (authMode !== 'daftar') {
          let matchedCustomer = null;
          try {
            const cRes = await fetch('api.php?action=check_phone', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ phone: activePhone })
            });
            const cData = await cRes.json();
            if (cData && cData.exists && cData.customer) {
              matchedCustomer = cData.customer;
            }
          } catch (e) {}

          if (!matchedCustomer) {
            const localMatch = registeredUsers.find(u => u.phone === activePhone);
            if (localMatch) {
              matchedCustomer = {
                nama: localMatch.nama,
                phone: localMatch.phone,
                points: localMatch.points || 50,
                exp: localMatch.exp || 50,
                referralCode: localMatch.referralCode || ('RR' + activePhone.slice(-4))
              };
            }
          }

          if (!matchedCustomer) {
            setOtpError(`Nomor HP ${activePhone} belum terdaftar di database. Silakan daftar akun baru terlebih dahulu.`);
            return;
          }

          switchCustomerSession({
            nama: matchedCustomer.nama,
            phone: matchedCustomer.phone,
            points: matchedCustomer.points ?? 0,
            exp: matchedCustomer.exp ?? 0,
            vouchers: matchedCustomer.vouchers ?? 1,
            subscriber: 0,
            referralCode: matchedCustomer.referralCode || ('RR' + activePhone.slice(-4))
          });
          setPopupLoginSuccess(true);
          return;
        }

        const activeName = regName.trim();
        const cleanRef = regReferral.toUpperCase().trim();

        let apiRes = null;
        // Simpan akun ke database MySQL
        try {
          const r = await fetch('api.php?action=register_customer', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              nama: activeName,
              phone: activePhone,
              password: regPass,
              referral_code: cleanRef
            })
          });
          apiRes = await r.json();
        } catch (e) {}

        const myRefCode = apiRes?.customer?.referralCode || ('RR' + activePhone.slice(-4));
        const usedReferral = Boolean(
          cleanRef !== '' &&
          cleanRef !== myRefCode.toUpperCase() && (
            apiRes?.referral_applied ||
            cleanRef === 'HAI6J5' ||
            registeredUsers.some(u => {
              const rc = (u.referralCode || '').toUpperCase().trim();
              return rc !== '' && rc === cleanRef;
            })
          )
        );
        const finalPoints = apiRes?.customer?.points ?? (usedReferral ? 100 : 50);

        // Simpan akun ke registeredUsers lokal persistent
        const newUser = {
          phone: activePhone,
          nama: activeName,
          password: authMode === 'daftar' ? regPass : loginPassword,
          points: finalPoints,
          exp: 50,
          vouchers: usedReferral ? 2 : 1,
          referralCode: myRefCode
        };
        setRegisteredUsers(prev => {
          const filtered = prev.filter(u => u.phone !== activePhone);
          const updated = [...filtered, newUser];
          try { localStorage.setItem('ruang_rasa_users', JSON.stringify(updated)); } catch {}
          return updated;
        });

        if (typeof confetti === 'function') {
          confetti({ particleCount: 75, spread: 65, origin: { y: 0.6 } });
        }

        writeUserStorage('ruang_rasa_ref_voucher', activePhone, usedReferral);
        switchCustomerSession({
          nama: activeName,
          phone: activePhone,
          points: finalPoints,
          exp: 50,
          vouchers: usedReferral ? 2 : 1,
          subscriber: 0,
          referralCode: myRefCode
        }, { preserveRef50: usedReferral });

        setPopupRegSuccess(true);
      };

      // Handler Login Ketat (Tolak jika belum terdaftar atau password salah)
      const handleLoginSubmit = async (e) => {
        e?.preventDefault();
        setLoginError('');

        // 1. Validasi format nomor telepon
        const phoneRes = validatePhone(loginPhone);
        if (!phoneRes.valid) {
          setLoginError(phoneRes.msg);
          showToast(phoneRes.msg);
          return;
        }

        // 2. Validasi password
        if (!loginPassword || loginPassword.length < 6) {
          setLoginError('Password minimal 6 karakter!');
          return;
        }

        const cleanPhone = phoneRes.cleanPhone;
        setIsSubmittingAuth(true);

        try {
          const res = await fetch('api.php?action=login_customer', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: cleanPhone, password: loginPassword })
          });
          const data = await res.json();

          if (data.status === 'success' && data.customer) {
            switchCustomerSession({
              nama: data.customer.nama,
              phone: data.customer.phone,
              points: data.customer.points ?? 0,
              exp: data.customer.exp ?? 0,
              vouchers: data.customer.vouchers ?? 1,
              subscriber: 0,
              referralCode: data.customer.referralCode || ('RR' + cleanPhone.slice(-4))
            });
            setPopupLoginSuccess(true);
            setIsSubmittingAuth(false);
            return;
          } else if (data.code === 'DB_OFFLINE') {
            throw new Error('DB_OFFLINE');
          } else {
            if (data.code === 'NOT_REGISTERED') {
              setRegisteredUsers(prev => {
                const cleaned = prev.filter(u => u.phone !== cleanPhone);
                if (cleaned.length !== prev.length) {
                  try { localStorage.setItem('ruang_rasa_users', JSON.stringify(cleaned)); } catch {}
                }
                return cleaned;
              });
            }
            setLoginError(data.message || 'Login gagal! Periksa data Anda.');
            setIsSubmittingAuth(false);
            return;
          }
        } catch (err) {
          // Fallback cek lokal
          const localUser = registeredUsers.find(u => u.phone === cleanPhone);
          if (!localUser) {
            setLoginError(`Nomor HP ${cleanPhone} belum terdaftar! Silakan lakukan pendaftaran terlebih dahulu.`);
            setIsSubmittingAuth(false);
            return;
          }
          if (localUser.password && localUser.password !== loginPassword) {
            setLoginError('Password yang Anda masukkan salah! Silakan coba lagi.');
            setIsSubmittingAuth(false);
            return;
          }

          switchCustomerSession({
            nama: localUser.nama,
            phone: localUser.phone,
            points: localUser.points ?? 0,
            exp: localUser.exp ?? 0,
            vouchers: localUser.vouchers ?? 1,
            subscriber: 0,
            referralCode: localUser.referralCode || ('RR' + cleanPhone.slice(-4))
          });
          setPopupLoginSuccess(true);
        } finally {
          setIsSubmittingAuth(false);
        }
      };

      // Handler Login via OTP (Tolak jika belum terdaftar)
      const handleLoginViaOtp = async () => {
        setLoginError('');
        const phoneRes = validatePhone(loginPhone);
        if (!phoneRes.valid) {
          setLoginError(phoneRes.msg);
          showToast(phoneRes.msg);
          return;
        }

        const cleanPhone = phoneRes.cleanPhone;
        setIsSubmittingAuth(true);

        let isRegistered = false;
        let userName = '';
        try {
          const res = await fetch('api.php?action=check_phone', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: cleanPhone })
          });
          const data = await res.json();
          if (data.exists) {
            isRegistered = true;
            userName = data.nama;
          }
        } catch (e) {
          const local = registeredUsers.find(u => u.phone === cleanPhone);
          if (local) {
            isRegistered = true;
            userName = local.nama;
          }
        } finally {
          setIsSubmittingAuth(false);
        }

        if (!isRegistered) {
          setLoginError(`Nomor HP ${cleanPhone} belum terdaftar! Silakan daftar akun terlebih dahulu.`);
          return;
        }

        const code = Math.floor(1000 + Math.random() * 9000).toString();
        setOtpCode(code);
        setOtpInputs(['', '', '', '']);
        setOtpTimer(45);
        setOtpError('');
        setAuthMode('masuk_otp');
        setSmsNotif({ code: code, phone: cleanPhone, time: 'Baru saja' });
        setCurrentScreen('verifikasi_otp');
        showToast('Kode OTP Masuk dikirimkan via SMS!');
      };

      // Handler Lupa Password Step 1: Verifikasi Nomor HP & Kirim OTP
      const handleStartForgotPassword = async (e) => {
        e?.preventDefault();
        setForgotError('');
        const phoneRes = validatePhone(forgotPhone);
        if (!phoneRes.valid) {
          setForgotError(phoneRes.msg);
          showToast(phoneRes.msg);
          return;
        }
        const cleanPhone = phoneRes.cleanPhone;
        setIsSubmittingAuth(true);

        let isRegistered = false;
        try {
          const res = await fetch('api.php?action=check_phone', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: cleanPhone })
          });
          const data = await res.json();
          if (data && data.exists) {
            isRegistered = true;
          } else if (!data || !data.db_connected) {
            isRegistered = registeredUsers.some(u => u.phone === cleanPhone);
          }
        } catch (err) {
          isRegistered = registeredUsers.some(u => u.phone === cleanPhone);
        } finally {
          setIsSubmittingAuth(false);
        }

        if (!isRegistered) {
          setForgotError(`Nomor HP ${cleanPhone} belum terdaftar! Silakan daftar akun baru terlebih dahulu.`);
          return;
        }

        const code = Math.floor(1000 + Math.random() * 9000).toString();
        setOtpCode(code);
        setOtpInputs(['', '', '', '']);
        setOtpTimer(45);
        setOtpError('');
        setAuthMode('lupa_password');
        setSmsNotif({ code, phone: cleanPhone, time: 'Baru saja' });
        setCurrentScreen('verifikasi_otp');
        showToast('Kode OTP reset password dikirimkan via SMS!');
      };

      // Handler Lupa Password Step 2: Simpan Password Baru
      const handleResetPasswordSubmit = async (e) => {
        e?.preventDefault();
        setForgotError('');
        const phoneRes = validatePhone(forgotPhone);
        if (!phoneRes.valid) {
          setForgotError(phoneRes.msg);
          return;
        }
        const passRes = validatePassword(forgotNewPass);
        if (!passRes.valid) {
          setForgotError(passRes.msg);
          return;
        }
        if (forgotNewPass !== forgotConfirmPass) {
          setForgotError('Konfirmasi password tidak cocok! Ketik ulang dengan benar.');
          return;
        }

        const cleanPhone = phoneRes.cleanPhone;
        setIsSubmittingAuth(true);
        try {
          const res = await fetch('api.php?action=reset_password', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: cleanPhone, new_password: forgotNewPass })
          });
          const data = await res.json();
          if (!data || data.status !== 'success') {
            setForgotError((data && data.message) || 'Gagal memperbarui password!');
            return;
          }
        } catch (err) {
          // Fallback update lokal jika offline
        } finally {
          setIsSubmittingAuth(false);
        }

        setRegisteredUsers(prev => {
          const updated = prev.map(u => u.phone === cleanPhone ? { ...u, password: forgotNewPass } : u);
          try { localStorage.setItem('ruang_rasa_users', JSON.stringify(updated)); } catch {}
          return updated;
        });

        setLoginPhone(cleanPhone);
        setLoginPassword('');
        setLoginError('');
        setForgotNewPass('');
        setForgotConfirmPass('');
        setForgotStep('phone');
        setCurrentScreen('masuk');
        showToast('✅ Password berhasil diperbarui! Silakan masuk dengan password baru.');
      };

      // Real-Time Polling Sinkronisasi Pesanan & Status Meja dari Database MySQL (Setiap 2.5 detik)
      useEffect(() => {
        let isMounted = true;
        const cleanPhone = appMode === 'customer' ? normalizePhone(user.phone) : '';

        const syncDatabaseData = async () => {
          try {
            // 1. Sinkronisasi Pesanan (terisolasi per nomor HP akun pelanggan yang login)
            if (appMode === 'customer' && !cleanPhone) {
              if (isMounted) setOrders([]);
            } else {
              const orderUrl = appMode === 'customer'
                ? `api.php?action=get_orders&phone=${encodeURIComponent(cleanPhone)}`
                : 'api.php?action=get_orders';
              const res = await fetch(orderUrl);
              const data = await res.json();
              if (isMounted && data.status === 'success' && Array.isArray(data.orders)) {
                if (appMode === 'customer' && activePhoneRef.current !== cleanPhone) return;
                const deletedIds = appMode === 'customer'
                  ? readUserStorage('ruang_rasa_deleted_orders', cleanPhone, [])
                  : [];
                const ratedMap = appMode === 'customer'
                  ? readUserStorage('ruang_rasa_rated_orders', cleanPhone, {})
                  : {};

                const activeOrders = data.orders
                  .filter(o => {
                    if (appMode === 'customer') {
                      const oPhone = o.phone
                        ? normalizePhone(o.phone)
                        : ((String(o.pelanggan || '').match(/((\+?62|0)8[0-9]{7,12})/) || [])[1] || '');
                      if (cleanPhone && normalizePhone(oPhone) !== cleanPhone) return false;
                    }
                    return !deletedIds.includes(o.id);
                  })
                  .map(o => {
                    if (ratedMap[o.id]) {
                      return { ...o, rated: true, rating: ratedMap[o.id] };
                    }
                    return o;
                  });
                setOrders(activeOrders);
              }
            }
          } catch (e) {}

          try {
            // 2. Sinkronisasi Status Meja (Dine In)
            const tablePollStartedAt = Date.now();
            const tRes = await fetch('api.php?action=get_tables');
            const tData = await tRes.json();
            const tableLockUntil = window.__ruangRasaPauseTableSyncUntil || 0;
            if (isMounted && tablePollStartedAt >= tableLockUntil && Date.now() >= tableLockUntil && tData.status === 'success' && Array.isArray(tData.tables) && (tData.db_connected || tData.tables.length > 0)) {
              setTables(tData.tables);
            }
          } catch (e) {}

          try {
            // 3. Sinkronisasi Daftar Voucher Promo (voucher privat tukar poin hanya muncul untuk pemilik akun)
            const vUrl = (appMode === 'customer' && cleanPhone)
              ? `api.php?action=get_vouchers&phone=${encodeURIComponent(cleanPhone)}`
              : 'api.php?action=get_vouchers';
            const vRes = await fetch(vUrl);
            const vData = await vRes.json();
            if (isMounted && vData.status === 'success' && Array.isArray(vData.vouchers) && vData.vouchers.length > 0) {
              if (appMode === 'customer' && activePhoneRef.current !== cleanPhone) return;
              const visibleDbVouchers = vData.vouchers.filter(dv => {
                if (appMode !== 'customer') return true;
                return !dv.owner_phone || (cleanPhone && normalizePhone(dv.owner_phone) === cleanPhone);
              });
              const dbMap = new Map();
              visibleDbVouchers.forEach(dv => dbMap.set(dv.code.toUpperCase(), dv));
              setVoucherList(prev => {
                const merged = prev
                  .filter(pv => {
                    if (appMode === 'customer') {
                      if (pv.owner_phone && (!cleanPhone || normalizePhone(pv.owner_phone) !== cleanPhone)) return false;
                      if (!pv.owner_phone && !INITIAL_VOUCHERS.some(iv => iv.code.toUpperCase() === pv.code.toUpperCase()) && pv.code !== 'REF50' && !dbMap.has(pv.code.toUpperCase())) {
                        return false;
                      }
                    }
                    return true;
                  })
                  .map(pv => dbMap.has(pv.code.toUpperCase()) ? { ...pv, ...dbMap.get(pv.code.toUpperCase()) } : pv);
                visibleDbVouchers.forEach(dv => {
                  if (!merged.some(m => m.code.toUpperCase() === dv.code.toUpperCase())) {
                    merged.push(dv);
                  }
                });
                return merged;
              });
              if (appMode === 'customer' && cleanPhone) {
                const dbOwnedRewards = visibleDbVouchers.filter(dv => dv.owner_phone && normalizePhone(dv.owner_phone) === cleanPhone);
                if (dbOwnedRewards.length > 0) {
                  setRedeemedRewards(prev => {
                    const map = new Map();
                    dbOwnedRewards.forEach(r => map.set(r.code.toUpperCase(), r));
                    prev.forEach(p => {
                      if (p.code && !map.has(p.code.toUpperCase()) && (!p.owner_phone || normalizePhone(p.owner_phone) === cleanPhone)) {
                        map.set(p.code.toUpperCase(), p);
                      }
                    });
                    const nextRewards = Array.from(map.values());
                    writeUserStorage('ruang_rasa_redeemed_vouchers', cleanPhone, nextRewards);
                    return nextRewards;
                  });
                }
                if (Array.isArray(vData.used_codes) && vData.used_codes.length > 0) {
                  setUsedVouchers(prev => {
                    const mergedUsed = [...new Set([
                      ...prev.map(x => String(x).toUpperCase().trim()),
                      ...vData.used_codes.map(x => String(x).toUpperCase().trim())
                    ])];
                    writeUserStorage('ruang_rasa_used_vouchers', cleanPhone, mergedUsed);
                    return mergedUsed;
                  });
                }
              }
              setAppliedVoucher(av => {
                if (!av || av.subscriptionId || !av.code) return av;
                const matched = dbMap.get(String(av.code).toUpperCase());
                if (matched && matched.aktif === false) return null;
                return av;
              });
            }
          } catch (e) {}
          try {
            // 4. Sinkronisasi Katalog Voucher Tukar Poin
            const prRes = await fetch('api.php?action=get_point_rewards');
            const prData = await prRes.json();
            if (isMounted && prData.status === 'success' && Array.isArray(prData.rewards) && prData.rewards.length > 0) {
              setPointRewards(prData.rewards);
            }
          } catch (e) {}
          try {
            // 5. Sinkronisasi Katalog Paket Membership / Langganan
            const spRes = await fetch('api.php?action=get_subscription_packages');
            const spData = await spRes.json();
            if (isMounted && spData.status === 'success' && spData.db_connected && Array.isArray(spData.packages)) {
              setSubscriptionPackages(spData.packages);
            }
          } catch (e) {}
          try {
            // 6. Sinkronisasi Status Stok Menu (TERSEDIA / HABIS) & Menu Baru Admin -> Pelanggan
            const pollStartedAt = Date.now();
            const msRes = await fetch('api.php?action=get_menu_states');
            const msData = await msRes.json();
            const lockUntil = window.__ruangRasaPauseMenuSyncUntil || 0;
            if (isMounted && pollStartedAt >= lockUntil && Date.now() >= lockUntil && msData.status === 'success' && msData.db_connected && Array.isArray(msData.states)) {
              const stateById = new Map();
              const stateByName = new Map();
              msData.states.forEach(st => {
                stateById.set(st.id, st);
                if (st.nama) stateByName.set(String(st.nama).toLowerCase(), st);
              });
              const localObj = {};
              msData.states.forEach(st => { localObj[st.id] = st; });
              try { localStorage.setItem('ruang_rasa_menu_states', JSON.stringify(localObj)); } catch {}

              setMenuData(prev => {
                const nextData = {};
                for (const cat in prev) {
                  nextData[cat] = (prev[cat] || [])
                    .filter(p => !(stateById.get(p.id)?.isDeleted))
                    .map(p => {
                      const st = stateById.get(p.id) || stateByName.get((p.nama || '').toLowerCase());
                      if (st && st.status && st.status !== (p.status || 'TERSEDIA')) {
                        return { ...p, status: st.status };
                      }
                      return p;
                    });
                }
                msData.states.forEach(st => {
                  if (st.isCustom && !st.isDeleted && st.kategori) {
                    if (!nextData[st.kategori]) nextData[st.kategori] = [];
                    if (!nextData[st.kategori].some(p => p.id === st.id)) {
                      nextData[st.kategori].unshift({
                        id: st.id,
                        nama: st.nama,
                        harga: st.harga,
                        gambar: st.gambar || IMAGES.vanillaLatte,
                        status: st.status || 'TERSEDIA',
                        isCustom: true
                      });
                    }
                  }
                });
                return nextData;
              });
            }
          } catch (e) {}
        };

        // Sinkronisasi awal langsung saat dimuat
        syncDatabaseData();

        // Polling live setiap 2.5 detik (pesanan & meja HP otomatis sinkron ke laptop!)
        const interval = setInterval(syncDatabaseData, 2500);

        return () => {
          isMounted = false;
          clearInterval(interval);
        };
      }, [appMode, user.phone]);

      // Live Countdown Timer for Payment
      useEffect(() => {
        let timer = null;
        if (currentScreen === 'pembayaran') {
          timer = setInterval(() => {
            setCountdownSeconds(s => (s > 0 ? s - 1 : 0));
          }, 1000);
        }
        return () => clearInterval(timer);
      }, [currentScreen]);

      const formattedTimer = useMemo(() => {
        const m = Math.floor(countdownSeconds / 60);
        const s = countdownSeconds % 60;
        return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
      }, [countdownSeconds]);

      // Menu & Search
      const [selectedCategory, setSelectedCategory] = useState('Combo Hemat');
      const [searchQuery, setSearchQuery] = useState('');
      const [searchFocused, setSearchFocused] = useState(false);

      // Pencarian menu di SEMUA kategori
      const searchMatchingItems = useMemo(() => {
        if (!searchQuery.trim()) return [];
        const q = searchQuery.toLowerCase().trim();
        const list = [];
        const seen = new Set();
        Object.entries(menuData).forEach(([cat, prods]) => {
          (prods || []).forEach(p => {
            if (!seen.has(p.id) && (
              p.nama.toLowerCase().includes(q) || 
              cat.toLowerCase().includes(q)
            )) {
              seen.add(p.id);
              list.push({ ...p, kategori: cat });
            }
          });
        });
        return list;
      }, [menuData, searchQuery]);

      // Active Product for Customizer
      const [selectedProduct, setSelectedProduct] = useState({
        id: 'vanilla_latte',
        nama: 'Vanilla latte',
        sub: 'Latte ukuran reguler',
        harga: 23000,
        gambar: IMAGES.vanillaLatte
      });

      // Customizer Options
      const [customTemp, setCustomTemp] = useState('Ice');
      const [customSize, setCustomSize] = useState('Regular');
      const [customBlend, setCustomBlend] = useState('Regular');
      const [customMilk, setCustomMilk] = useState('Regular');
      const [customIce, setCustomIce] = useState('Normal');
      const [customQty, setCustomQty] = useState(1);
      const [comboRadio, setComboRadio] = useState('Vanilla latte');
      const [comboQty, setComboQty] = useState(1);

      // Food & Special Drink Customizer Options
      const [customSpicy, setCustomSpicy] = useState('Level 1');
      const [customPortion, setCustomPortion] = useState('Regular');
      const [customSide, setCustomSide] = useState('Nasi Putih');
      const [customFoodTopping, setCustomFoodTopping] = useState('Tanpa Tambahan');
      const [customSugar, setCustomSugar] = useState('Normal');
      const [customDrinkTopping, setCustomDrinkTopping] = useState('Tanpa Topping');
      const [customToastLevel, setCustomToastLevel] = useState('Panggang Lembut');

      // Cart State
      const [cartItems, setCartItems] = useState([]);
      const [appliedVoucher, setAppliedVoucher] = useState(null);

      // Used Vouchers (Tersimpan per akun pelanggan agar tidak tercampur antar akun)
      const [usedVouchers, setUsedVouchers] = useState([]);
      const [inputVoucherCode, setInputVoucherCode] = useState('');
      const [voucherMsg, setVoucherMsg] = useState({ text: '', type: '' });

      const isVoucherUsed = (code) => {
        if (!code) return false;
        const c = String(code).toUpperCase().trim();
        return usedVouchers.some(u => String(u).toUpperCase().trim() === c);
      };

      // Point History & Redeemed Vouchers (terisolasi per akun)
      const [pointHistory, setPointHistory] = useState([]);
      const [redeemedRewards, setRedeemedRewards] = useState([]);
      const [lastEarnedPoints, setLastEarnedPoints] = useState({ pts: 0, xp: 0 });
      const [isRedeemingPoint, setIsRedeemingPoint] = useState(false);

      const addPointHistoryEntry = (entry) => {
        const cleanPhone = normalizePhone(user.phone);
        setPointHistory(prev => {
          const updated = [entry, ...prev].slice(0, 50);
          if (cleanPhone) writeUserStorage('ruang_rasa_point_history', cleanPhone, updated);
          return updated;
        });
      };

      useEffect(() => {
        const cleanPhone = normalizePhone(user.phone);
        if (!cleanPhone) {
          setPointHistory([]);
          return;
        }
        if (currentScreen === 'loyalty' || currentScreen === 'rasa_point' || currentScreen === 'home') {
          fetch(`api.php?action=get_point_history&phone=${encodeURIComponent(cleanPhone)}`)
            .then(r => r.json())
            .then(d => {
              if (activePhoneRef.current !== cleanPhone) return;
              if (d && d.status === 'success') {
                if (d.found && typeof d.points === 'number' && d.points >= 0) {
                  setUser(u => ({ ...u, points: d.points, exp: typeof d.exp === 'number' ? d.exp : u.exp }));
                }
                if (Array.isArray(d.history)) {
                  setPointHistory(d.history);
                  writeUserStorage('ruang_rasa_point_history', cleanPhone, d.history);
                }
              }
            })
            .catch(() => {});
        }
      }, [currentScreen, user.phone]);

      // Orders
      const [activeOrderTab, setActiveOrderTab] = useState('Ongoing');

      // QR Code & Tabs State
      const [qrTab, setQrTab] = useState('My QR');
      const [langgananTab, setLanggananTab] = useState('Pencarian');

      // Langganan / Subscription State (terisolasi per akun)
      const [userSubscriptions, setUserSubscriptions] = useState([]);
      const [selectedSubToBuy, setSelectedSubToBuy] = useState(null);
      const [subPaymentMethod, setSubPaymentMethod] = useState('DANA');
      const [isBuyingSub, setIsBuyingSub] = useState(false);
      const [subPayStage, setSubPayStage] = useState('summary'); // 'summary' | 'gateway' | 'pin' | 'processing' | 'success'
      const [subEwalletPhone, setSubEwalletPhone] = useState('081234567890');
      const [subPinCode, setSubPinCode] = useState('');
      const [subPinError, setSubPinError] = useState('');
      const [subCountdown, setSubCountdown] = useState(900);
      const [subPayReceipt, setSubPayReceipt] = useState(null);
      const [ewalletBalances, setEwalletBalances] = useState(DEFAULT_EWALLET_BALANCES);

      // Ganti & bersihkan seluruh state + cache lokal saat login / daftar / logout antar akun pelanggan
      const switchCustomerSession = (nextCustomer, opts = {}) => {
        const nextPhone = normalizePhone(nextCustomer?.phone || '');
        activePhoneRef.current = nextPhone;
        setUser({
          nama: nextCustomer?.nama || '',
          phone: nextPhone,
          points: nextCustomer?.points ?? 0,
          exp: nextCustomer?.exp ?? 0,
          vouchers: nextCustomer?.vouchers ?? 0,
          subscriber: nextCustomer?.subscriber ?? 0,
          referralCode: nextCustomer?.referralCode || ''
        });
        if (appMode !== 'customer') return;
        setOrders([]);
        setCartItems([]);
        setPendingCashOrder(null);
        setSelectedOrderForRating(null);
        setLastEarnedPoints({ pts: 0, xp: 0 });
        setVoucherMsg({ text: '', type: '' });

        const savedUsed = nextPhone ? readUserStorage('ruang_rasa_used_vouchers', nextPhone, []) : [];
        const savedPts = nextPhone ? readUserStorage('ruang_rasa_point_history', nextPhone, []) : [];
        const savedRedeemed = nextPhone ? readUserStorage('ruang_rasa_redeemed_vouchers', nextPhone, []) : [];
        const savedSubs = nextPhone ? readUserStorage('ruang_rasa_subscriptions', nextPhone, []) : [];
        const savedEw = nextPhone ? readUserStorage('ruang_rasa_ewallet_balances', nextPhone, DEFAULT_EWALLET_BALANCES) : DEFAULT_EWALLET_BALANCES;

        setUsedVouchers(Array.isArray(savedUsed) ? savedUsed : []);
        setPointHistory(Array.isArray(savedPts) ? savedPts : []);
        setRedeemedRewards(Array.isArray(savedRedeemed) ? savedRedeemed : []);
        setUserSubscriptions(Array.isArray(savedSubs) ? savedSubs : []);
        setEwalletBalances(savedEw || DEFAULT_EWALLET_BALANCES);

        const hasRef50 = opts.preserveRef50 ?? (nextPhone ? Boolean(readUserStorage('ruang_rasa_ref_voucher', nextPhone, false)) : false);
        const alreadyUsedRef50 = Array.isArray(savedUsed) && savedUsed.some(u => String(u).toUpperCase().trim() === 'REF50');

        if (hasRef50 && !alreadyUsedRef50) {
          const refVoucher = {
            id: 'V_REF50',
            code: 'REF50',
            name: 'Diskon 50% Referral Pendaftaran',
            tipe: 'voucher',
            hidden: false,
            discPercent: 50,
            minOrder: 0,
            sub: 'Hadiah daftar pakai kode referral',
            exp: '31 Des 2026',
            aktif: true
          };
          setVoucherList(prev => [
            refVoucher,
            ...prev.filter(v => v.code !== 'REF50' && (!v.owner_phone || normalizePhone(v.owner_phone) === nextPhone))
          ]);
          setAppliedVoucher(opts.preserveRef50 ? refVoucher : null);
          setRegReferralApplied(Boolean(opts.preserveRef50));
        } else {
          setVoucherList(prev => prev.filter(v => v.code !== 'REF50' && (!v.owner_phone || (nextPhone && normalizePhone(v.owner_phone) === nextPhone))));
          setAppliedVoucher(null);
          setRegReferralApplied(false);
        }
      };

      const EWALLET_CONFIG = {
        DANA: { name: 'DANA', color: 'from-[#118EEA] to-[#0D6EC7]', accent: 'text-[#118EEA]', bgSoft: 'bg-sky-50 border-sky-200', badge: 'Instan • Bebas Admin', tag: 'DOMPET DIGITAL DANA' },
        GoPay: { name: 'GoPay', color: 'from-[#00AA13] to-[#00880F]', accent: 'text-emerald-600', bgSoft: 'bg-emerald-50 border-emerald-200', badge: 'GoPay Later / Saldo', tag: 'GOPAY CHECKOUT' },
        OVO: { name: 'OVO', color: 'from-[#4C3494] to-[#372273]', accent: 'text-purple-700', bgSoft: 'bg-purple-50 border-purple-200', badge: 'OVO Cash Instan', tag: 'OVO PAYMENT GATEWAY' },
        ShopeePay: { name: 'ShopeePay', color: 'from-[#EE4D2D] to-[#C8371B]', accent: 'text-orange-600', bgSoft: 'bg-orange-50 border-orange-200', badge: 'Bebas Biaya Admin', tag: 'SHOPEEPAY' },
        QRIS: { name: 'QRIS', color: 'from-stone-900 to-stone-800', accent: 'text-rose-600', bgSoft: 'bg-rose-50 border-rose-200', badge: 'Scan Semua E-Wallet', tag: 'QRIS NASIONAL GPN' }
      };

      const openSubCheckout = (pkg) => {
        setSelectedSubToBuy(pkg);
        setSubPayStage('summary');
        setSubEwalletPhone(user.phone || '081234567890');
        setSubPinCode('');
        setSubPinError('');
        setSubCountdown(900);
        setSubPayReceipt(null);
      };

      useEffect(() => {
        if (!selectedSubToBuy || (subPayStage !== 'gateway' && subPayStage !== 'pin')) return;
        const timer = setInterval(() => {
          setSubCountdown(prev => (prev > 0 ? prev - 1 : 0));
        }, 1000);
        return () => clearInterval(timer);
      }, [selectedSubToBuy, subPayStage]);

      const formatSubTimer = useMemo(() => {
        const m = Math.floor(subCountdown / 60);
        const s = subCountdown % 60;
        return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
      }, [subCountdown]);

      const isSubActive = (sub) => {
        if (!sub || sub.aktif === false) return false;
        if ((sub.kuotaSisa || 0) <= 0) return false;
        const exp = new Date((sub.expiresAt || '').replace(' ', 'T'));
        if (isNaN(exp.getTime())) return true;
        return exp.getTime() > Date.now();
      };

      const getRemainingDays = (expiresAt) => {
        const exp = new Date((expiresAt || '').replace(' ', 'T'));
        if (isNaN(exp.getTime())) return 0;
        const diff = Math.ceil((exp.getTime() - Date.now()) / (1000 * 60 * 60 * 24));
        return Math.max(0, diff);
      };

      const formatSubExpiryDate = (expiresAt) => {
        const exp = new Date((expiresAt || '').replace(' ', 'T'));
        if (isNaN(exp.getTime())) return '-';
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
        return `${exp.getDate()} ${months[exp.getMonth()]} ${exp.getFullYear()}`;
      };

      const activeSubscriptions = useMemo(() => userSubscriptions.filter(isSubActive), [userSubscriptions]);
      const historySubscriptions = useMemo(() => userSubscriptions.filter(s => !isSubActive(s)), [userSubscriptions]);

      useEffect(() => {
        const cleanPhone = normalizePhone(user.phone);
        if (!cleanPhone) {
          setUserSubscriptions([]);
          return;
        }
        if (currentScreen === 'langganan' || currentScreen === 'home' || currentScreen === 'profile') {
          fetch(`api.php?action=get_subscriptions&phone=${encodeURIComponent(cleanPhone)}`)
            .then(r => r.json())
            .then(d => {
              if (activePhoneRef.current !== cleanPhone) return;
              if (d && d.status === 'success' && Array.isArray(d.subscriptions)) {
                setUserSubscriptions(d.subscriptions);
                writeUserStorage('ruang_rasa_subscriptions', cleanPhone, d.subscriptions);
              }
            })
            .catch(() => {});
        }
      }, [currentScreen, user.phone]);

      const handleBuySubscription = async (pkg, pinToVerify = '') => {
        if (!pkg || isBuyingSub) return;

        // Validasi saldo E-Wallet sebelum memproses (QRIS bebas pakai rekening/ewallet mana saja)
        const currentBal = ewalletBalances[subPaymentMethod] ?? 0;
        if (subPaymentMethod !== 'QRIS' && currentBal < pkg.hargaPaket) {
          setSubPinError(`Saldo ${subPaymentMethod} tidak cukup (${formatRp(currentBal)}). Silakan isi saldo atau pilih metode lain.`);
          return;
        }
        if (subPaymentMethod !== 'QRIS' && pinToVerify.length < 6) {
          setSubPinError('Masukkan 6 digit PIN keamanan E-Wallet terlebih dahulu.');
          return;
        }

        setSubPinError('');
        setIsBuyingSub(true);
        setSubPayStage('processing');

        // Simulasi komunikasi server gateway e-wallet sungguhan
        await new Promise(r => setTimeout(r, 1400));

        const now = new Date();
        const exp = new Date(now.getTime() + (pkg.durationDays || 30) * 24 * 60 * 60 * 1000);
        const pad = (n) => String(n).padStart(2, '0');
        const fmtDt = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;

        let newSub = {
          id: 'SUB_' + Date.now(),
          dbId: 0,
          packageId: pkg.packageId,
          name: pkg.name,
          badge: pkg.badge,
          hargaPaket: pkg.hargaPaket,
          hargaCoret: pkg.hargaCoret,
          discPercent: pkg.discPercent || 0,
          discNominal: pkg.discNominal || 0,
          freeDelivery: !!pkg.freeDelivery,
          kuotaTotal: pkg.kuotaTotal,
          kuotaSisa: pkg.kuotaTotal,
          kuotaUnit: pkg.kuotaUnit || 'Cup',
          menusText: pkg.menusText,
          filterCategory: pkg.filterCategory || 'Teman Rasa',
          paymentMethod: subPaymentMethod,
          boughtAt: fmtDt(now),
          expiresAt: fmtDt(exp),
          aktif: true
        };

        try {
          const res = await fetch('api.php?action=buy_subscription', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              ...pkg,
              phone: user.phone || subEwalletPhone || '',
              paymentMethod: subPaymentMethod
            })
          });
          const data = await res.json();
          if (data && data.status === 'success' && data.subscription) {
            newSub = { ...newSub, ...data.subscription };
          }
        } catch (e) {}

        // Potong saldo E-Wallet per akun
        const newBal = Math.max(0, currentBal - pkg.hargaPaket);
        const activeUserPhone = normalizePhone(user.phone);
        setEwalletBalances(prev => {
          const updated = { ...prev, [subPaymentMethod]: newBal };
          if (activeUserPhone) writeUserStorage('ruang_rasa_ewallet_balances', activeUserPhone, updated);
          return updated;
        });

        setUserSubscriptions(prev => {
          const updated = [newSub, ...prev];
          if (activeUserPhone) writeUserStorage('ruang_rasa_subscriptions', activeUserPhone, updated);
          return updated;
        });
        setUser(u => ({ ...u, subscriber: (u.subscriber || 0) + 1 }));

        const trxRef = `TRX-${subPaymentMethod.toUpperCase().slice(0, 3)}-${Math.floor(10000000 + Math.random() * 89999999)}`;
        setSubPayReceipt({
          trxId: trxRef,
          method: subPaymentMethod,
          phone: subEwalletPhone,
          packageName: pkg.name,
          amount: pkg.hargaPaket,
          remainingBalance: newBal,
          paidAt: fmtDt(now)
        });
        setIsBuyingSub(false);
        setSubPayStage('success');
        if (window.confetti) {
          window.confetti({ particleCount: 70, spread: 65, origin: { y: 0.6 } });
        }
        showToast(`Pembayaran ${subPaymentMethod} berhasil! Paket ${pkg.name} aktif.`);
      };

      const handleSubPinPress = (val) => {
        if (!selectedSubToBuy || isBuyingSub) return;
        setSubPinError('');
        if (val === 'DEL') {
          setSubPinCode(prev => prev.slice(0, -1));
          return;
        }
        if (subPinCode.length >= 6) return;
        const nextPin = subPinCode + String(val);
        setSubPinCode(nextPin);
        if (nextPin.length === 6) {
          setTimeout(() => {
            handleBuySubscription(selectedSubToBuy, nextPin);
          }, 220);
        }
      };

      const handleTopUpEwalletDemo = (method) => {
        const activeUserPhone = normalizePhone(user.phone);
        setEwalletBalances(prev => {
          const updated = { ...prev, [method]: (prev[method] || 0) + 100000 };
          if (activeUserPhone) writeUserStorage('ruang_rasa_ewallet_balances', activeUserPhone, updated);
          return updated;
        });
        setSubPinError('');
        showToast(`Top up saldo ${method} +Rp 100.000 berhasil!`);
      };

      const handleUseSubscription = (sub, target = 'menu') => {
        if (!sub || !isSubActive(sub)) {
          showToast('Paket langganan sudah habis atau kedaluwarsa.');
          return;
        }
        const allCatalogMenuNames = Object.values(menuData).flat().map(p => (p.nama || '').toLowerCase());
        const rawCandidates = [
          ...(Array.isArray(sub.menuTags) ? sub.menuTags : []),
          ...((sub.menusText || '').split(/[,&]+/).map(s => s.trim()))
        ].filter(Boolean);
        const isAllMenus = (sub.menusText || '').toLowerCase().includes('semua menu') || rawCandidates.some(c => c.toLowerCase() === 'semua menu');
        const exactMenus = isAllMenus
          ? []
          : [...new Set(rawCandidates.filter(c => allCatalogMenuNames.includes(c.toLowerCase())))];

        setAppliedVoucher({
          code: `PASS-${sub.name.toUpperCase().replace(/\s+/g, '')}`,
          name: `Langganan: ${sub.name}`,
          desc: sub.freeDelivery
            ? `${sub.discPercent ? `Diskon ${sub.discPercent}%` : `Potongan ${formatRp(sub.discNominal)}`} + Gratis Ongkir`
            : `${sub.discPercent ? `Diskon ${sub.discPercent}%` : `Potongan ${formatRp(sub.discNominal)}`} (Sisa ${sub.kuotaSisa}/${sub.kuotaTotal} ${sub.kuotaUnit})`,
          discPercent: sub.discPercent || 0,
          discNominal: sub.discNominal || 0,
          freeDelivery: !!sub.freeDelivery,
          applicableMenus: exactMenus.length > 0 ? exactMenus : null,
          subscriptionId: sub.id,
          dbId: sub.dbId || 0
        });

        if (target === 'checkout' && cartItems.length > 0) {
          setCurrentScreen('detail_pesanan');
          showToast(exactMenus.length > 0
            ? `Promo ${sub.name} terpasang (berlaku untuk ${exactMenus.slice(0, 2).join(', ')}${exactMenus.length > 2 ? ', dll.' : ''})!`
            : `Voucher ${sub.name} terpasang di Checkout!`);
        } else {
          setSearchQuery('');
          if (sub.filterCategory) {
            setSelectedCategory(sub.filterCategory);
          }
          setCurrentScreen('menu');
          showToast(exactMenus.length > 0
            ? `Promo aktif! Pilih menu: ${exactMenus.slice(0, 3).join(', ')}`
            : `Voucher ${sub.name} aktif! Silakan pilih menu.`);
        }
      };

      // Auto Transition Splash Frames
      useEffect(() => {
        if (currentScreen === 'splash') {
          const t1 = setTimeout(() => setSplashStep(2), 1200);
          const t2 = setTimeout(() => setSplashStep(3), 2400);
          const t3 = setTimeout(() => setSplashStep(4), 3800);
          return () => { clearTimeout(t1); clearTimeout(t2); clearTimeout(t3); };
        }
      }, [currentScreen]);

      // Calculations
      const cartSubtotal = useMemo(() => {
        return cartItems.reduce((acc, item) => acc + (item.hargaSatuan * item.qty), 0);
      }, [cartItems]);

      const deliveryFee = useMemo(() => {
        if (appliedVoucher && appliedVoucher.freeDelivery) return 0;
        return orderModa === 'Delivery' ? 10000 : 0;
      }, [orderModa, appliedVoucher]);

      const discountAmount = useMemo(() => {
        if (!appliedVoucher) return 0;
        let baseSubtotal = cartSubtotal;
        if (Array.isArray(appliedVoucher.applicableMenus) && appliedVoucher.applicableMenus.length > 0) {
          baseSubtotal = cartItems
            .filter(item => appliedVoucher.applicableMenus.some(m =>
              (item.nama || '').toLowerCase() === m.toLowerCase() ||
              (item.nama || '').toLowerCase().includes(m.toLowerCase())
            ))
            .reduce((acc, item) => acc + (item.hargaSatuan * item.qty), 0);
        }
        if (baseSubtotal <= 0) return 0;
        if (appliedVoucher.discPercent) {
          return Math.round((baseSubtotal * appliedVoucher.discPercent) / 100);
        }
        if (appliedVoucher.discNominal) {
          return Math.min(appliedVoucher.discNominal, baseSubtotal);
        }
        return 0;
      }, [appliedVoucher, cartSubtotal, cartItems]);

      const cartTotal = useMemo(() => {
        return Math.max(0, cartSubtotal + deliveryFee - discountAmount);
      }, [cartSubtotal, deliveryFee, discountAmount]);

      const jiwaPointsEarned = useMemo(() => (cartTotal > 0 ? Math.max(5, Math.round(cartTotal / 1000)) : 0), [cartTotal]);
      const xpEarned = useMemo(() => (cartTotal > 0 ? Math.max(10, Math.round(cartTotal / 1500)) : 0), [cartTotal]);

      // Cart Item Management
      const updateItemQty = (id, delta) => {
        setCartItems(prev => {
          return prev.map(item => {
            if (item.id === id) {
              const newQty = item.qty + delta;
              return newQty > 0 ? { ...item, qty: newQty } : null;
            }
            return item;
          }).filter(Boolean);
        });
      };

      // Helper untuk mendeteksi jenis kustomisasi produk:
      // 'food_meal' | 'snack' | 'sweet_toast' | 'drink_non_coffee' | 'coffee'
      const getProductType = (prod) => {
        if (!prod) return 'coffee';
        if (prod.isCombo) return 'combo';
        const cat = prod.category || '';
        const name = (prod.nama || '').toLowerCase();

        // 1. Toast / Roti Manis
        if (name.includes('choco crunchy') || name.includes('choco cheese') || name.includes('klasik toast')) {
          return 'sweet_toast';
        }

        // 2. Camilan / Finger Food
        if (cat === 'Kunyah Rasa' || ['tahu walik', 'cireng', 'french fries', 'fries', 'chiken nugget', 'nugget', 'kentang'].some(k => name.includes(k))) {
          return 'snack';
        }

        // 3. Makanan Utama / Makanan Berat
        if (cat === 'Rasa Utama' || cat === 'Ruang Gigit' || ['ayam', 'geprek', 'rice bowl', 'nasi', 'mie', 'beef', 'teriyaki', 'bakar', 'omelate', 'crispy chiken', 'smoked beef'].some(k => name.includes(k))) {
          return 'food_meal';
        }

        // 4. Minuman Non-Kopi & Teh Segar
        if (cat === 'Segar Rasa' || cat === 'Tanpa Ragu' || ['lemon tea', 'peach tea', 'lychee tea', 'tea', 'lemonade', 'milo', 'avocado', 'choco', 'susu'].some(k => name.includes(k))) {
          return 'drink_non_coffee';
        }

        // 5. Default Kopi (Teman Rasa, Rasa Lebih, dll.)
        return 'coffee';
      };

      const getProductExtraPrice = () => {
        const pType = getProductType(selectedProduct);
        let extra = 0;
        if (pType === 'food_meal') {
          if (customPortion === 'Jumbo') extra += 5000;
          if (customSide === 'Ekstra Nasi') extra += 4000;
          if (customFoodTopping === 'Telur Mata Sapi' || customFoodTopping === 'Keju Melt') extra += 4000;
          if (customFoodTopping === 'Sambal Bawang') extra += 2000;
        } else if (pType === 'snack') {
          if (customPortion === 'Jumbo') extra += 5000;
          if (customSide === 'Bumbu BBQ') extra += 2000;
          if (customFoodTopping === 'Keju Tabur') extra += 3000;
          if (customFoodTopping === 'Saus Keju Melt') extra += 4000;
        } else if (pType === 'sweet_toast') {
          if (customPortion === 'Jumbo') extra += 5000;
          if (customFoodTopping === 'Keju Parut' || customFoodTopping === 'Ekstra Coklat') extra += 4000;
          if (customFoodTopping === 'Susu Kental Manis') extra += 2000;
        } else if (pType === 'drink_non_coffee') {
          if (customSize === 'Large') extra += 4000;
          if (customDrinkTopping === 'Boba' || customDrinkTopping === 'Grass Jelly' || customDrinkTopping === 'Nata de Coco') extra += 3000;
        } else {
          // coffee
          if (customSize === 'Large') extra += 4000;
          if (customMilk !== 'Regular') extra += 3000;
        }
        return extra;
      };

      const openProductDetail = (prod) => {
        // Ambil data produk terbaru dari menuData agar nilai rating dan terjual selalu live
        let liveProd = prod ? { ...prod } : {};
        let foundCategory = prod?.category || null;
        if (prod && (prod.id || prod.nama)) {
          for (const cat in menuData) {
            const found = menuData[cat]?.find(p => p.id === prod.id || p.nama === prod.nama);
            if (found) {
              liveProd = { ...found, category: cat };
              foundCategory = cat;
              break;
            }
          }
        }
        if (!liveProd.category && foundCategory) {
          liveProd.category = foundCategory;
        }
        if ((liveProd.status || '').toUpperCase() === 'HABIS') {
          showToast(`⛔ Maaf, stok menu "${liveProd.nama}" sedang habis!`);
          return;
        }
        setSelectedProduct(liveProd);

        if (liveProd.isCombo) {
          setComboQty(1);
          setComboRadio('Vanilla latte');
          setCurrentScreen('detail_combo');
        } else {
          const pType = getProductType(liveProd);
          if (pType === 'food_meal') {
            setCustomSpicy('Level 1');
            setCustomPortion('Regular');
            setCustomSide('Nasi Putih');
            setCustomFoodTopping('Tanpa Tambahan');
          } else if (pType === 'snack') {
            setCustomSpicy('Level 1');
            setCustomPortion('Regular');
            setCustomSide('Saus Sambal');
            setCustomFoodTopping('Tanpa Tambahan');
          } else if (pType === 'sweet_toast') {
            setCustomToastLevel('Panggang Lembut');
            setCustomSugar('Normal');
            setCustomPortion('Regular');
            setCustomFoodTopping('Tanpa Tambahan');
          } else if (pType === 'drink_non_coffee') {
            setCustomTemp('Ice');
            setCustomSize('Regular');
            setCustomSugar('Normal');
            setCustomDrinkTopping('Tanpa Topping');
            setCustomIce('Normal');
          } else {
            // coffee
            setCustomTemp('Ice');
            setCustomSize('Regular');
            setCustomBlend('Regular');
            setCustomMilk('Regular');
            setCustomIce('Normal');
          }
          setCustomQty(1);
          setCurrentScreen('detail_vanilla');
        }
      };

      const handleAddToCart = () => {
        const pType = getProductType(selectedProduct);
        const extra = getProductExtraPrice();
        let subText = '';

        if (pType === 'food_meal') {
          const parts = [customSpicy, customPortion, customSide];
          if (customFoodTopping && customFoodTopping !== 'Tanpa Tambahan') parts.push(customFoodTopping);
          subText = parts.join(', ');
        } else if (pType === 'snack') {
          const parts = [customSpicy, customPortion, customSide];
          if (customFoodTopping && customFoodTopping !== 'Tanpa Tambahan') parts.push(customFoodTopping);
          subText = parts.join(', ');
        } else if (pType === 'sweet_toast') {
          const parts = [customToastLevel, customSugar, customPortion];
          if (customFoodTopping && customFoodTopping !== 'Tanpa Tambahan') parts.push(customFoodTopping);
          subText = parts.join(', ');
        } else if (pType === 'drink_non_coffee') {
          const parts = [customTemp, customSize, customSugar];
          if (customTemp === 'Ice') parts.push(customIce + ' Ice');
          if (customDrinkTopping && customDrinkTopping !== 'Tanpa Topping') parts.push(customDrinkTopping);
          subText = parts.join(', ');
        } else {
          const parts = [customTemp, customSize, customBlend, customMilk];
          if (customTemp === 'Ice') parts.push(customIce + ' Ice');
          subText = parts.join(', ');
        }

        const newItem = {
          id: 'cart_' + Date.now(),
          productId: selectedProduct?.id,
          KodeProduk: selectedProduct?.id,
          nama: selectedProduct.nama,
          sub: subText,
          hargaSatuan: selectedProduct.harga + extra,
          qty: customQty,
          gambar: selectedProduct.gambar
        };

        setCartItems(prev => [...prev, newItem]);
        showToast(`+${customQty} ${selectedProduct.nama} dimasukkan!`);
        setCurrentScreen('menu');
      };

      const handleDeleteHistoryOrder = (orderId) => {
        const cleanPhone = normalizePhone(user.phone);
        let deletedIds = readUserStorage('ruang_rasa_deleted_orders', cleanPhone, []);
        if (!Array.isArray(deletedIds)) deletedIds = [];
        if (!deletedIds.includes(orderId)) {
          deletedIds.push(orderId);
          writeUserStorage('ruang_rasa_deleted_orders', cleanPhone, deletedIds);
        }
        setOrders(prev => prev.filter(o => o.id !== orderId));
        if (cleanPhone) {
          fetch(`api.php?action=delete_order&id=${encodeURIComponent(orderId)}&phone=${encodeURIComponent(cleanPhone)}`, { method: 'POST' }).catch(()=>{});
        }
        showToast(`Pesanan #${orderId} berhasil dihapus dari riwayat.`);
      };

      const handleClearAllHistory = () => {
        const cleanPhone = normalizePhone(user.phone);
        const completedIds = customerOrders.filter(o => o.status === 'Selesai').map(o => o.id);
        if (completedIds.length === 0) return;
        let deletedIds = readUserStorage('ruang_rasa_deleted_orders', cleanPhone, []);
        if (!Array.isArray(deletedIds)) deletedIds = [];
        completedIds.forEach(id => {
          if (!deletedIds.includes(id)) deletedIds.push(id);
        });
        writeUserStorage('ruang_rasa_deleted_orders', cleanPhone, deletedIds);
        setOrders(prev => prev.filter(o => !completedIds.includes(o.id)));
        if (cleanPhone) {
          fetch(`api.php?action=clear_history&phone=${encodeURIComponent(cleanPhone)}`, { method: 'POST' }).catch(()=>{});
        }
        showToast('Semua riwayat pesanan selesai telah dibersihkan!');
      };

      const handleAddComboToCart = () => {
        const newItem = {
          id: 'cart_cb_' + Date.now(),
          productId: selectedProduct?.id,
          KodeProduk: selectedProduct?.id,
          nama: selectedProduct.nama || 'Combo Minuman dan Toast 25k',
          sub: comboRadio,
          hargaSatuan: selectedProduct.harga || 25000,
          hargaCoret: 40000,
          qty: comboQty,
          gambar: selectedProduct.gambar || IMAGES.comboHero
        };
        setCartItems(prev => [...prev, newItem]);
        showToast(`+${comboQty} Paket Combo dimasukkan!`);
        setCurrentScreen('menu');
      };

      // Navigasi ke Halaman Pembayaran
      const handleLanjutPembayaran = () => {
        if (cartItems.length === 0) {
          showToast('Keranjang masih kosong!');
          return;
        }
        const allProds = Object.values(menuData).flat();
        const habIsInCart = cartItems.find(ci => {
          const matched = allProds.find(p => p.id === ci.productId || p.nama === ci.nama);
          return matched && (matched.status || '').toUpperCase() === 'HABIS';
        });
        if (habIsInCart) {
          alert(`Maaf, menu "${habIsInCart.nama}" di keranjang Anda baru saja HABIS. Silakan hapus item tersebut dari keranjang terlebih dahulu!`);
          return;
        }
        if (orderModa === 'Dine In') {
          if (!tableNo) {
            showToast('Silakan pilih nomor meja Anda terlebih dahulu!');
            setAddressModalOpen(true);
            return;
          }
          if (isTableOccupied(tableNo)) {
            alert(`Maaf! ${tableNo} sedang digunakan oleh pelanggan lain. Silakan pilih meja yang masih kosong.`);
            setAddressModalOpen(true);
            return;
          }
        }
        setCashPayCode(generateCashCode());
        setPendingCashOrder(null);
        setCountdownSeconds(895);
        setCurrentScreen('pembayaran');
      };

      // Konfirmasi Pembayaran Berhasil (Untuk Cash menunggu input kode oleh Kasir)
      const handleConfirmPayment = () => {
        if (orderModa === 'Dine In') {
          if (!tableNo) {
            alert('Silakan pilih nomor meja Anda terlebih dahulu!');
            setAddressModalOpen(true);
            return;
          }
          if (isTableOccupied(tableNo)) {
            alert(`Maaf! ${tableNo} saat ini sedang digunakan oleh pelanggan lain. Silakan pilih meja yang masih kosong.`);
            setAddressModalOpen(true);
            return;
          }
        }

        setIsVerifyingPayment(true);

        const isCashPay = selectedPayment.id === 'CASH' || (selectedPayment.nama || '').toLowerCase().includes('tunai');
        const voucherCode = appliedVoucher ? (appliedVoucher.code || appliedVoucher.name) : null;
        const ptsToEarn = jiwaPointsEarned;
        const xpToEarn = xpEarned;
        const activeCashCode = isCashPay ? cashPayCode : null;
        const cleanUserPhone = normalizePhone(user.phone);
        const newOrder = {
          id: 'ORD-' + Math.floor(10000 + Math.random() * 90000),
          pelanggan: `${user.nama || 'Pelanggan'} (${cleanUserPhone || '081234567890'})`,
          phone: cleanUserPhone,
          items: [...cartItems],
          subtotal: cartSubtotal,
          diskon: discountAmount,
          voucher: voucherCode,
          total: cartTotal,
          points_earned: ptsToEarn,
          xp_earned: xpToEarn,
          moda: orderModa,
          metodeBayar: selectedPayment.nama,
          kodeBayar: activeCashCode,
          statusBayar: isCashPay ? 'MENUNGGU VERIFIKASI (Tunai)' : 'LUNAS (Terverifikasi)',
          tujuan: orderModa === 'Delivery'
            ? (deliveryAddress || 'Alamat Antar')
            : (orderModa === 'Dine In' ? tableNo : `${pickupStore} (${pickupTime})`),
          status: 'Sedang Diracik',
          tanggal: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB',
          tglIso: (() => {
            const d = new Date();
            const p = (n) => String(n).padStart(2, '0');
            return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}`;
          })()
        };

        const applyEarnedPointsLocally = (earnedPts, earnedXp, dbPoints = null) => {
          setLastEarnedPoints({ pts: earnedPts, xp: earnedXp });
          setUser(u => {
            const nextPts = typeof dbPoints === 'number' ? dbPoints : ((u.points || 0) + earnedPts);
            const nextXp = Math.min(100, (u.exp || 0) + earnedXp);
            setRegisteredUsers(prevUsers => {
              const upd = prevUsers.map(ru => ru.phone === u.phone ? { ...ru, points: nextPts, exp: nextXp } : ru);
              try { localStorage.setItem('ruang_rasa_users', JSON.stringify(upd)); } catch {}
              return upd;
            });
            return { ...u, points: nextPts, exp: nextXp };
          });
          if (earnedPts > 0) {
            addPointHistoryEntry({
              id: 'PH_' + Date.now(),
              tipe: 'EARN',
              poin: earnedPts,
              keterangan: `Belanja menu (#${newOrder.id})`,
              waktu: newOrder.tanggal
            });
          }
        };

        // Sync ke MySQL Backend via api.php
        fetch('api.php?action=create_order', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(newOrder)
        })
          .then(r => r.json())
          .then(res => {
            setIsVerifyingPayment(false);
            if (res.status === 'success') {
              setOrders(prev => [newOrder, ...prev]);
              if (orderModa === 'Dine In' && tableNo) {
                const chosenNo = tableNo.trim().toLowerCase();
                const chosenDigits = (chosenNo.match(/\d+/) || [''])[0].replace(/^0+/, '');
                setTables(prev => prev.map(t => {
                  const tn = (t.no || '').trim().toLowerCase();
                  const td = (tn.match(/\d+/) || [''])[0].replace(/^0+/, '');
                  return (tn === chosenNo || (chosenDigits && td && chosenDigits === td))
                    ? { ...t, status: 'DIGUNAKAN', active_order: newOrder.id }
                    : t;
                }));
                setTableNo('');
              }
              if (cleanUserPhone) {
                fetch(`api.php?action=get_orders&phone=${encodeURIComponent(cleanUserPhone)}`)
                  .then(r => r.json())
                  .then(d => {
                    if (d.orders && activePhoneRef.current === cleanUserPhone) setOrders(d.orders);
                  });
              }
              fetch('api.php?action=get_tables')
                .then(r => r.json())
                .then(d => { if (d.tables) setTables(d.tables); });

              // Tandai voucher telah digunakan atau kurangi kuota langganan (per akun)
              if (appliedVoucher) {
                if (appliedVoucher.subscriptionId) {
                  setUserSubscriptions(prev => {
                    const updated = prev.map(s => s.id === appliedVoucher.subscriptionId ? { ...s, kuotaSisa: Math.max(0, (s.kuotaSisa || 0) - 1) } : s);
                    if (cleanUserPhone) writeUserStorage('ruang_rasa_subscriptions', cleanUserPhone, updated);
                    return updated;
                  });
                  if (appliedVoucher.dbId) {
                    fetch('api.php?action=use_subscription_quota', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify({ dbId: appliedVoucher.dbId })
                    }).catch(() => {});
                  }
                } else {
                  const codeUsed = (appliedVoucher.code || appliedVoucher.name).toUpperCase();
                  if (codeUsed === 'REF50' && cleanUserPhone) {
                    writeUserStorage('ruang_rasa_ref_voucher', cleanUserPhone, false);
                  }
                  setUsedVouchers(prev => {
                    const updated = [...new Set([...prev, codeUsed])];
                    if (cleanUserPhone) writeUserStorage('ruang_rasa_used_vouchers', cleanUserPhone, updated);
                    return updated;
                  });
                }
              }

              if (isCashPay) {
                setPendingCashOrder({
                  id: newOrder.id,
                  kodeBayar: activeCashCode,
                  total: cartTotal,
                  pts: ptsToEarn,
                  xp: xpToEarn
                });
                showToast(`💵 Tunjukkan kode ${activeCashCode} di Kasir!`);
              } else {
                applyEarnedPointsLocally(ptsToEarn, xpToEarn, typeof res.customer_points === 'number' ? res.customer_points : null);
                setPopupOrderSuccess(true);
                if (window.confetti) {
                  window.confetti({ particleCount: 85, spread: 70, origin: { y: 0.6 } });
                }
              }
              setCartItems([]);
              setAppliedVoucher(null);
            } else {
              // Jika meja sudah terisi atau error validasi lain dari backend
              alert(res.message || 'Gagal memproses pesanan.');
              if (res.message && res.message.includes('Meja')) {
                setAddressModalOpen(true);
              }
            }
          })
          .catch(e => {
            setIsVerifyingPayment(false);
            console.log('API sync offline:', e);
            if (appliedVoucher) {
              if (appliedVoucher.subscriptionId) {
                setUserSubscriptions(prev => {
                  const updated = prev.map(s => s.id === appliedVoucher.subscriptionId ? { ...s, kuotaSisa: Math.max(0, (s.kuotaSisa || 0) - 1) } : s);
                  if (cleanUserPhone) writeUserStorage('ruang_rasa_subscriptions', cleanUserPhone, updated);
                  return updated;
                });
              } else {
                const codeUsed = (appliedVoucher.code || appliedVoucher.name).toUpperCase();
                if (codeUsed === 'REF50' && cleanUserPhone) {
                  writeUserStorage('ruang_rasa_ref_voucher', cleanUserPhone, false);
                }
                setUsedVouchers(prev => {
                  const updated = [...new Set([...prev, codeUsed])];
                  if (cleanUserPhone) writeUserStorage('ruang_rasa_used_vouchers', cleanUserPhone, updated);
                  return updated;
                });
              }
            }
            setOrders(prev => [newOrder, ...prev]);
            if (orderModa === 'Dine In' && tableNo) {
              const chosenNo = tableNo.trim().toLowerCase();
              const chosenDigits = (chosenNo.match(/\d+/) || [''])[0].replace(/^0+/, '');
              setTables(prev => prev.map(t => {
                const tn = (t.no || '').trim().toLowerCase();
                const td = (tn.match(/\d+/) || [''])[0].replace(/^0+/, '');
                return (tn === chosenNo || (chosenDigits && td && chosenDigits === td))
                  ? { ...t, status: 'DIGUNAKAN', active_order: newOrder.id }
                  : t;
              }));
              setTableNo('');
            }
            if (isCashPay) {
              setPendingCashOrder({
                id: newOrder.id,
                kodeBayar: activeCashCode,
                total: cartTotal,
                pts: ptsToEarn,
                xp: xpToEarn
              });
            } else {
              applyEarnedPointsLocally(ptsToEarn, xpToEarn);
              setPopupOrderSuccess(true);
            }
            setCartItems([]);
            setAppliedVoucher(null);
          });
      };

      const handleRedeemPoints = async (reward) => {
        if (!reward || isRedeemingPoint) return;
        if ((user.points || 0) < reward.cost) {
          showToast(`Poin belum cukup! Butuh ${reward.cost} Poin (kamu punya ${user.points || 0}).`);
          return;
        }
        setIsRedeemingPoint(true);
        let apiRes = null;
        try {
          const r = await fetch('api.php?action=redeem_points', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              phone: user.phone || '',
              points_cost: reward.cost,
              reward_name: reward.name,
              jenis_diskon: reward.jenis_diskon,
              nilai_diskon: reward.nilai_diskon,
              min_order: reward.min_order
            })
          });
          apiRes = await r.json();
          if (apiRes && apiRes.status === 'error') {
            alert(apiRes.message || 'Gagal menukar poin!');
            setIsRedeemingPoint(false);
            return;
          }
        } catch (e) {}

        const newVoucher = apiRes?.voucher || {
          id: 'V_PTS_' + Date.now(),
          code: 'PTS' + Math.random().toString(36).substring(2, 7).toUpperCase(),
          name: reward.name,
          tipe: 'voucher',
          hidden: false,
          discPercent: reward.jenis_diskon === 'PERSEN' ? reward.nilai_diskon : null,
          discNominal: reward.jenis_diskon === 'NOMINAL' ? reward.nilai_diskon : null,
          minOrder: reward.min_order,
          sub: reward.min_order > 0 ? `Min. belanja ${formatRp(reward.min_order)}` : 'Tanpa minimum belanja',
          exp: '31 Des 2026',
          aktif: true
        };

        const remainingPts = typeof apiRes?.points === 'number' ? apiRes.points : Math.max(0, (user.points || 0) - reward.cost);

        setUser(u => {
          setRegisteredUsers(prevUsers => {
            const upd = prevUsers.map(ru => ru.phone === u.phone ? { ...ru, points: remainingPts } : ru);
            try { localStorage.setItem('ruang_rasa_users', JSON.stringify(upd)); } catch {}
            return upd;
          });
          return { ...u, points: remainingPts };
        });

        setVoucherList(prev => [newVoucher, ...prev.filter(v => v.code !== newVoucher.code)]);
        const redeemOwnerPhone = normalizePhone(user.phone);
        setRedeemedRewards(prev => {
          const updated = [newVoucher, ...prev];
          if (redeemOwnerPhone) writeUserStorage('ruang_rasa_redeemed_vouchers', redeemOwnerPhone, updated);
          return updated;
        });

        addPointHistoryEntry({
          id: 'PH_RED_' + Date.now(),
          tipe: 'REDEEM',
          poin: -reward.cost,
          keterangan: `Tukar ${reward.name} (${newVoucher.code})`,
          kode_voucher: newVoucher.code,
          waktu: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'
        });

        if (typeof confetti === 'function') {
          confetti({ particleCount: 70, spread: 60, origin: { y: 0.65 } });
        }
        showToast(`🎉 Berhasil tukar ${reward.cost} Poin jadi ${newVoucher.code}!`);
        setIsRedeemingPoint(false);
      };

      const handleApplyVoucher = (vc) => {
        if (!vc) return;
        if (vc.aktif === false) {
          alert(`Maaf, voucher "${vc.code}" sedang dinonaktifkan oleh admin!`);
          return;
        }
        if (isVoucherUsed(vc.code)) {
          alert(`Maaf, voucher "${vc.code}" sudah pernah digunakan dan tidak dapat dipakai lagi!`);
          return;
        }
        if (cartSubtotal > 0 && vc.minOrder && cartSubtotal < vc.minOrder) {
          alert(`Voucher "${vc.name}" memerlukan minimal belanja ${formatRp(vc.minOrder)}. Silakan tambah menu ke keranjang!`);
          return;
        }
        setAppliedVoucher(vc);
        showToast(`🎉 Voucher "${vc.name}" diterapkan!`);
        if (cartItems.length > 0) {
          setCurrentScreen('detail_pesanan');
        } else {
          showToast('Voucher terpasang! Silakan pilih menu.');
          setCurrentScreen('menu');
        }
      };

      const handleClaimOrApplyVoucher = (rawCode) => {
        const code = (rawCode || inputVoucherCode).toUpperCase().trim();
        if (!code) {
          setVoucherMsg({ text: 'Silakan masukkan kode voucher terlebih dahulu!', type: 'error' });
          showToast('Masukkan kode voucher!');
          return;
        }

        if (isVoucherUsed(code)) {
          setVoucherMsg({ text: `Voucher "${code}" sudah pernah digunakan dan tidak dapat dipakai lagi!`, type: 'error' });
          alert(`Maaf, voucher "${code}" sudah pernah Anda gunakan untuk pesanan sebelumnya dan tidak dapat dipakai lagi.`);
          return;
        }

        const found = voucherList.find(v => v.code.toUpperCase() === code);
        if (!found || !found.aktif) {
          setVoucherMsg({ text: `Kode voucher / promo "${code}" tidak ditemukan atau sudah tidak aktif!`, type: 'error' });
          showToast(`Kode "${code}" tidak valid!`);
          return;
        }

        if (cartSubtotal > 0 && found.minOrder && cartSubtotal < found.minOrder) {
          setVoucherMsg({ text: `Minimal belanja ${formatRp(found.minOrder)} untuk voucher ini!`, type: 'warning' });
          alert(`Voucher "${found.name}" memerlukan minimal belanja ${formatRp(found.minOrder)}. Silakan tambah menu ke keranjang!`);
          return;
        }

        setAppliedVoucher(found);
        setInputVoucherCode('');
        setVoucherMsg({ text: `Voucher "${found.name}" berhasil diterapkan!`, type: 'success' });
        showToast(`🎉 Voucher "${found.name}" diterapkan!`);

        if (cartItems.length > 0) {
          setCurrentScreen('detail_pesanan');
        } else {
          showToast('Voucher terpasang! Silakan pilih menu.');
          setCurrentScreen('menu');
        }
      };

      return (
        <div className="w-full flex flex-col items-center justify-center">
          {/* IPHONE 13 MINI FRAME */}
          {appMode === 'customer' ? (
            <main className="desktop-wrapper relative flex items-center justify-center">
            <div className="iphone-frame shadow-phone">
              
              {/* iPhone Notch */}
              <div className="iphone-notch absolute top-0 left-1/2 -translate-x-1/2 w-40 h-6 bg-black rounded-b-2xl z-50 flex items-center justify-center pointer-events-none">
                <div className="w-12 h-1 bg-stone-800 rounded-full mb-1"></div>
                <div className="w-2.5 h-2.5 rounded-full bg-stone-900 border border-stone-800 absolute right-8 top-1.5"></div>
              </div>

              {/* iOS Live Status Bar (9:41) */}
              <div className="iphone-status-bar hidden sm:flex w-full h-11 pt-2.5 px-6 items-center justify-between text-xs font-semibold z-40 select-none text-stone-900">
                <span className="font-bold tracking-tight text-[13px]">9:41</span>
                <div className="flex items-center gap-1.5">
                  <svg className="w-3.5 h-3.5 fill-current opacity-90" viewBox="0 0 24 24"><path d="M12 3c-4.97 0-9 4.03-9 9 0 2.12.74 4.07 1.97 5.61L4.35 19H19.65l-.62-1.39C20.26 16.07 21 14.12 21 12c0-4.97-4.03-9-9-9zm0 2c3.87 0 7 3.13 7 7 0 1.5-.47 2.89-1.28 4.03L12 6.57 6.28 16.03C5.47 14.89 5 13.5 5 12c0-3.87 3.13-7 7-7z"/></svg>
                  <svg className="w-3.5 h-3.5 fill-current opacity-90" viewBox="0 0 24 24"><path d="M12 4C7.31 4 3.07 5.9 0 8.98L12 21 24 8.98C20.93 5.9 16.69 4 12 4zm0 3.32c3.8 0 7.23 1.54 9.72 4.03L12 18.06 2.28 11.35C4.77 8.86 8.2 7.32 12 7.32z"/></svg>
                  <div className="w-5 h-2.5 rounded-sm border border-current p-0.5 flex items-center opacity-90">
                    <div className="w-full h-full bg-current rounded-2xs"></div>
                  </div>
                </div>
              </div>

              {/* SIMULASI NOTIFIKASI SMS KODE VERIFIKASI (PUSH BANNER) */}
              {smsNotif && (
                <div
                  onClick={() => { handleAutoFillOtp(); showToast('Kode verifikasi ditempel otomatis!'); }}
                  className="absolute top-12 inset-x-3 z-50 bg-stone-900/95 backdrop-blur-md text-white p-3 rounded-2xl shadow-2xl border border-brand-gold/60 animate-bounce cursor-pointer font-jakarta"
                >
                  <div className="flex items-center justify-between text-[10px] text-stone-400 mb-1">
                    <div className="flex items-center gap-1.5 font-bold">
                      <span className="text-sm">💬</span>
                      <span className="text-brand-gold uppercase tracking-wider">SMS • Ruang Rasa</span>
                    </div>
                    <span className="text-stone-400 font-mono">{smsNotif.time}</span>
                  </div>
                  <p className="text-[11px] text-stone-200 leading-snug">
                    Kode verifikasi pendaftaran akun Anda adalah <strong className="text-brand-mint text-sm tracking-widest font-mono bg-stone-800 px-1.5 py-0.5 rounded border border-brand-mint/40">{smsNotif.code}</strong>. Jangan berikan kode ini kepada siapapun!
                  </p>
                  <span className="text-[9px] text-brand-goldLight block mt-1 font-bold">👉 Ketuk notifikasi ini untuk tempel kode otomatis</span>
                </div>
              )}

              {/* MINI TOAST */}
              {toastMsg && (
                <div className="absolute top-12 left-1/2 -translate-x-1/2 z-50 bg-stone-900/90 text-white text-[11px] font-bold px-4 py-2 rounded-full shadow-lg border border-brand-mint flex items-center gap-2 backdrop-blur-md animate-bounce">
                  <span>✨</span>
                  <span>{toastMsg}</span>
                </div>
              )}

              {/* ============================================================== */}
              {/* 1. SPLASH SCREEN SEQUENCE                                      */}
              {/* ============================================================== */}
              {currentScreen === 'splash' && (
                <div 
                  onClick={() => {
                    if (splashStep < 4) setSplashStep(s => s + 1);
                    else setCurrentScreen('login1');
                  }}
                  className="w-full h-full relative cursor-pointer overflow-hidden flex flex-col justify-between items-center select-none"
                  style={{ background: 'linear-gradient(180deg, #E1B358 0%, #EBBF65 50%, #F5D68E 100%)' }}
                >
                  <div className="particle-dust absolute inset-x-0 top-0 h-1/2 pointer-events-none opacity-80"></div>

                  {splashStep <= 3 && (
                    <div className="w-full flex-1 flex flex-col items-center justify-center p-6 text-center">
                      {splashStep === 3 && (
                        <div className="mb-6 animate-fadeIn">
                          <h1 className="text-4xl font-extrabold italic font-poppins text-black drop-shadow-sm">Combo<br />Hemat</h1>
                        </div>
                      )}

                      {splashStep >= 2 && (
                        <div className="relative w-full max-w-[280px] h-48 flex items-center justify-center gap-4 my-2 animate-fadeIn">
                          <div className="flex flex-col items-center">
                            <div className="w-24 h-36 rounded-xl overflow-hidden shadow-xl">
                              <img src={IMAGES.vanillaLatte} alt="Vanilla Late" className="w-full h-full object-cover" />
                            </div>
                            <span className="text-white text-xs font-bold drop-shadow-md mt-1.5 font-poppins">Vanilla Late</span>
                          </div>

                          <div className="flex flex-col items-center">
                            <div className="w-32 h-36 rounded-xl overflow-hidden shadow-xl">
                              <img src={IMAGES.chocoCrunchy} alt="Choco Crunchy" className="w-full h-full object-cover" />
                            </div>
                            <span className="text-white text-xs font-bold drop-shadow-md mt-1.5 font-poppins">Choco Crunchy</span>
                          </div>
                        </div>
                      )}
                    </div>
                  )}

                  {splashStep === 4 && (
                    <div className="w-full flex-1 flex flex-col items-center justify-center animate-fadeIn">
                      <div className="w-24 h-24 mb-3 flex items-center justify-center">
                        <svg viewBox="0 0 100 100" fill="none" className="w-20 h-20 drop-shadow-md">
                          <path d="M35 25C48 15 62 24 58 38C54 52 40 58 28 52C16 46 22 35 35 25Z" fill="#A8F0D1" />
                          <path d="M34 27C40 32 38 42 29 49" stroke="#E1B358" strokeWidth="3.5" strokeLinecap="round" />
                          <path d="M65 45C78 35 92 44 88 58C84 72 70 78 58 72C46 66 52 55 65 45Z" fill="#A8F0D1" />
                          <path d="M64 47C70 52 68 62 59 69" stroke="#E1B358" strokeWidth="3.5" strokeLinecap="round" />
                        </svg>
                      </div>
                      <h2 className="text-3xl font-extrabold tracking-tight font-poppins" style={{ color: '#A8F0D1' }}>Ruang Rasa</h2>
                    </div>
                  )}

                  <div className="w-full pb-8 text-center z-20">
                    <button onClick={() => setCurrentScreen('login1')} className="text-xs bg-black/25 text-stone-900 font-bold px-4 py-1.5 rounded-full hover:bg-black/35">
                      Ketuk untuk Lanjut →
                    </button>
                  </div>
                </div>
              )}

              {/* ============================================================== */}
              {/* 2. LANDING SCREEN (`login 1`)                                  */}
              {/* ============================================================== */}
              {currentScreen === 'login1' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none">
                  <div className="relative w-full h-[36%] overflow-hidden">
                    <img src={IMAGES.espressoBanner} alt="Mesin Kopi" className="w-full h-full object-cover" />
                  </div>

                  <div className="px-6 py-2 flex flex-col items-center text-center z-10">
                    <h2 className="text-xl font-bold font-poppins mb-1.5" style={{ color: '#E1B358' }}>
                      Pendalaman Terbaik Menikmati Kopi
                    </h2>

                    <p className="text-xs text-stone-700 leading-snug px-4 font-normal">
                      Nikmati segelas kopi penuh rasa dari <br />
                      <strong className="text-black font-bold">Ruang Rasa</strong> hanya dalam satu aplikasi.
                    </p>

                    <div className="w-full my-4 border-b border-gray-200"></div>

                    <div className="w-full max-w-[290px] rounded-2xl border border-gray-300 p-4 space-y-3 shadow-xs">
                      <button onClick={() => setCurrentScreen('masuk')} className="w-full py-2.5 rounded-full text-white font-bold text-xs shadow-sm hover:brightness-105 active:scale-95 transition" style={{ backgroundColor: '#E1B358' }}>
                        Masuk
                      </button>
                      <button onClick={() => setCurrentScreen('daftar')} className="w-full py-2.5 rounded-full text-white font-bold text-xs shadow-sm hover:brightness-105 active:scale-95 transition" style={{ backgroundColor: '#E1B358' }}>
                        Daftar
                      </button>
                    </div>

                    <button onClick={() => setCurrentScreen('home')} className="mt-3 text-[11px] font-semibold text-stone-500 hover:text-stone-900 underline">
                      Masuk Langsung sebagai Tamu →
                    </button>
                  </div>

                  <div className="w-full h-24 relative overflow-hidden pointer-events-none mt-auto">
                    <img src={IMAGES.coffeeBeansHeap} alt="Biji Kopi Footer" className="w-full h-full object-cover object-top" />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-white"></div>
                  </div>
                </div>
              )}

              {/* ============================================================== */}
              {/* 3. HALAMAN MASUK                                               */}
              {/* ============================================================== */}
              {currentScreen === 'masuk' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none font-jakarta">
                  <header className="px-5 pt-3 pb-2 flex items-center relative border-b border-stone-100">
                    <button onClick={() => { setCurrentScreen('login1'); setLoginError(''); }} className="w-7 h-7 rounded-full bg-stone-100 text-stone-800 hover:bg-stone-200 flex items-center justify-center font-bold text-xs">‹</button>
                    <h3 className="absolute left-1/2 -translate-x-1/2 text-sm font-bold text-brand-gold">Masuk</h3>
                  </header>

                  <div className="px-6 pt-4 flex-1 overflow-y-auto no-scrollbar">
                    {/* Pesan Kesalahan Login */}
                    {loginError && (
                      <div className="mb-4 bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-medium flex items-start gap-2 shadow-2xs">
                        <span className="text-sm mt-0.5">⚠️</span>
                        <div className="flex-1">
                          <p className="leading-snug">{loginError}</p>
                          {loginError.includes('belum terdaftar') && (
                            <button
                              onClick={() => { setCurrentScreen('daftar'); setLoginError(''); }}
                              className="text-emerald-700 font-bold underline mt-1.5 block hover:text-emerald-800"
                            >
                              Daftar Akun Baru Sekarang →
                            </button>
                          )}
                        </div>
                      </div>
                    )}

                    <div className="mb-3.5">
                      <label className="text-xs font-bold text-black block mb-1">Nomor Telepon</label>
                      <input
                        type="tel"
                        value={loginPhone}
                        onChange={(e) => { setLoginPhone(e.target.value); setLoginError(''); }}
                        placeholder="Contoh: 081234567890"
                        className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none"
                      />
                    </div>

                    <div className="mb-3 relative">
                      <label className="text-xs font-bold text-black block mb-1">Password</label>
                      <input
                        type={showLoginPass ? 'text' : 'password'}
                        value={loginPassword}
                        onChange={(e) => { setLoginPassword(e.target.value); setLoginError(''); }}
                        placeholder="Minimal 6 karakter"
                        className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none pr-10"
                      />
                      <button
                        type="button"
                        onClick={() => setShowLoginPass(!showLoginPass)}
                        className="absolute right-3 top-7 text-stone-500 text-xs"
                      >
                        {showLoginPass ? '🙈' : '👁️'}
                      </button>
                    </div>

                    <div className="flex justify-between items-center text-[11px] text-stone-500 mb-4 px-1">
                      <button
                        type="button"
                        onClick={handleLoginViaOtp}
                        className="text-[#16A34A] font-bold hover:underline"
                      >
                        📲 Masuk via Kode OTP (SMS)
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          setForgotPhone(loginPhone || '');
                          setForgotNewPass('');
                          setForgotConfirmPass('');
                          setForgotError('');
                          setForgotStep('phone');
                          setCurrentScreen('lupa_password');
                        }}
                        className="cursor-pointer hover:text-stone-900 font-semibold text-stone-600 hover:underline text-[10px]"
                      >
                        Lupa Password?
                      </button>
                    </div>

                    <button
                      onClick={handleLoginSubmit}
                      disabled={isSubmittingAuth || !loginPhone || !loginPassword}
                      className={`w-full py-3 rounded-xl text-xs font-bold text-white transition shadow-sm ${loginPhone && loginPassword ? 'bg-[#22C55E] hover:bg-emerald-600 active:scale-95 shadow-md' : 'bg-gray-300'}`}
                    >
                      {isSubmittingAuth ? 'Memverifikasi...' : 'Masuk'}
                    </button>

                    <div className="mt-4 text-center">
                      <p className="text-xs text-stone-600">
                        Belum punya akun?{' '}
                        <button
                          onClick={() => { setCurrentScreen('daftar'); setLoginError(''); }}
                          className="font-bold text-brand-goldDark underline"
                        >
                          Daftar Akun Baru
                        </button>
                      </p>
                    </div>
                  </div>

                  <div className="w-full h-16 relative overflow-hidden pointer-events-none mt-auto">
                    <img src={IMAGES.coffeeBeansHeap} alt="Biji Kopi" className="w-full h-full object-cover object-top" />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-white"></div>
                  </div>

                  {popupLoginSuccess && (
                    <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-6 animate-fadeIn font-jakarta">
                      <div className="w-full max-w-[270px] bg-white rounded-3xl p-5 shadow-2xl text-center border border-stone-200">
                        <div className="w-14 h-14 rounded-full bg-emerald-500 text-white flex items-center justify-center mx-auto mb-3 shadow-md text-2xl font-bold animate-bounce">✓</div>
                        <h4 className="text-base font-extrabold text-stone-900 mb-1">Login Berhasil!</h4>
                        <p className="text-xs text-stone-600 mb-4">Selamat datang kembali, <strong>{user.nama}</strong>!</p>
                        <button onClick={() => { setPopupLoginSuccess(false); setCurrentScreen('home'); }} className="w-full py-2.5 rounded-xl bg-[#22C55E] text-white font-bold text-xs hover:bg-emerald-600 transition active:scale-95 shadow-md">Lanjutkan ke Menu ☕</button>
                      </div>
                    </div>
                  )}
                </div>
              )}

              {/* ============================================================== */}
              {/* 4. HALAMAN DAFTAR                                              */}
              {/* ============================================================== */}
              {currentScreen === 'daftar' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none font-jakarta">
                  <header className="px-5 pt-3 pb-2 flex items-center relative border-b border-stone-100">
                    <button onClick={() => { setCurrentScreen('login1'); setRegError(''); }} className="w-7 h-7 rounded-full bg-stone-100 text-stone-800 hover:bg-stone-200 flex items-center justify-center font-bold text-xs">‹</button>
                    <h3 className="absolute left-1/2 -translate-x-1/2 text-sm font-bold text-brand-gold">Daftar Akun Baru</h3>
                  </header>

                  <div className="px-6 pt-3.5 flex-1 overflow-y-auto no-scrollbar">
                    {/* Pesan Kesalahan Registrasi */}
                    {regError && (
                      <div className="mb-3.5 bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-medium flex items-start gap-2 shadow-2xs">
                        <span className="text-sm mt-0.5">⚠️</span>
                        <div className="flex-1">
                          <p className="leading-snug">{regError}</p>
                          {regError.includes('sudah terdaftar') && (
                            <button
                              onClick={() => { setCurrentScreen('masuk'); setRegError(''); }}
                              className="text-brand-goldDark font-bold underline mt-1.5 block hover:text-amber-800"
                            >
                              Masuk ke Akun Anda →
                            </button>
                          )}
                        </div>
                      </div>
                    )}

                    <div className="mb-3">
                      <label className="text-xs font-bold text-black block mb-1">Nomor Telepon</label>
                      <input
                        type="tel"
                        value={regPhone}
                        onChange={(e) => { setRegPhone(e.target.value); setRegError(''); }}
                        placeholder="Contoh: 081234567890 (min. 10 digit)"
                        className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none"
                      />
                    </div>

                    <div className="mb-3">
                      <label className="text-xs font-bold text-black block mb-1">Nama Lengkap</label>
                      <input
                        type="text"
                        value={regName}
                        onChange={(e) => { setRegName(e.target.value); setRegError(''); }}
                        placeholder="Contoh: Prabowo Subianto"
                        className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none"
                      />
                    </div>

                    <div className="mb-3">
                      <label className="text-xs font-bold text-black block mb-1">Password</label>
                      <input
                        type="password"
                        value={regPass}
                        onChange={(e) => { setRegPass(e.target.value); setRegError(''); }}
                        placeholder="Minimal 6 karakter"
                        className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none"
                      />
                    </div>

                    {/* MENU KODE REFERRAL SAAT PENDAFTARAN */}
                    <div className="mb-4 bg-amber-50/90 border border-brand-gold/40 rounded-2xl p-3">
                      <div className="flex items-center justify-between mb-1">
                        <label className="text-xs font-bold text-stone-900 flex items-center gap-1">
                          <span>🎁</span>
                          <span>Kode Referral Teman</span>
                          <span className="text-[9px] font-semibold text-stone-500">(Opsional)</span>
                        </label>
                        <span className="text-[9px] font-extrabold bg-brand-gold/25 text-brand-goldDark px-2 py-0.5 rounded-full">
                          Diskon 50%
                        </span>
                      </div>
                      <div className="flex gap-1.5">
                        <input
                          type="text"
                          value={regReferral}
                          onChange={(e) => {
                            setRegReferral(e.target.value.toUpperCase());
                            setRegReferralStatus(null);
                            setRegError('');
                          }}
                          placeholder="Masukkan kode referral (cth: HAI6J5)"
                          className="flex-1 min-w-0 bg-white text-stone-900 font-mono font-bold uppercase text-xs px-3 py-2 rounded-xl border border-stone-300 focus:border-brand-gold outline-none placeholder:normal-case placeholder:font-sans placeholder:font-normal"
                        />
                        <button
                          type="button"
                          onClick={() => validateReferralInput()}
                          className="bg-[#E1B358] hover:bg-amber-500 text-stone-950 font-black text-[10px] px-3 py-2 rounded-xl shadow-xs flex-shrink-0"
                        >
                          Cek
                        </button>
                      </div>
                      {regReferralStatus ? (
                        <p className={`text-[10px] font-bold mt-1.5 ${regReferralStatus.valid ? 'text-emerald-700' : 'text-rose-600'}`}>
                          {regReferralStatus.valid ? '✓ ' : '⚠️ '}{regReferralStatus.msg}
                        </p>
                      ) : (
                        <p className="text-[9px] text-stone-500 mt-1">
                          Punya kode ajakan dari teman? Masukkan untuk dapat voucher Diskon 50% otomatis!
                        </p>
                      )}
                    </div>

                    <button
                      onClick={handleStartRegister}
                      disabled={isSubmittingAuth || !regPhone || !regName || !regPass}
                      className={`w-full py-3 rounded-xl text-xs font-bold text-white transition shadow-sm flex items-center justify-center gap-1.5 ${regPhone && regName && regPass ? 'bg-[#22C55E] hover:bg-emerald-600 active:scale-95 shadow-md' : 'bg-gray-300'}`}
                    >
                      <span>{isSubmittingAuth ? 'Memeriksa...' : 'Kirim Kode Verifikasi SMS'}</span>
                      <span>→</span>
                    </button>

                    <p className="text-[10px] text-stone-500 text-center mt-2.5 leading-relaxed">
                      Kode konfirmasi 4-digit akan dikirim melalui SMS ke nomor Anda untuk memastikan nomor HP aktif.
                    </p>

                    <div className="mt-4 text-center">
                      <p className="text-xs text-stone-600">
                        Sudah punya akun?{' '}
                        <button
                          onClick={() => { setCurrentScreen('masuk'); setRegError(''); }}
                          className="font-bold text-brand-goldDark underline"
                        >
                          Masuk di sini
                        </button>
                      </p>
                    </div>
                  </div>

                  <div className="w-full h-16 relative overflow-hidden pointer-events-none mt-auto">
                    <img src={IMAGES.coffeeBeansHeap} alt="Biji Kopi" className="w-full h-full object-cover object-top" />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-white"></div>
                  </div>
                </div>
              )}

              {/* ============================================================== */}
              {/* 4b. HALAMAN KONFIRMASI KODE PENDAFTARAN (OTP)                    */}
              {/* ============================================================== */}
              {currentScreen === 'verifikasi_otp' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none font-jakarta">
                  <header className="px-5 pt-3 pb-2 flex items-center relative border-b border-stone-100">
                    <button
                      onClick={() => setCurrentScreen(authMode === 'daftar' ? 'daftar' : (authMode === 'lupa_password' ? 'lupa_password' : 'masuk'))}
                      className="w-7 h-7 rounded-full bg-stone-100 text-stone-800 hover:bg-stone-200 flex items-center justify-center font-bold text-xs"
                    >
                      ‹
                    </button>
                    <h3 className="absolute left-1/2 -translate-x-1/2 text-sm font-bold text-stone-900">
                      {authMode === 'lupa_password' ? 'Verifikasi Reset Password' : (authMode === 'masuk_otp' ? 'Konfirmasi Login OTP' : 'Konfirmasi Kode')}
                    </h3>
                  </header>

                  <div className="px-6 pt-5 flex-1 flex flex-col items-center text-center">
                    <div className="w-14 h-14 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-brand-goldDark flex items-center justify-center text-2xl mb-3 shadow-xs">
                      📲
                    </div>

                    <h4 className="text-base font-extrabold text-stone-900 mb-1">
                      Verifikasi Nomor HP
                    </h4>
                    <p className="text-xs text-stone-600 leading-relaxed max-w-[270px]">
                      {authMode === 'lupa_password'
                        ? 'Masukkan 4-digit kode OTP reset password yang telah kami kirim via SMS ke nomor:'
                        : (authMode === 'masuk_otp'
                            ? 'Masukkan 4-digit kode OTP login yang telah kami kirim via SMS ke nomor:'
                            : 'Masukkan 4-digit kode pendaftaran yang telah kami kirim via SMS ke nomor:')}
                    </p>
                    <p className="text-xs font-bold text-stone-900 font-mono mt-0.5">
                      {authMode === 'daftar' ? regPhone : (authMode === 'lupa_password' ? forgotPhone : loginPhone)}
                    </p>

                    <button
                      onClick={() => setCurrentScreen(authMode === 'daftar' ? 'daftar' : (authMode === 'lupa_password' ? 'lupa_password' : 'masuk'))}
                      className="text-[11px] text-brand-goldDark font-bold underline mt-1 mb-3"
                    >
                      Ubah Nomor HP
                    </button>

                    {/* 4 Pin Input Boxes */}
                    <div className="flex justify-center items-center gap-2.5 my-3">
                      {[0, 1, 2, 3].map((idx) => (
                        <input
                          key={idx}
                          id={`otp-box-${idx}`}
                          type="text"
                          inputMode="numeric"
                          maxLength="1"
                          value={otpInputs[idx] || ''}
                          onChange={(e) => {
                            const val = e.target.value.replace(/\D/g, '');
                            const copy = [...otpInputs];
                            copy[idx] = val;
                            setOtpInputs(copy);
                            setOtpError('');
                            if (val && idx < 3) {
                              const next = document.getElementById(`otp-box-${idx + 1}`);
                              if (next) next.focus();
                            }
                          }}
                          onKeyDown={(e) => {
                            if (e.key === 'Backspace' && !otpInputs[idx] && idx > 0) {
                              const prev = document.getElementById(`otp-box-${idx - 1}`);
                              if (prev) {
                                prev.focus();
                                const copy = [...otpInputs];
                                copy[idx - 1] = '';
                                setOtpInputs(copy);
                              }
                            }
                          }}
                          className="w-12 h-14 rounded-2xl border-2 border-stone-200 focus:border-brand-gold bg-stone-50 text-2xl font-black text-center text-stone-900 outline-none transition shadow-xs focus:bg-white font-mono"
                        />
                      ))}
                    </div>

                    {/* Pesan Kesalahan */}
                    {otpError && (
                      <p className="text-[11px] text-rose-600 font-bold mb-2">
                        ⚠️ {otpError}
                      </p>
                    )}

                    {/* Chip Tempel Cepat Otomatis */}
                    <div className="mb-4">
                      <button
                        onClick={() => { handleAutoFillOtp(); showToast('Kode OTP berhasil ditempel!'); }}
                        className="bg-brand-mint/20 hover:bg-brand-mint/30 border border-brand-mint/50 text-stone-900 px-3 py-1 rounded-full text-[10px] font-bold flex items-center gap-1.5 transition active:scale-95 shadow-2xs"
                      >
                        <span>⚡ Tempel Cepat:</span>
                        <span className="font-mono tracking-widest text-brand-mintDark font-black">{otpCode}</span>
                      </button>
                    </div>

                    {/* Hitung Mundur & Kirim Ulang */}
                    <div className="text-xs text-stone-500 mb-5">
                      <span>Belum menerima kode? </span>
                      {otpTimer > 0 ? (
                        <span className="font-bold text-stone-800">Kirim Ulang ({otpTimer}s)</span>
                      ) : (
                        <button onClick={handleResendOtp} className="font-bold text-[#16A34A] hover:underline">
                          Kirim Ulang Sekarang
                        </button>
                      )}
                    </div>

                    <button
                      onClick={handleVerifyOtp}
                      disabled={otpInputs.filter(Boolean).length < 4}
                      className={`w-full py-3 rounded-xl text-xs font-bold text-white transition shadow-sm ${otpInputs.filter(Boolean).length === 4 ? 'bg-[#22C55E] hover:bg-emerald-600 active:scale-95 shadow-md' : 'bg-gray-300'}`}
                    >
                      {authMode === 'lupa_password'
                        ? 'Verifikasi & Buat Password Baru'
                        : (authMode === 'masuk_otp' ? 'Verifikasi & Masuk Sekarang' : 'Verifikasi & Selesaikan Pendaftaran')}
                    </button>
                  </div>

                  <div className="w-full h-16 relative overflow-hidden pointer-events-none mt-auto">
                    <img src={IMAGES.coffeeBeansHeap} alt="Biji Kopi" className="w-full h-full object-cover object-top" />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-white"></div>
                  </div>

                  {/* Pop-up Berhasil Daftar & Reward Referral */}
                  {popupRegSuccess && (
                    <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-6 animate-fadeIn font-jakarta">
                      <div className="w-full max-w-[275px] bg-white rounded-3xl p-5 shadow-2xl text-center border border-stone-200">
                        <div className="w-14 h-14 rounded-full bg-emerald-500 text-white flex items-center justify-center mx-auto mb-3 shadow-md text-2xl font-bold animate-bounce">✓</div>
                        <h4 className="text-base font-extrabold text-stone-900 mb-1">Pendaftaran Berhasil!</h4>
                        <p className="text-xs text-stone-600 mb-3">
                          Selamat bergabung, <strong>{user.nama}</strong>!
                        </p>
                        {regReferralApplied ? (
                          <div className="bg-amber-50 border border-brand-gold/50 rounded-2xl p-2.5 mb-3 text-left">
                            <p className="text-[10px] font-extrabold text-amber-900 flex items-center gap-1">
                              <span>🎁</span> Reward Referral Aktif!
                            </p>
                            <p className="text-[10px] text-stone-700 mt-0.5 leading-snug">
                              Voucher <strong>Diskon 50% (REF50)</strong> &amp; <strong>+50 Bonus Poin</strong> sudah otomatis masuk ke akunmu!
                            </p>
                          </div>
                        ) : (
                          <p className="text-[11px] text-emerald-700 font-bold mb-3">
                            ✨ +50 Taste Points siap dipakai!
                          </p>
                        )}
                        <div className="bg-stone-100 rounded-xl px-3 py-1.5 mb-3 text-[10px] text-stone-600">
                          Kode Referral Kamu: <strong className="font-mono text-black tracking-wider">{user.referralCode || 'HAI6J5'}</strong>
                        </div>
                        <button
                          onClick={() => {
                            setPopupRegSuccess(false);
                            setRegPhone('');
                            setRegName('');
                            setRegPass('');
                            setRegReferral('');
                            setRegReferralStatus(null);
                            setCurrentScreen('home');
                          }}
                          className="w-full py-2.5 rounded-xl bg-[#22C55E] text-white font-bold text-xs hover:bg-emerald-600 transition active:scale-95 shadow-md"
                        >
                          Mulai Pesan Sekarang ☕
                        </button>
                      </div>
                    </div>
                  )}

                  {/* Pop-up Login Berhasil (Untuk Masuk via OTP SMS) */}
                  {popupLoginSuccess && (
                    <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-6 animate-fadeIn font-jakarta">
                      <div className="w-full max-w-[270px] bg-white rounded-3xl p-5 shadow-2xl text-center border border-stone-200">
                        <div className="w-14 h-14 rounded-full bg-emerald-500 text-white flex items-center justify-center mx-auto mb-3 shadow-md text-2xl font-bold animate-bounce">✓</div>
                        <h4 className="text-base font-extrabold text-stone-900 mb-1">Login Berhasil!</h4>
                        <p className="text-xs text-stone-600 mb-4">Selamat datang kembali, <strong>{user.nama}</strong>!</p>
                        <button onClick={() => { setPopupLoginSuccess(false); setCurrentScreen('home'); }} className="w-full py-2.5 rounded-xl bg-[#22C55E] text-white font-bold text-xs hover:bg-emerald-600 transition active:scale-95 shadow-md">Lanjutkan ke Menu ☕</button>
                      </div>
                    </div>
                  )}
                </div>
              )}

              {/* ============================================================== */}
              {/* 4c. HALAMAN LUPA PASSWORD (RESET VIA OTP SMS)                  */}
              {/* ============================================================== */}
              {currentScreen === 'lupa_password' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none font-jakarta">
                  <header className="px-5 pt-3 pb-2 flex items-center relative border-b border-stone-100">
                    <button
                      onClick={() => {
                        setForgotError('');
                        setForgotStep('phone');
                        setCurrentScreen('masuk');
                      }}
                      className="w-7 h-7 rounded-full bg-stone-100 text-stone-800 hover:bg-stone-200 flex items-center justify-center font-bold text-xs"
                    >
                      ‹
                    </button>
                    <h3 className="absolute left-1/2 -translate-x-1/2 text-sm font-bold text-brand-goldDark">
                      Lupa Password
                    </h3>
                  </header>

                  <div className="px-6 pt-5 flex-1 overflow-y-auto no-scrollbar">
                    {forgotError && (
                      <div className="mb-3 bg-rose-50 border border-rose-200 rounded-xl p-2.5 flex items-start gap-2 animate-fadeIn">
                        <span className="text-sm">⚠️</span>
                        <div className="text-[11px] text-rose-700 font-semibold leading-snug">
                          <p>{forgotError}</p>
                          {forgotError.includes('belum terdaftar') && (
                            <button
                              type="button"
                              onClick={() => { setRegPhone(forgotPhone); setForgotError(''); setCurrentScreen('daftar'); }}
                              className="mt-1 text-emerald-700 font-bold underline block"
                            >
                              Daftar Akun Baru Sekarang →
                            </button>
                          )}
                        </div>
                      </div>
                    )}

                    {forgotStep === 'phone' ? (
                      <form onSubmit={handleStartForgotPassword} className="space-y-4">
                        <div className="bg-amber-50/90 border border-amber-200 rounded-2xl p-3 flex items-start gap-2.5">
                          <span className="text-xl">🔑</span>
                          <div>
                            <p className="text-xs font-extrabold text-stone-900">Reset Password Akun</p>
                            <p className="text-[10px] text-stone-600 leading-snug mt-0.5">
                              Masukkan nomor HP yang terdaftar. Kami akan mengirim kode OTP SMS untuk membuat password baru.
                            </p>
                          </div>
                        </div>

                        <div>
                          <label className="text-xs font-bold text-black block mb-1.5">Nomor Telepon Terdaftar</label>
                          <input
                            type="tel"
                            placeholder="0812xxxxxxxx"
                            value={forgotPhone}
                            onChange={(e) => { setForgotPhone(e.target.value); setForgotError(''); }}
                            className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none"
                          />
                        </div>

                        <button
                          type="submit"
                          disabled={isSubmittingAuth || !forgotPhone}
                          className={`w-full py-3 rounded-xl text-xs font-bold text-white transition shadow-sm ${forgotPhone ? 'bg-[#22C55E] hover:bg-emerald-600 active:scale-95 shadow-md' : 'bg-gray-300'}`}
                        >
                          {isSubmittingAuth ? 'Memeriksa Nomor...' : 'Kirim Kode OTP Reset →'}
                        </button>
                      </form>
                    ) : (
                      <form onSubmit={handleResetPasswordSubmit} className="space-y-3.5">
                        <div className="bg-emerald-50 border border-emerald-200 rounded-2xl p-3 flex items-center gap-2.5">
                          <span className="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-black flex-shrink-0">✓</span>
                          <div>
                            <p className="text-[11px] font-extrabold text-emerald-900">Nomor HP Terverifikasi</p>
                            <p className="text-[10px] font-mono text-emerald-700 font-bold">{forgotPhone}</p>
                          </div>
                        </div>

                        <div className="relative">
                          <label className="text-xs font-bold text-black block mb-1.5">Password Baru (min. 6 karakter)</label>
                          <input
                            type={showForgotPass ? 'text' : 'password'}
                            placeholder="Masukkan password baru"
                            value={forgotNewPass}
                            onChange={(e) => { setForgotNewPass(e.target.value); setForgotError(''); }}
                            className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none pr-10"
                          />
                          <button
                            type="button"
                            onClick={() => setShowForgotPass(!showForgotPass)}
                            className="absolute right-3 top-7 text-stone-500 text-xs"
                          >
                            {showForgotPass ? '🙈' : '👁️'}
                          </button>
                        </div>

                        <div>
                          <label className="text-xs font-bold text-black block mb-1.5">Konfirmasi Password Baru</label>
                          <input
                            type={showForgotPass ? 'text' : 'password'}
                            placeholder="Ketik ulang password baru"
                            value={forgotConfirmPass}
                            onChange={(e) => { setForgotConfirmPass(e.target.value); setForgotError(''); }}
                            className="w-full bg-[#E5E7EB] text-stone-900 font-medium text-xs px-4 py-2.5 rounded-xl border border-transparent focus:border-brand-gold outline-none"
                          />
                        </div>

                        <button
                          type="submit"
                          disabled={isSubmittingAuth || !forgotNewPass || !forgotConfirmPass}
                          className={`w-full py-3 rounded-xl text-xs font-bold text-white transition shadow-sm ${forgotNewPass && forgotConfirmPass ? 'bg-[#22C55E] hover:bg-emerald-600 active:scale-95 shadow-md' : 'bg-gray-300'}`}
                        >
                          {isSubmittingAuth ? 'Menyimpan...' : 'Simpan Password Baru'}
                        </button>
                      </form>
                    )}

                    <div className="mt-4 text-center">
                      <button
                        type="button"
                        onClick={() => { setForgotStep('phone'); setForgotError(''); setCurrentScreen('masuk'); }}
                        className="text-xs font-bold text-stone-500 hover:text-stone-800 underline"
                      >
                        ‹ Kembali ke Halaman Masuk
                      </button>
                    </div>
                  </div>

                  <div className="w-full h-16 relative overflow-hidden pointer-events-none mt-auto">
                    <img src={IMAGES.coffeeBeansHeap} alt="Biji Kopi" className="w-full h-full object-cover object-top" />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-white"></div>
                  </div>
                </div>
              )}

              {/* ============================================================== */}
              {/* 5. HALAMAN UTAMA (HOME)                                         */}
              {/* ============================================================== */}
              {currentScreen === 'home' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <div className="flex-1 overflow-y-auto no-scrollbar pb-20">
                    
                    {/* AUTO-SLIDING PROMO HERO CAROUSEL */}
                    <div className="relative w-full h-44 bg-[#B89772] overflow-hidden group">
                      <div
                        className="flex w-full h-full transition-transform duration-700 ease-out"
                        style={{ transform: `translateX(-${heroSlideIdx * 100}%)` }}
                      >
                        {/* Slide 1: Promo Kopi Susu Diskon 20% */}
                        <div
                          onClick={() => openProductDetail(menuData['Teman Rasa']?.[0])}
                          className="w-full h-full flex-shrink-0 relative cursor-pointer"
                        >
                          <img src={IMAGES.promoKopiSusu} alt="Promo Kopi Susu" className="w-full h-full object-cover opacity-90" />
                          <div className="absolute inset-0 bg-gradient-to-r from-stone-900/65 via-stone-900/30 to-transparent"></div>
                          <div className="absolute top-3 left-4 text-white z-10">
                            <p className="text-[11px] font-bold tracking-wider text-amber-200">{t('promo_badge')}</p>
                            <h3 className="text-2xl font-black italic font-poppins text-white leading-tight">{t('promo_title')}</h3>
                            <span className="text-[10px] bg-black/60 px-2 py-0.5 rounded text-white font-semibold">{t('promo_sub')}</span>
                          </div>
                        </div>

                        {/* Slide 2: Banner Special Offer 30% OFF All Menu */}
                        <div
                          onClick={() => {
                            setSelectedCategory('Combo Hemat');
                            setCurrentScreen('menu');
                          }}
                          className="w-full h-full flex-shrink-0 relative cursor-pointer bg-[#FAF7F2]"
                        >
                          <img src={IMAGES.promoOffer30} alt="Special Offer 30% Off All Menu" className="w-full h-full object-cover" />
                        </div>

                        {/* Slide 3: Ruang Rasa Pass Member Diskon + Gratis Ongkir */}
                        <div
                          onClick={() => setCurrentScreen('langganan')}
                          className="w-full h-full flex-shrink-0 relative cursor-pointer"
                        >
                          <img src={IMAGES.espressoBanner} alt="Ruang Rasa Pass Membership" className="w-full h-full object-cover" />
                          <div className="absolute inset-0 bg-gradient-to-r from-[#0F2F24]/90 via-[#0F2F24]/55 to-transparent"></div>
                          <div className="absolute top-3.5 left-4 text-white z-10 max-w-[230px]">
                            <span className="text-[9px] font-extrabold bg-brand-mint text-stone-900 px-2 py-0.5 rounded-full">
                              ⭐ RUANG RASA PASS
                            </span>
                            <h3 className="text-lg font-black text-white leading-tight mt-1.5">
                              {lang === 'EN' ? 'Save 30% + Free Delivery' : 'Hemat 30% + Gratis Ongkir'}
                            </h3>
                            <p className="text-[10px] text-emerald-100 mt-0.5">
                              {lang === 'EN' ? 'Subscribe from Rp29.000/month →' : 'Mulai Rp29.000/bulan • Klik Langganan →'}
                            </p>
                          </div>
                        </div>
                      </div>

                      {/* Tombol Panah Geser Manual Kiri / Kanan */}
                      <button
                        type="button"
                        aria-label="Sebelumnya"
                        onClick={(e) => {
                          e.stopPropagation();
                          setHeroSlideIdx(prev => (prev - 1 + HERO_SLIDES_COUNT) % HERO_SLIDES_COUNT);
                        }}
                        className="absolute left-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-black/35 hover:bg-black/60 text-white text-xs font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition z-20"
                      >
                        ‹
                      </button>
                      <button
                        type="button"
                        aria-label="Berikutnya"
                        onClick={(e) => {
                          e.stopPropagation();
                          setHeroSlideIdx(prev => (prev + 1) % HERO_SLIDES_COUNT);
                        }}
                        className="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-black/35 hover:bg-black/60 text-white text-xs font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition z-20"
                      >
                        ›
                      </button>

                      {/* Indikator Titik Carousel */}
                      <div className="absolute bottom-2 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-20 bg-black/25 backdrop-blur-[2px] px-2 py-1 rounded-full">
                        {[0, 1, 2].map(idx => (
                          <button
                            key={idx}
                            type="button"
                            aria-label={`Slide ${idx + 1}`}
                            onClick={(e) => {
                              e.stopPropagation();
                              setHeroSlideIdx(idx);
                            }}
                            className={`h-1.5 rounded-full transition-all duration-300 ${
                              heroSlideIdx === idx ? 'w-4 bg-brand-mint' : 'w-1.5 bg-white/60 hover:bg-white'
                            }`}
                          />
                        ))}
                      </div>
                    </div>

                    <div className="px-5 pt-3 pb-2 flex items-center justify-between">
                      <div onClick={() => setEditProfileOpen(true)} className="flex-1 bg-white border border-stone-200 rounded-full py-1.5 px-4 shadow-xs mr-2 flex items-center justify-between cursor-pointer hover:border-brand-mint">
                        <span className="text-xs font-bold text-stone-900">{user.nama ? `Hi, ${user.nama}` : t('hi_guest')}</span>
                        <div onClick={(e) => { e.stopPropagation(); setNotifModalOpen(true); }} className="w-6 h-6 rounded-full bg-brand-mint flex items-center justify-center text-xs text-stone-900">🔔</div>
                      </div>

                      <button onClick={toggleLang} className="text-[11px] font-bold text-stone-500 border border-stone-200 rounded-full px-2.5 py-1 bg-white hover:bg-stone-50 transition cursor-pointer shadow-2xs select-none">
                        <span className={lang === 'ID' ? 'text-stone-900 font-black' : 'text-stone-400 font-medium'}>ID</span>
                        <span className="text-stone-300 mx-1">|</span>
                        <span className={lang === 'EN' ? 'text-stone-900 font-black' : 'text-stone-400 font-medium'}>EN</span>
                      </button>
                    </div>

                    <div className="px-5 py-2 grid grid-cols-3 gap-2 text-center">
                      <div onClick={() => setCurrentScreen('loyalty')} className="flex flex-col items-center cursor-pointer group">
                        <div className="w-12 h-12 rounded-full bg-brand-mintSoft flex items-center justify-center shadow-xs mb-1 group-hover:scale-105 transition"><span className="text-lg">☕</span></div>
                        <p className="text-[10px] font-bold text-stone-900">Taste</p>
                        <p className="text-[8px] text-stone-500">{user.exp}/100 {t('taste_exp')}</p>
                      </div>

                      <div onClick={() => setCurrentScreen('rasa_point')} className="flex flex-col items-center cursor-pointer group">
                        <div className="w-12 h-12 rounded-full bg-brand-mintSoft flex items-center justify-center shadow-xs mb-1 group-hover:scale-105 transition"><span className="text-lg">🪙</span></div>
                        <p className="text-[10px] font-bold text-stone-900">{t('taste_point')}</p>
                        <p className="text-[8px] text-stone-500">{user.points} {t('points')}</p>
                      </div>

                      <div onClick={() => setCurrentScreen('langganan')} className="flex flex-col items-center cursor-pointer group">
                        <div className="w-12 h-12 rounded-full bg-brand-mintSoft flex items-center justify-center shadow-xs mb-1 group-hover:scale-105 transition"><span className="text-lg">⭐</span></div>
                        <p className="text-[10px] font-bold text-stone-900">{t('subscriber')}</p>
                        <p className="text-[8px] text-stone-500">{activeSubscriptions.length} {t('subscriptions')}</p>
                      </div>
                    </div>

                    <div className="px-5 py-2 grid grid-cols-2 gap-2">
                      <button onClick={() => setCurrentScreen('voucher')} className="bg-white border border-stone-200 rounded-xl p-2 flex items-center justify-between shadow-xs text-left hover:border-brand-mint">
                        <div>
                          <p className="text-[10px] font-bold text-stone-900">{t('your_voucher')}</p>
                          <p className="text-[8px] text-stone-500">
                            {appliedVoucher
                              ? <span className="text-emerald-600 font-bold">✓ {appliedVoucher.code}</span>
                              : `${voucherList.filter(v => v.aktif && !v.hidden && v.tipe !== 'promo' && !isVoucherUsed(v.code)).length} ${t('voucher_count')}`}
                          </p>
                        </div>
                        <div className="w-7 h-7 rounded-full bg-brand-mintSoft flex items-center justify-center text-xs">🎟️</div>
                      </button>

                      <button onClick={() => setCurrentScreen('referral')} className="bg-white border border-stone-200 rounded-xl p-2 flex items-center justify-between shadow-xs text-left hover:border-brand-mint">
                        <div><p className="text-[10px] font-bold text-stone-900">{t('referral')}</p><p className="text-[8px] text-stone-500">{t('invite_friends')}</p></div>
                        <div className="w-7 h-7 rounded-full bg-brand-mintSoft flex items-center justify-center text-xs">👥</div>
                      </button>
                    </div>

                    <div className="px-5 pt-3 pb-1">
                      <h4 className="text-xs font-bold text-stone-900 mb-2">{t('for_you_today')}</h4>
                      <div className="grid grid-cols-3 gap-2">
                        <div onClick={() => { setOrderModa('Take Away'); setCurrentScreen('menu'); }} className="bg-[#F8DE9A] rounded-xl p-2.5 flex flex-col items-center justify-center cursor-pointer shadow-xs hover:brightness-105 transition">
                          <span className="text-xl mb-1">🚶</span><span className="text-[10px] font-bold text-stone-900">{t('take_away')}</span>
                        </div>
                        <div onClick={() => { setOrderModa('Dine In'); setCurrentScreen('menu'); }} className="bg-[#F8DE9A] rounded-xl p-2.5 flex flex-col items-center justify-center cursor-pointer shadow-xs hover:brightness-105 transition">
                          <span className="text-xl mb-1">🍽️</span><span className="text-[10px] font-bold text-stone-900">{t('dine_in')}</span>
                        </div>
                        <div onClick={() => { setOrderModa('Delivery'); setCurrentScreen('menu'); }} className="bg-[#D1D5DB] rounded-xl p-2.5 flex flex-col items-center justify-center cursor-pointer shadow-xs hover:brightness-105 transition">
                          <span className="text-xl mb-1">🛵</span><span className="text-[10px] font-bold text-stone-900">{t('delivery')}</span>
                        </div>
                      </div>
                    </div>

                    <div className="px-5 pt-4 pb-2">
                      <div className="flex items-center justify-between mb-2">
                        <h4 className="text-xs font-bold text-stone-900">{t('specials_today')}</h4>
                        <button onClick={() => setCurrentScreen('menu')} className="text-[10px] font-semibold text-brand-mintDark hover:underline">{t('view_all')}</button>
                      </div>
                      <div className="flex gap-2.5 overflow-x-auto no-scrollbar pb-1">
                        {menuData['Teman Rasa']?.map(item => {
                          const isOut = item.status === 'HABIS';
                          return (
                            <div key={item.id} onClick={() => openProductDetail(item)} className={`w-28 flex-shrink-0 rounded-xl overflow-hidden border transition relative ${isOut ? 'bg-stone-200 border-stone-300 opacity-75 cursor-not-allowed grayscale-[35%]' : 'bg-stone-50 border-stone-200 cursor-pointer shadow-xs hover:shadow-md'}`}>
                              <div className="relative w-full h-20">
                                <img src={item.gambar || IMAGES.vanillaLatte} alt={item.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className="w-full h-full object-cover" />
                                {isOut && (
                                  <div className="absolute inset-0 bg-black/55 flex items-center justify-center">
                                    <span className="bg-rose-600 text-white text-[8px] font-black px-2 py-0.5 rounded-full shadow">STOK HABIS</span>
                                  </div>
                                )}
                              </div>
                              <div className="p-1.5">
                                <p className="text-[10px] font-bold text-stone-900 truncate">{item.nama}</p>
                                <div className="flex items-center justify-between mt-0.5">
                                  <p className="text-[9px] font-bold text-brand-goldDark">{formatRp(item.harga)}</p>
                                  {isOut ? (
                                    <span className="text-[8px] font-black text-rose-600">Habis</span>
                                  ) : (
                                    <span className="text-[8px] font-black text-stone-700 flex items-center gap-0.5">
                                      <span className={item.rating ? "text-amber-500 font-bold" : "text-stone-400"}>{item.rating ? "★" : "☆"}</span>
                                      <span>{item.rating ? item.rating : "-"}</span>
                                    </span>
                                  )}
                                </div>
                              </div>
                            </div>
                          );
                        })}
                      </div>
                    </div>

                  </div>
                  <BottomNavbar active="home" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {/* ============================================================== */}
              {/* 6. HALAMAN MENU DENGAN 8 KATEGORI                              */}
              {/* ============================================================== */}
              {currentScreen === 'menu' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <header className="px-4 pt-3 pb-2 bg-white flex-shrink-0 border-b border-stone-100">
                    <div className="flex items-center justify-between bg-stone-100 rounded-full p-1 mb-2">
                      {[
                        { label: 'Take Away', icon: '🚶' },
                        { label: 'Dine In', icon: '🍽️' },
                        { label: 'Delivery', icon: '🛵' }
                      ].map(m => (
                        <button
                          key={m.label}
                          onClick={() => { setOrderModa(m.label); showToast(`Moda: ${m.label}`); }}
                          className={`flex-1 py-1 px-2 rounded-full text-[10px] font-bold flex items-center justify-center gap-1 transition ${orderModa === m.label ? 'bg-white text-stone-900 shadow-xs border border-brand-mint' : 'text-stone-500'}`}
                        >
                          <span>{m.icon}</span><span>{m.label}</span>
                        </button>
                      ))}
                    </div>

                    <div className="relative">
                      <span className="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-xs">🔍</span>
                      <input 
                        type="text" 
                        value={searchQuery} 
                        onChange={(e) => setSearchQuery(e.target.value)} 
                        onFocus={() => setSearchFocused(true)} 
                        placeholder={t('search_placeholder')} 
                        className="w-full bg-stone-100 text-xs text-stone-900 pl-8 pr-7 py-2 rounded-full border border-stone-200 outline-none focus:border-brand-mint" 
                      />
                      {searchQuery && <button onClick={() => { setSearchQuery(''); setSearchFocused(false); }} className="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-stone-400">✕</button>}
                      
                      {searchFocused && (
                        <div className="absolute top-11 inset-x-0 z-50 bg-white rounded-2xl shadow-xl border border-stone-200 p-2 max-h-48 overflow-y-auto no-scrollbar">
                          {SEARCH_SUGGESTIONS.filter(s => s.toLowerCase().includes(searchQuery.toLowerCase())).map((sug, i) => (
                            <button key={i} onClick={() => { setSearchQuery(sug); setSearchFocused(false); }} className="w-full text-left text-xs py-1.5 px-3 rounded-lg hover:bg-stone-100 flex items-center gap-2 text-stone-700">
                              <span className="text-stone-400 text-[10px]">🔍</span><span>{sug}</span>
                            </button>
                          ))}
                        </div>
                      )}
                    </div>
                  </header>

                  <div className="flex-1 flex overflow-hidden">
                    <aside aria-label="Kategori Menu" className="w-[86px] bg-[#DCDCDC] flex-shrink-0 overflow-y-auto no-scrollbar flex flex-col py-1">
                      {['Promo & Voucher', ...Object.keys(menuData)].map(kat => (
                        <button
                          key={kat}
                          onClick={() => { setSelectedCategory(kat); setSearchQuery(''); }}
                          className={`w-full py-3 px-1.5 text-center transition-all relative ${
                            selectedCategory === kat
                              ? 'bg-white text-black font-extrabold shadow-xs'
                              : (kat === 'Promo & Voucher' ? 'bg-amber-100/80 text-amber-900 font-bold hover:bg-amber-200/80' : 'text-stone-700 font-semibold hover:bg-stone-300/70')
                          }`}
                        >
                          {selectedCategory === kat && <div className="absolute left-0 top-1 bottom-1 w-1 bg-brand-mint rounded-r"></div>}
                          {kat === 'Promo & Voucher' && <span className="text-xs block mb-0.5">🎟️</span>}
                          <span className="text-[10px] leading-tight block break-words">{CATEGORY_NAMES[lang]?.[kat] || kat}</span>
                        </button>
                      ))}
                    </aside>

                    <div className="flex-1 overflow-y-auto no-scrollbar p-3 pb-24">
                      {appliedVoucher && !searchQuery.trim() && selectedCategory !== 'Promo & Voucher' && (
                        <div onClick={() => setCurrentScreen('voucher')} className="mb-2.5 bg-emerald-50 border border-emerald-200 rounded-xl px-2.5 py-1.5 flex items-center justify-between cursor-pointer">
                          <span className="text-[10px] font-bold text-emerald-800">🎟️ {lang === 'EN' ? 'Active Voucher:' : 'Voucher Aktif:'} <strong className="font-mono">{appliedVoucher.code}</strong></span>
                          <span className="text-[9px] font-bold text-emerald-700 underline">{lang === 'EN' ? 'Change' : 'Ganti'}</span>
                        </div>
                      )}
                      {searchQuery.trim() ? (
                        <div>
                          <div className="flex items-center justify-between mb-3 pb-2 border-b border-stone-200">
                            <div>
                              <h4 className="text-xs font-bold text-black">{lang === 'EN' ? `Search Results: "${searchQuery}"` : `Hasil Pencarian: "${searchQuery}"`}</h4>
                              <p className="text-[10px] text-stone-500">{searchMatchingItems.length} {lang === 'EN' ? 'items found in all categories' : 'menu ditemukan di semua kategori'}</p>
                            </div>
                            <button onClick={() => setSearchQuery('')} className="text-[10px] bg-stone-200 hover:bg-stone-300 text-stone-800 font-bold px-2.5 py-1 rounded-full">✕ Reset</button>
                          </div>

                          {searchMatchingItems.length === 0 ? (
                            <div className="flex flex-col items-center justify-center py-12 text-center">
                              <div className="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center text-3xl mb-2">🥣</div>
                              <p className="text-xs font-bold text-black mb-1">"{searchQuery}" {t('menu_not_found')}</p>
                              <p className="text-[10px] text-stone-500 mb-3">{lang === 'EN' ? 'Try searching for Latte, Americano, Toast, or Tea.' : 'Coba kata kunci lain seperti Americano, Latte, Toast, atau Ayam.'}</p>
                              <button onClick={() => setSearchQuery('')} className="bg-brand-mint text-stone-900 font-bold text-[10px] px-3.5 py-1.5 rounded-full shadow-xs">Reset</button>
                            </div>
                          ) : (
                            <div className="grid grid-cols-2 gap-2.5">
                              {searchMatchingItems.map(prod => {
                                const isOut = prod.status === 'HABIS';
                                return (
                                  <div key={prod.id} onClick={() => openProductDetail(prod)} className={`rounded-2xl p-2.5 flex flex-col justify-between shadow-xs transition group ${isOut ? 'bg-stone-200/90 opacity-75 cursor-not-allowed grayscale-[35%]' : 'bg-[#F8DE9A] hover:shadow-md cursor-pointer'}`}>
                                    <div className="w-full h-24 rounded-xl overflow-hidden mb-2 bg-white/70 relative">
                                      <img src={prod.gambar || IMAGES.vanillaLatte} alt={prod.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className={`w-full h-full object-cover transition duration-300 ${isOut ? '' : 'group-hover:scale-105'}`} />
                                      {prod.kategori && (
                                        <span className="absolute top-1.5 left-1.5 bg-black/70 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-md backdrop-blur-xs">{CATEGORY_NAMES[lang]?.[prod.kategori] || prod.kategori}</span>
                                      )}
                                      {isOut ? (
                                        <div className="absolute inset-0 bg-black/55 flex items-center justify-center">
                                          <span className="bg-rose-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full tracking-wide shadow">STOK HABIS</span>
                                        </div>
                                      ) : (
                                        <div className="absolute top-1.5 right-1.5 bg-white/95 backdrop-blur-xs text-stone-700 px-1.5 py-0.5 rounded-full flex items-center gap-0.5 text-[9px] font-semibold shadow-md border border-stone-200">
                                          <span className={prod.rating ? "text-amber-500 text-[10px]" : "text-stone-400 text-[10px]"}>{prod.rating ? "★" : "☆"}</span>
                                          <span>{prod.rating ? prod.rating : "-"}</span>
                                        </div>
                                      )}
                                    </div>
                                    <div>
                                      <h5 className="text-[11px] font-bold text-black leading-tight line-clamp-1">{prod.nama}</h5>
                                      <div className="flex items-center gap-1.5 my-1">
                                        <span className={prod.rating ? "bg-amber-100 text-amber-900 border border-amber-300 px-1.5 py-0.2 rounded font-black text-[9px] flex items-center gap-0.5 shadow-2xs" : "bg-stone-100 text-stone-600 border border-stone-200 px-1.5 py-0.2 rounded font-medium text-[9px] flex items-center gap-0.5 shadow-2xs"}>
                                          <span className={prod.rating ? "text-amber-500 text-[8px]" : "text-stone-400 text-[8px]"}>{prod.rating ? "★" : "☆"}</span> {prod.rating ? prod.rating : "-"}
                                        </span>
                                        <span className="text-[8px] text-stone-500 font-medium">{prod.terjual ? `${prod.terjual} ${t('terjual')}` : `0 ${t('terjual')}`}</span>
                                      </div>
                                      <div className="flex items-center justify-between mt-1 pt-1 border-t border-black/10">
                                        <div>
                                          {prod.hargaCoret && <p className="text-[8px] text-stone-500 line-through">{formatRp(prod.hargaCoret)}</p>}
                                          <p className="text-[10px] font-black text-black">{formatRp(prod.harga)}</p>
                                        </div>
                                        {isOut ? (
                                          <button type="button" onClick={(e) => { e.stopPropagation(); showToast(`⛔ Stok menu "${prod.nama}" sedang habis!`); }} className="bg-stone-400 text-white text-[8px] font-extrabold px-2 py-1 rounded-full cursor-not-allowed">Habis</button>
                                        ) : (
                                          <button onClick={(e) => { e.stopPropagation(); openProductDetail(prod); }} className="w-6 h-6 rounded-full bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold flex items-center justify-center text-xs shadow-xs">+</button>
                                        )}
                                      </div>
                                    </div>
                                  </div>
                                );
                              })}
                            </div>
                          )}
                        </div>
                      ) : selectedCategory === 'Promo & Voucher' ? (
                        <div className="space-y-3.5">
                          {/* KARTU INPUT PUNYA VOUCHER / PROMO */}
                          <div className="bg-gradient-to-br from-amber-50 to-orange-50 border border-brand-gold/50 rounded-2xl p-3 shadow-xs">
                            <div className="flex items-center justify-between mb-1.5">
                              <h4 className="text-xs font-extrabold text-stone-900">
                                🎟️ {lang === 'EN' ? 'Have a Voucher / Promo Code?' : 'Punya Kode Voucher / Promo?'}
                              </h4>
                              <button onClick={() => setCurrentScreen('voucher')} className="text-[9px] font-bold text-brand-goldDark underline">
                                {lang === 'EN' ? 'See All' : 'Lihat Semua'}
                              </button>
                            </div>
                            <div className="flex gap-1.5 mb-1">
                              <input
                                type="text"
                                value={inputVoucherCode}
                                onChange={(e) => { setInputVoucherCode(e.target.value); setVoucherMsg({ text: '', type: '' }); }}
                                onKeyDown={(e) => { if (e.key === 'Enter') handleClaimOrApplyVoucher(); }}
                                placeholder={lang === 'EN' ? 'Enter voucher / promo code...' : 'Masukkan kode voucher / promo...'}
                                className="flex-1 min-w-0 bg-white text-[10px] px-2.5 py-1.5 rounded-xl border border-stone-300 uppercase font-mono font-bold outline-none focus:border-brand-gold placeholder:normal-case placeholder:font-sans placeholder:font-normal"
                              />
                              <button
                                onClick={() => handleClaimOrApplyVoucher()}
                                className="bg-[#E1B358] hover:bg-amber-500 text-stone-950 font-black text-[10px] px-3 py-1.5 rounded-xl shadow-xs flex-shrink-0"
                              >
                                {lang === 'EN' ? 'Apply' : 'Pakai'}
                              </button>
                            </div>
                            {voucherMsg.text && (
                              <p className={`text-[9px] font-bold mt-1.5 ${voucherMsg.type === 'error' ? 'text-rose-600' : (voucherMsg.type === 'warning' ? 'text-amber-700' : 'text-emerald-700')}`}>
                                {voucherMsg.text}
                              </p>
                            )}
                          </div>

                          {/* DAFTAR VOUCHER SIAP PAKAI (HANYA VOUCHER PUBLIK) */}
                          <div>
                            <h5 className="text-[11px] font-bold text-stone-900 mb-2">
                              {lang === 'EN' ? 'Available Vouchers' : 'Voucher Tersedia'}
                            </h5>
                            <div className="space-y-2">
                              {voucherList.filter(v => v.aktif && !v.hidden && v.tipe !== 'promo').map(vc => {
                                const used = isVoucherUsed(vc.code);
                                const isCurrent = appliedVoucher?.code === vc.code;
                                return (
                                  <div key={vc.id || vc.code} className={`border rounded-xl p-2.5 flex items-center justify-between ${used ? 'bg-stone-100 border-stone-200 opacity-60' : (isCurrent ? 'bg-emerald-50 border-emerald-400' : 'bg-white border-stone-200')}`}>
                                    <div className="pr-2 min-w-0">
                                      <div className="flex items-center gap-1 mb-0.5">
                                        <span className="font-mono text-[8px] font-black bg-stone-900 text-amber-300 px-1.5 py-0.5 rounded">{vc.code}</span>
                                        <span className="text-[8px] bg-amber-100 text-amber-800 font-bold px-1.5 py-0.5 rounded-full">
                                          {vc.discPercent ? `${vc.discPercent}% OFF` : `-${formatRp(vc.discNominal)}`}
                                        </span>
                                      </div>
                                      <p className="text-[10px] font-bold text-black truncate">{vc.name}</p>
                                      <p className="text-[8px] text-stone-500">{vc.sub || (vc.minOrder ? `Min. ${formatRp(vc.minOrder)}` : 'Tanpa min. belanja')}</p>
                                    </div>
                                    {used ? (
                                      <span className="text-[9px] font-bold text-stone-400 px-2">{lang === 'EN' ? 'Used' : 'Terpakai'}</span>
                                    ) : isCurrent ? (
                                      <button onClick={() => setAppliedVoucher(null)} className="bg-emerald-600 text-white font-bold text-[9px] px-2.5 py-1 rounded-lg flex-shrink-0">
                                        {lang === 'EN' ? 'Remove' : 'Lepas'}
                                      </button>
                                    ) : (
                                      <button onClick={() => handleApplyVoucher(vc)} className="bg-[#E1B358] text-stone-950 font-black text-[9px] px-2.5 py-1 rounded-lg flex-shrink-0">
                                        {lang === 'EN' ? 'Use' : 'Pakai'}
                                      </button>
                                    )}
                                  </div>
                                );
                              })}
                            </div>
                          </div>

                          {/* MENU HARGA PROMO / HEMAT */}
                          <div>
                            <h5 className="text-[11px] font-bold text-stone-900 mb-2">
                              🔥 {lang === 'EN' ? 'Special Discounted Menu' : 'Menu Harga Promo Spesial'}
                            </h5>
                            <div className="grid grid-cols-2 gap-2.5">
                              {Object.entries(menuData).flatMap(([cat, items]) =>
                                (items || []).filter(p => p.hargaCoret || p.isCombo).map(p => ({ ...p, kategori: cat }))
                              ).map(prod => {
                                const isOut = prod.status === 'HABIS';
                                return (
                                  <div key={`promo_${prod.id}`} onClick={() => openProductDetail(prod)} className={`rounded-2xl p-2.5 flex flex-col justify-between shadow-xs transition group ${isOut ? 'bg-stone-200/90 opacity-75 cursor-not-allowed grayscale-[35%]' : 'bg-[#F8DE9A] hover:shadow-md cursor-pointer'}`}>
                                    <div className="w-full h-24 rounded-xl overflow-hidden mb-2 bg-white/70 relative">
                                      <img src={prod.gambar || IMAGES.vanillaLatte} alt={prod.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className={`w-full h-full object-cover transition duration-300 ${isOut ? '' : 'group-hover:scale-105'}`} />
                                      <span className="absolute top-1.5 left-1.5 bg-rose-600 text-white text-[8px] font-black px-1.5 py-0.5 rounded-full shadow-xs">
                                        PROMO
                                      </span>
                                      {isOut && (
                                        <div className="absolute inset-0 bg-black/55 flex items-center justify-center">
                                          <span className="bg-rose-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full tracking-wide shadow">STOK HABIS</span>
                                        </div>
                                      )}
                                    </div>
                                    <div>
                                      <h5 className="text-[11px] font-bold text-black leading-tight line-clamp-1">{prod.nama}</h5>
                                      <div className="flex items-center justify-between mt-1 pt-1 border-t border-black/10">
                                        <div>
                                          {prod.hargaCoret && <p className="text-[8px] text-stone-500 line-through">{formatRp(prod.hargaCoret)}</p>}
                                          <p className="text-[10px] font-black text-black">{formatRp(prod.harga)}</p>
                                        </div>
                                        {isOut ? (
                                          <button type="button" onClick={(e) => { e.stopPropagation(); showToast(`⛔ Stok menu "${prod.nama}" sedang habis!`); }} className="bg-stone-400 text-white text-[8px] font-extrabold px-2 py-1 rounded-full cursor-not-allowed">Habis</button>
                                        ) : (
                                          <button onClick={(e) => { e.stopPropagation(); openProductDetail(prod); }} className="w-6 h-6 rounded-full bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold flex items-center justify-center text-xs shadow-xs">+</button>
                                        )}
                                      </div>
                                    </div>
                                  </div>
                                );
                              })}
                            </div>
                          </div>
                        </div>
                      ) : (
                        <div>
                          <h4 className="text-sm font-bold text-black mb-3">{CATEGORY_NAMES[lang]?.[selectedCategory] || selectedCategory}</h4>
                          <div className="grid grid-cols-2 gap-2.5">
                            {(menuData[selectedCategory] || []).map(prod => {
                              const isOut = prod.status === 'HABIS';
                              return (
                                <div key={prod.id} onClick={() => openProductDetail(prod)} className={`rounded-2xl p-2.5 flex flex-col justify-between shadow-xs transition group ${isOut ? 'bg-stone-200/90 opacity-75 cursor-not-allowed grayscale-[35%]' : 'bg-[#F8DE9A] hover:shadow-md cursor-pointer'}`}>
                                  <div className="w-full h-24 rounded-xl overflow-hidden mb-2 bg-white/70 relative">
                                    <img src={prod.gambar || IMAGES.vanillaLatte} alt={prod.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className={`w-full h-full object-cover transition duration-300 ${isOut ? '' : 'group-hover:scale-105'}`} />
                                    {isOut ? (
                                      <div className="absolute inset-0 bg-black/55 flex items-center justify-center">
                                        <span className="bg-rose-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full tracking-wide shadow">STOK HABIS</span>
                                      </div>
                                    ) : (
                                      <div className="absolute top-1.5 right-1.5 bg-white/95 backdrop-blur-xs text-stone-700 px-1.5 py-0.5 rounded-full flex items-center gap-0.5 text-[9px] font-semibold shadow-md border border-stone-200">
                                        <span className={prod.rating ? "text-amber-500 text-[10px]" : "text-stone-400 text-[10px]"}>{prod.rating ? "★" : "☆"}</span>
                                        <span>{prod.rating ? prod.rating : "-"}</span>
                                      </div>
                                    )}
                                  </div>
                                  <div>
                                    <h5 className="text-[11px] font-bold text-black leading-tight line-clamp-1">{prod.nama}</h5>
                                    <div className="flex items-center gap-1.5 my-1">
                                      <span className={prod.rating ? "bg-amber-100 text-amber-900 border border-amber-300 px-1.5 py-0.2 rounded font-black text-[9px] flex items-center gap-0.5 shadow-2xs" : "bg-stone-100 text-stone-600 border border-stone-200 px-1.5 py-0.2 rounded font-medium text-[9px] flex items-center gap-0.5 shadow-2xs"}>
                                        <span className={prod.rating ? "text-amber-500 text-[8px]" : "text-stone-400 text-[8px]"}>{prod.rating ? "★" : "☆"}</span> {prod.rating ? prod.rating : "-"}
                                      </span>
                                      <span className="text-[8px] text-stone-500 font-medium">{prod.terjual ? `${prod.terjual} ${t('terjual')}` : `0 ${t('terjual')}`}</span>
                                    </div>
                                    <div className="flex items-center justify-between mt-1 pt-1 border-t border-black/10">
                                      <div>
                                        {prod.hargaCoret && <p className="text-[8px] text-stone-500 line-through">{formatRp(prod.hargaCoret)}</p>}
                                        <p className="text-[10px] font-black text-black">{formatRp(prod.harga)}</p>
                                      </div>
                                      {isOut ? (
                                        <button type="button" onClick={(e) => { e.stopPropagation(); showToast(`⛔ Stok menu "${prod.nama}" sedang habis!`); }} className="bg-stone-400 text-white text-[8px] font-extrabold px-2 py-1 rounded-full cursor-not-allowed">Habis</button>
                                      ) : (
                                        <button onClick={(e) => { e.stopPropagation(); openProductDetail(prod); }} className="w-6 h-6 rounded-full bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold flex items-center justify-center text-xs shadow-xs">+</button>
                                      )}
                                    </div>
                                  </div>
                                </div>
                              );
                            })}
                          </div>
                        </div>
                      )}
                    </div>
                  </div>

                  {cartItems.length > 0 && (
                    <div className="absolute bottom-16 inset-x-4 z-30">
                      <div onClick={() => setCurrentScreen('detail_pesanan')} className="w-full bg-white rounded-full p-2.5 shadow-xl border border-stone-200 flex items-center justify-between cursor-pointer hover:bg-stone-50 transition">
                        <div className="pl-3">
                          <p className="text-[9px] text-stone-500 font-medium">{t('total_pay')} ({cartItems.reduce((acc, it) => acc + (it.qty || 1), 0)} {t('items')})</p>
                          <p className="text-xs font-black text-black">{formatRp(cartTotal)}</p>
                        </div>
                        <button className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-xs px-4 py-2 rounded-full shadow-xs">{t('checkout')}</button>
                      </div>
                    </div>
                  )}

                  <BottomNavbar active="menu" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {/* ============================================================== */}
              {/* 7. DETAIL MENU: COMBO                                          */}
              {/* ============================================================== */}
              {currentScreen === 'detail_combo' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex items-center border-b border-stone-100">
                    <button onClick={() => setCurrentScreen('menu')} className="text-lg font-bold text-black mr-2">‹</button>
                    <h3 className="text-xs font-bold text-black">{selectedProduct.nama || 'Combo Minuman dan Toast 25k'}</h3>
                  </header>

                  <div className="p-5 flex-1 overflow-y-auto no-scrollbar">
                    <div className="w-full bg-white rounded-2xl border border-stone-200 p-4 shadow-sm flex flex-col items-center text-center mb-4">
                      <div className="w-40 h-32 rounded-xl overflow-hidden mb-3">
                        <img src={selectedProduct.gambar || IMAGES.comboHero} alt="Combo" referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.comboHero; }} className="w-full h-full object-cover" />
                      </div>
                      <h4 className="text-xs font-bold text-black">{selectedProduct.nama || 'Combo Minuman dan Toast'}</h4>
                      <div className="flex items-center gap-1.5 justify-center mt-1 text-[11px] font-medium text-stone-600">
                        <span className={selectedProduct.rating ? "text-amber-500" : "text-stone-400"}>{selectedProduct.rating ? "★" : "☆"}</span>
                        <span className="font-bold text-stone-800">{selectedProduct.rating ? selectedProduct.rating : "-"}</span>
                        <span className="text-stone-400 font-normal">{selectedProduct.terjual ? `(${selectedProduct.terjual} ${t('terjual')})` : `(${t('no_reviews_yet')} • 0 ${t('terjual')})`}</span>
                      </div>
                      <p className="text-[10px] text-stone-500 mt-0.5">{t('combo_heading')}</p>
                    </div>

                    <div className="w-full bg-white rounded-2xl border border-stone-200 p-4 shadow-sm">
                      <h5 className="text-xs font-bold text-black mb-3">{lang === 'EN' ? 'Item 1 (Complementary Drink Choice)' : 'Item 1 (Pilihan Minuman Pendamping)'}</h5>
                      <div className="space-y-2">
                        {['Americano', 'Vanilla latte', 'Caramel latte'].map(opt => (
                          <label key={opt} onClick={() => setComboRadio(opt)} className={`flex items-center gap-3 p-2.5 rounded-xl cursor-pointer border transition ${comboRadio === opt ? 'bg-amber-50/70 border-brand-gold' : 'bg-[#E5E7EB] border-transparent'}`}>
                            <input type="radio" name="combo_opt" checked={comboRadio === opt} onChange={() => setComboRadio(opt)} className="accent-brand-gold w-4 h-4" />
                            <span className="text-xs font-bold text-stone-900">{opt}</span>
                          </label>
                        ))}
                      </div>
                    </div>
                  </div>

                  <div className="p-4 border-t border-stone-200 bg-white flex items-center justify-between shadow-lg">
                    <div>
                      <p className="text-xs font-extrabold text-black">{formatRp((selectedProduct.harga || 25000) * comboQty)}</p>
                      <p className="text-[9px] text-rose-500 line-through">{formatRp(40000 * comboQty)}</p>
                    </div>

                    <div className="flex items-center gap-2 border border-stone-300 rounded-lg px-2 py-1">
                      <button onClick={() => setComboQty(q => Math.max(1, q - 1))} className="text-xs font-bold px-1">-</button>
                      <span className="text-xs font-bold w-4 text-center">{comboQty}</span>
                      <button onClick={() => setComboQty(q => q + 1)} className="text-xs font-bold px-1">+</button>
                    </div>

                    <button onClick={handleAddComboToCart} className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs">{t('add_to_cart')}</button>
                  </div>
                </div>
              )}

              {/* ============================================================== */}
              {/* 8. DETAIL RACIKAN TUNGGAL                                      */}
              {/* ============================================================== */}
              {/* ============================================================== */}
              {/* 8. DETAIL RACIKAN TUNGGAL (KOPI, MINUMAN, MAKANAN, CAMILAN)     */}
              {/* ============================================================== */}
              {currentScreen === 'detail_vanilla' && (() => {
                const pType = getProductType(selectedProduct);
                return (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex items-center border-b border-stone-100">
                    <button onClick={() => setCurrentScreen('menu')} className="text-lg font-bold text-black mr-2">‹</button>
                    <h3 className="text-xs font-bold text-black">{selectedProduct.nama}</h3>
                  </header>

                  <div className="p-5 flex-1 overflow-y-auto no-scrollbar">
                    <div className="w-full bg-white rounded-2xl border border-stone-200 p-4 shadow-sm flex flex-col items-center text-center mb-4">
                      <div className="w-24 h-32 rounded-xl overflow-hidden mb-2">
                        <img src={selectedProduct.gambar || IMAGES.vanillaLatte} alt={selectedProduct.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className="w-full h-full object-cover" />
                      </div>
                      <h4 className="text-xs font-bold text-black">{selectedProduct.nama}</h4>
                      <div className="flex items-center gap-1.5 justify-center mt-1 text-[11px] font-medium text-stone-600">
                        <span className={selectedProduct.rating ? "text-amber-500" : "text-stone-400"}>{selectedProduct.rating ? "★" : "☆"}</span>
                        <span className="font-bold text-stone-800">{selectedProduct.rating ? selectedProduct.rating : "-"}</span>
                        <span className="text-stone-400 font-normal">{selectedProduct.terjual ? `(${selectedProduct.terjual} ${t('terjual')})` : `(${t('no_reviews_yet')} • 0 ${t('terjual')})`}</span>
                      </div>
                      <p className="text-[10px] text-stone-500 mt-0.5">
                        {(pType === 'food_meal' || pType === 'snack' || pType === 'sweet_toast')
                          ? (lang === 'EN' ? 'Customize spice, portion & sides' : 'Pilihan level pedas, porsi & pelengkap')
                          : t('choose_flavor')}
                      </p>
                    </div>

                    <div className="w-full bg-white rounded-2xl border border-stone-200 p-4 shadow-sm space-y-3">
                      {/* TAMPILAN 1: MAKANAN UTAMA / BERAT (AYAM GEPREK, NASI GORENG, BEEF TERIYAKI, DLL) */}
                      {pType === 'food_meal' && (
                        <>
                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Spiciness' : 'Level Pedas'}</span>
                            <div className="flex gap-1 flex-wrap justify-end">
                              {[
                                { id: 'Level 0', label: lang === 'EN' ? 'Mild (0)' : 'Level 0' },
                                { id: 'Level 1', label: lang === 'EN' ? 'Med (1)' : 'Level 1' },
                                { id: 'Level 2', label: 'Pedas (2) 🔥' },
                                { id: 'Level 3', label: 'Ekstra (3) 🔥🔥' }
                              ].map(lv => (
                                <button
                                  key={lv.id}
                                  type="button"
                                  onClick={() => setCustomSpicy(lv.id)}
                                  className={`px-2.5 py-1 rounded-full font-bold text-[10px] transition ${customSpicy === lv.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {lv.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Portion' : 'Porsi'}</span>
                            <div className="flex gap-1">
                              {[
                                { id: 'Regular', label: 'Regular' },
                                { id: 'Jumbo', label: 'Jumbo (+5k)' }
                              ].map(sz => (
                                <button
                                  key={sz.id}
                                  type="button"
                                  onClick={() => setCustomPortion(sz.id)}
                                  className={`px-3 py-1 rounded-full font-bold text-[10px] transition ${customPortion === sz.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {sz.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Rice Choice' : 'Pilihan Nasi'}</span>
                            <div className="flex gap-1 flex-wrap justify-end">
                              {[
                                { id: 'Nasi Putih', label: lang === 'EN' ? 'White Rice' : 'Nasi Putih' },
                                { id: 'Tanpa Nasi', label: lang === 'EN' ? 'No Rice' : 'Tanpa Nasi' },
                                { id: 'Ekstra Nasi', label: lang === 'EN' ? 'Extra Rice (+4k)' : 'Ekstra Nasi (+4k)' }
                              ].map(rc => (
                                <button
                                  key={rc.id}
                                  type="button"
                                  onClick={() => setCustomSide(rc.id)}
                                  className={`px-2.5 py-1 rounded-full font-bold text-[10px] transition ${customSide === rc.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {rc.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="text-xs pt-1 border-t border-stone-100">
                            <div className="flex items-center justify-between mb-1.5">
                              <span className="font-bold text-stone-800">{lang === 'EN' ? 'Extra Add-on' : 'Ekstra Topping'}</span>
                              <span className="text-[10px] text-stone-400">{lang === 'EN' ? 'Optional' : 'Opsional'}</span>
                            </div>
                            <div className="grid grid-cols-2 gap-1.5">
                              {[
                                { id: 'Tanpa Tambahan', label: lang === 'EN' ? 'None' : 'Tanpa Tambahan' },
                                { id: 'Telur Mata Sapi', label: lang === 'EN' ? 'Fried Egg (+4k)' : 'Telur Mata Sapi (+4k)' },
                                { id: 'Keju Melt', label: lang === 'EN' ? 'Melt Cheese (+4k)' : 'Keju Melt (+4k)' },
                                { id: 'Sambal Bawang', label: lang === 'EN' ? 'Garlic Sambal (+2k)' : 'Sambal Bawang (+2k)' }
                              ].map(top => (
                                <button
                                  key={top.id}
                                  type="button"
                                  onClick={() => setCustomFoodTopping(top.id)}
                                  className={`px-2 py-1.5 rounded-xl font-bold text-[10px] text-center transition border ${customFoodTopping === top.id ? 'bg-amber-50 border-[#E1B358] text-[#B88728] shadow-xs' : 'bg-stone-50 border-stone-200 text-stone-700 hover:bg-stone-100'}`}
                                >
                                  {top.label}
                                </button>
                              ))}
                            </div>
                          </div>
                        </>
                      )}

                      {/* TAMPILAN 2: CAMILAN / SNACK (FRENCH FRIES, CIRENG, TAHU WALIK, NUGGET) */}
                      {pType === 'snack' && (
                        <>
                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Spice Level' : 'Tingkat Pedas'}</span>
                            <div className="flex gap-1">
                              {[
                                { id: 'Level 0', label: lang === 'EN' ? 'Original' : 'Level 0' },
                                { id: 'Level 1', label: lang === 'EN' ? 'Medium' : 'Level 1' },
                                { id: 'Level 2', label: 'Pedas 🔥' }
                              ].map(lv => (
                                <button
                                  key={lv.id}
                                  type="button"
                                  onClick={() => setCustomSpicy(lv.id)}
                                  className={`px-2.5 py-1 rounded-full font-bold text-[10px] transition ${customSpicy === lv.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {lv.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Portion' : 'Porsi'}</span>
                            <div className="flex gap-1">
                              {[
                                { id: 'Regular', label: 'Regular' },
                                { id: 'Jumbo', label: 'Jumbo (+5k)' }
                              ].map(sz => (
                                <button
                                  key={sz.id}
                                  type="button"
                                  onClick={() => setCustomPortion(sz.id)}
                                  className={`px-3 py-1 rounded-full font-bold text-[10px] transition ${customPortion === sz.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {sz.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Sauce / Dip' : 'Pilihan Saus'}</span>
                            <div className="flex gap-1 flex-wrap justify-end">
                              {[
                                { id: 'Saus Sambal', label: 'Sambal' },
                                { id: 'Saus Tomat', label: 'Tomat' },
                                { id: 'Mayonnaise', label: 'Mayo' },
                                { id: 'Bumbu BBQ', label: 'BBQ (+2k)' }
                              ].map(sc => (
                                <button
                                  key={sc.id}
                                  type="button"
                                  onClick={() => setCustomSide(sc.id)}
                                  className={`px-2.5 py-1 rounded-full font-bold text-[10px] transition ${customSide === sc.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {sc.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="text-xs pt-1 border-t border-stone-100">
                            <div className="flex items-center justify-between mb-1.5">
                              <span className="font-bold text-stone-800">{lang === 'EN' ? 'Extra Topping' : 'Ekstra Topping'}</span>
                            </div>
                            <div className="grid grid-cols-2 gap-1.5">
                              {[
                                { id: 'Tanpa Tambahan', label: lang === 'EN' ? 'None' : 'Tanpa Tambahan' },
                                { id: 'Keju Tabur', label: 'Keju Tabur (+3k)' },
                                { id: 'Saus Keju Melt', label: 'Saus Keju (+4k)' }
                              ].map(top => (
                                <button
                                  key={top.id}
                                  type="button"
                                  onClick={() => setCustomFoodTopping(top.id)}
                                  className={`px-2 py-1.5 rounded-xl font-bold text-[10px] text-center transition border ${customFoodTopping === top.id ? 'bg-amber-50 border-[#E1B358] text-[#B88728] shadow-xs' : 'bg-stone-50 border-stone-200 text-stone-700 hover:bg-stone-100'}`}
                                >
                                  {top.label}
                                </button>
                              ))}
                            </div>
                          </div>
                        </>
                      )}

                      {/* TAMPILAN 3: TOAST / ROTI MANIS (KLASIK TOAST, CHOCO CRUNCHY, CHOCO CHEESE) */}
                      {pType === 'sweet_toast' && (
                        <>
                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Toast Style' : 'Tingkat Panggang'}</span>
                            <div className="flex gap-1">
                              {['Panggang Lembut', 'Panggang Garing'].map(st => (
                                <button
                                  key={st}
                                  type="button"
                                  onClick={() => setCustomToastLevel(st)}
                                  className={`px-2.5 py-1 rounded-full font-bold text-[10px] transition ${customToastLevel === st ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {st === 'Panggang Lembut' ? (lang === 'EN' ? 'Soft' : 'Lembut') : (lang === 'EN' ? 'Crispy' : 'Garing')}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Sweetness' : 'Tingkat Manis'}</span>
                            <div className="flex gap-1">
                              {['Less Sweet', 'Normal', 'Extra Sweet'].map(sw => (
                                <button
                                  key={sw}
                                  type="button"
                                  onClick={() => setCustomSugar(sw)}
                                  className={`px-2.5 py-1 rounded-full font-bold text-[10px] transition ${customSugar === sw ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {sw}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Portion' : 'Porsi'}</span>
                            <div className="flex gap-1">
                              {[
                                { id: 'Regular', label: 'Regular' },
                                { id: 'Jumbo', label: 'Jumbo (+5k)' }
                              ].map(sz => (
                                <button
                                  key={sz.id}
                                  type="button"
                                  onClick={() => setCustomPortion(sz.id)}
                                  className={`px-3 py-1 rounded-full font-bold text-[10px] transition ${customPortion === sz.id ? 'bg-[#E1B358] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'}`}
                                >
                                  {sz.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="text-xs pt-1 border-t border-stone-100">
                            <div className="flex items-center justify-between mb-1.5">
                              <span className="font-bold text-stone-800">{lang === 'EN' ? 'Extra Topping' : 'Ekstra Topping'}</span>
                            </div>
                            <div className="grid grid-cols-2 gap-1.5">
                              {[
                                { id: 'Tanpa Tambahan', label: lang === 'EN' ? 'None' : 'Tanpa Tambahan' },
                                { id: 'Keju Parut', label: 'Keju Parut (+4k)' },
                                { id: 'Ekstra Coklat', label: 'Ekstra Coklat (+4k)' },
                                { id: 'Susu Kental Manis', label: 'Susu SKM (+2k)' }
                              ].map(top => (
                                <button
                                  key={top.id}
                                  type="button"
                                  onClick={() => setCustomFoodTopping(top.id)}
                                  className={`px-2 py-1.5 rounded-xl font-bold text-[10px] text-center transition border ${customFoodTopping === top.id ? 'bg-amber-50 border-[#E1B358] text-[#B88728] shadow-xs' : 'bg-stone-50 border-stone-200 text-stone-700 hover:bg-stone-100'}`}
                                >
                                  {top.label}
                                </button>
                              ))}
                            </div>
                          </div>
                        </>
                      )}

                      {/* TAMPILAN 4: MINUMAN NON-KOPI & TEH SEGAR (LEMON TEA, MILO, LEMONADE, DLL) */}
                      {pType === 'drink_non_coffee' && (
                        <>
                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{t('temp')}</span>
                            <div className="flex gap-1">
                              {['Ice', 'Hot'].map(tVal => (
                                <button
                                  key={tVal}
                                  type="button"
                                  onClick={() => setCustomTemp(tVal)}
                                  className={`px-3 py-0.5 rounded-full font-bold text-[10px] ${customTemp === tVal ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}
                                >
                                  {tVal}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{t('size')}</span>
                            <div className="flex gap-1">
                              {['Regular', 'Large'].map(sz => (
                                <button
                                  key={sz}
                                  type="button"
                                  onClick={() => setCustomSize(sz)}
                                  className={`px-3 py-0.5 rounded-full font-bold text-[10px] ${customSize === sz ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}
                                >
                                  {sz} {sz === 'Large' && '(+4k)'}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{lang === 'EN' ? 'Sugar Level' : 'Kemanisan'}</span>
                            <div className="flex gap-1">
                              {[
                                { id: 'Normal', label: '100%' },
                                { id: 'Less Sugar', label: '50%' },
                                { id: 'No Sugar', label: '0%' }
                              ].map(sg => (
                                <button
                                  key={sg.id}
                                  type="button"
                                  onClick={() => setCustomSugar(sg.id)}
                                  className={`px-2 py-0.5 rounded-full font-bold text-[10px] ${customSugar === sg.id ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}
                                >
                                  {sg.id}
                                </button>
                              ))}
                            </div>
                          </div>

                          <div className="text-xs pt-1 border-t border-stone-100">
                            <div className="flex items-center justify-between mb-1.5">
                              <span className="font-bold text-stone-800">{lang === 'EN' ? 'Drink Topping' : 'Topping Minuman'}</span>
                            </div>
                            <div className="grid grid-cols-2 gap-1.5">
                              {[
                                { id: 'Tanpa Topping', label: lang === 'EN' ? 'None' : 'Tanpa Topping' },
                                { id: 'Boba', label: 'Boba (+3k)' },
                                { id: 'Grass Jelly', label: 'Grass Jelly (+3k)' },
                                { id: 'Nata de Coco', label: 'Nata de Coco (+3k)' }
                              ].map(top => (
                                <button
                                  key={top.id}
                                  type="button"
                                  onClick={() => setCustomDrinkTopping(top.id)}
                                  className={`px-2 py-1.5 rounded-xl font-bold text-[10px] text-center transition border ${customDrinkTopping === top.id ? 'bg-amber-50 border-[#E1B358] text-[#B88728] shadow-xs' : 'bg-stone-50 border-stone-200 text-stone-700 hover:bg-stone-100'}`}
                                >
                                  {top.label}
                                </button>
                              ))}
                            </div>
                          </div>

                          {customTemp === 'Ice' && (
                            <div className="flex items-center justify-between text-xs pt-1">
                              <span className="font-bold text-stone-800">{lang === 'EN' ? 'Ice Level' : 'Tingkat Es'}</span>
                              <div className="flex border border-stone-300 rounded-lg overflow-hidden text-[10px] font-bold">
                                <button type="button" onClick={() => setCustomIce('Less')} className={`px-3 py-0.5 ${customIce === 'Less' ? 'bg-[#E1B358] text-white' : 'bg-white text-stone-600'}`}>Less</button>
                                <button type="button" onClick={() => setCustomIce('Normal')} className={`px-3 py-0.5 ${customIce === 'Normal' ? 'bg-[#E1B358] text-white' : 'bg-white text-stone-600'}`}>Normal</button>
                              </div>
                            </div>
                          )}
                        </>
                      )}

                      {/* TAMPILAN 5: RACIKAN KOPI (VANILLA LATTE, AMERICANO, DUO LATTE, DLL) */}
                      {pType === 'coffee' && (
                        <>
                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{t('temp')}</span>
                            <div className="flex gap-1">
                              {['Ice', 'Hot'].map(tVal => (
                                <button key={tVal} type="button" onClick={() => setCustomTemp(tVal)} className={`px-3 py-0.5 rounded-full font-bold text-[10px] ${customTemp === tVal ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}>{tVal}</button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{t('size')}</span>
                            <div className="flex gap-1">
                              {['Regular', 'Large'].map(sz => (
                                <button key={sz} type="button" onClick={() => setCustomSize(sz)} className={`px-3 py-0.5 rounded-full font-bold text-[10px] ${customSize === sz ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}>{sz} {sz === 'Large' && '(+4k)'}</button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{t('blend')}</span>
                            <div className="flex gap-1">
                              {['Regular', 'Arabica'].map(b => (
                                <button key={b} type="button" onClick={() => setCustomBlend(b)} className={`px-3 py-0.5 rounded-full font-bold text-[10px] ${customBlend === b ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}>{b}</button>
                              ))}
                            </div>
                          </div>

                          <div className="flex items-center justify-between text-xs">
                            <span className="font-bold text-stone-800">{t('milk')}</span>
                            <div className="flex gap-1">
                              {['Regular', 'Oat Milk'].map(m => (
                                <button key={m} type="button" onClick={() => setCustomMilk(m)} className={`px-3 py-0.5 rounded-full font-bold text-[10px] ${customMilk === m ? 'bg-[#E1B358] text-white' : 'bg-stone-100 text-stone-700'}`}>{m} {m === 'Oat Milk' && '(+3k)'}</button>
                              ))}
                            </div>
                          </div>

                          {customTemp === 'Ice' && (
                            <div className="flex items-center justify-between text-xs">
                              <span className="font-bold text-stone-800">{lang === 'EN' ? 'Ice Level' : 'Tingkat Es'}</span>
                              <div className="flex border border-stone-300 rounded-lg overflow-hidden text-[10px] font-bold">
                                <button type="button" onClick={() => setCustomIce('Less')} className={`px-2 py-0.5 ${customIce === 'Less' ? 'bg-[#E1B358] text-white' : 'bg-white text-stone-600'}`}>Less</button>
                                <button type="button" onClick={() => setCustomIce('Normal')} className={`px-2 py-0.5 ${customIce === 'Normal' ? 'bg-[#E1B358] text-white' : 'bg-white text-stone-600'}`}>Normal</button>
                              </div>
                            </div>
                          )}
                        </>
                      )}
                    </div>
                  </div>

                  <div className="p-4 border-t border-stone-200 bg-white flex items-center justify-between shadow-lg">
                    <div>
                      <p className="text-[10px] text-stone-500 font-medium">{t('total_pay')}</p>
                      <p className="text-xs font-extrabold text-black">
                        {formatRp((selectedProduct.harga + getProductExtraPrice()) * customQty)}
                      </p>
                    </div>

                    <div className="flex items-center gap-2 border border-stone-300 rounded-lg px-2 py-1">
                      <button onClick={() => setCustomQty(q => Math.max(1, q - 1))} className="text-xs font-bold px-1">-</button>
                      <span className="text-xs font-bold w-4 text-center">{customQty}</span>
                      <button onClick={() => setCustomQty(q => q + 1)} className="text-xs font-bold px-1">+</button>
                    </div>

                    <button onClick={handleAddToCart} className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs">{t('add_to_cart')}</button>
                  </div>
                </div>
                );
              })()}

              {/* ============================================================== */}
              {/* 9. DETAIL PESANAN (CHECKOUT)                                   */}
              {/* ============================================================== */}
              {currentScreen === 'detail_pesanan' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex-shrink-0 border-b border-stone-100">
                    <div className="flex items-center mb-2">
                      <button onClick={() => setCurrentScreen('menu')} className="text-lg font-bold text-black mr-2">‹</button>
                      <h3 className="text-xs font-bold text-black">{t('order_detail')}</h3>
                    </div>

                    <div className="flex items-center justify-between bg-stone-100 rounded-full p-1">
                      {['Take Away', 'Dine In', 'Delivery'].map(m => (
                        <button
                          key={m}
                          onClick={() => setOrderModa(m)}
                          className={`flex-1 py-1 rounded-full text-[10px] font-bold transition ${orderModa === m ? 'bg-white text-black shadow-xs border border-brand-mint' : 'text-stone-500'}`}
                        >
                          {m === 'Take Away' ? t('take_away') : (m === 'Dine In' ? t('dine_in') : t('delivery'))}
                        </button>
                      ))}
                    </div>
                  </header>

                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar space-y-3">
                    
                    {/* Alamat atau Meja Card */}
                    <div className="bg-stone-50 border border-stone-200 rounded-2xl p-3 shadow-xs">
                      <div className="flex items-center justify-between mb-1">
                        <div className="flex items-center gap-1.5 text-xs font-bold text-black">
                          <span>{orderModa === 'Delivery' ? '📍' : (orderModa === 'Dine In' ? '🍽️' : '🏪')}</span>
                          <span>{orderModa === 'Delivery' ? (lang === 'EN' ? 'Delivery Address' : 'Alamat Pengantar') : (orderModa === 'Dine In' ? (lang === 'EN' ? 'Table Number' : 'Nomor Meja') : (lang === 'EN' ? 'Pickup Location' : 'Lokasi Ambil'))}</span>
                        </div>
                        <button onClick={() => setAddressModalOpen(true)} className="bg-brand-mint text-stone-900 text-[10px] font-bold px-2 py-0.5 rounded-md hover:bg-emerald-400">
                          {lang === 'EN' ? 'Change' : 'Ubah'}
                        </button>
                      </div>
                      <p className="text-[10px] leading-relaxed font-medium">
                        {orderModa === 'Delivery' ? (
                          deliveryAddress || (lang === 'EN' ? 'Address not set. Tap Change to fill in.' : 'Alamat belum diisi. Ketuk Ubah untuk mengisi.')
                        ) : orderModa === 'Dine In' ? (
                          tableNo ? (
                            isTableOccupied(tableNo) ? (
                              <span className="text-red-600 font-bold flex items-center gap-1">
                                ⚠️ {tableNo} SEDANG DIGUNAKAN! Ketuk Ubah untuk ganti meja kosong.
                              </span>
                            ) : (
                              <span className="text-emerald-700 font-bold flex items-center gap-1">
                                ✓ {tableNo} (Meja Kosong & Tersedia)
                              </span>
                            )
                          ) : (
                            <span className="text-amber-600 font-bold flex items-center gap-1">
                              👉 Belum memilih nomor meja. Ketuk tombol 'Ubah' untuk memilih meja.
                            </span>
                          )
                        ) : (
                          <span>
                            <strong className="text-stone-900">{pickupStore}</strong>
                            <span className="block text-[9px] text-emerald-700 font-bold mt-0.5">⏱️ {pickupTime} (Ambil di Kasir / Bar)</span>
                          </span>
                        )}
                      </p>
                    </div>

                    {/* Daftar Pesanan Card */}
                    <div className="bg-stone-50 border border-stone-200 rounded-2xl p-3 shadow-xs">
                      <div className="flex items-center justify-between mb-2">
                        <span className="text-xs font-bold text-black">{t('your_order')} ({cartItems.length})</span>
                        <button onClick={() => setCurrentScreen('menu')} className="bg-brand-mint text-stone-900 text-[10px] font-bold px-2 py-0.5 rounded-md">
                          {lang === 'EN' ? '+ Add Menu' : '+ Tambah Menu'}
                        </button>
                      </div>

                      {cartItems.length === 0 ? (
                        <p className="text-[10px] text-stone-400 py-3 text-center">{lang === 'EN' ? 'Cart is empty. Tap Add Menu.' : 'Keranjang kosong. Tekan tombol Tambah Menu.'}</p>
                      ) : (
                        cartItems.map(item => (
                          <div key={item.id} className="flex items-center justify-between py-2 border-t border-stone-200/60">
                            <div className="flex items-center gap-2">
                              <img src={item.gambar || IMAGES.vanillaLatte} alt={item.nama} referrerPolicy="no-referrer" onError={(e) => { e.currentTarget.onerror = null; e.currentTarget.src = IMAGES.vanillaLatte; }} className="w-10 h-10 rounded-lg object-cover" />
                              <div>
                                <p className="text-[10px] font-bold text-black">{item.nama}</p>
                                {item.sub && <p className="text-[9px] text-stone-500">{item.sub}</p>}
                                <p className="text-[10px] font-black text-black">{formatRp(item.hargaSatuan * item.qty)}</p>
                              </div>
                            </div>

                            <div className="flex items-center gap-1.5 border border-stone-300 rounded px-1.5 py-0.5 bg-white">
                              <button onClick={() => updateItemQty(item.id, -1)} className="text-xs font-bold">-</button>
                              <span className="text-xs font-bold w-3 text-center">{item.qty}</span>
                              <button onClick={() => updateItemQty(item.id, 1)} className="text-xs font-bold">+</button>
                            </div>
                          </div>
                        ))
                      )}
                    </div>

                    {/* Voucher Banner Link */}
                    {appliedVoucher ? (
                      <div className="bg-emerald-50/90 border border-emerald-300 rounded-xl p-2.5 flex items-center justify-between shadow-2xs">
                        <div className="flex items-center gap-2">
                          <span className="text-sm">🎟️</span>
                          <div>
                            <div className="flex items-center gap-1.5">
                              <p className="text-[10px] font-bold text-stone-900">{appliedVoucher.name}</p>
                              <span className="bg-emerald-200/80 text-emerald-900 text-[8px] font-mono px-1 py-0.2 rounded font-black">{appliedVoucher.code}</span>
                            </div>
                            <p className="text-[9px] text-emerald-700 font-bold">
                              {discountAmount > 0
                                ? `${lang === 'EN' ? 'Saved' : 'Hemat'} -${formatRp(discountAmount)}`
                                : Array.isArray(appliedVoucher.applicableMenus) && appliedVoucher.applicableMenus.length > 0
                                  ? `Pilih menu promo: ${appliedVoucher.applicableMenus.slice(0, 2).join(', ')}${appliedVoucher.applicableMenus.length > 2 ? ', dll.' : ''}`
                                  : `${lang === 'EN' ? 'Saved' : 'Hemat'} -${formatRp(discountAmount)}`}
                            </p>
                          </div>
                        </div>
                        <div className="flex items-center gap-1">
                          <button onClick={() => setCurrentScreen('voucher')} className="text-[10px] text-stone-700 hover:text-stone-900 font-bold px-2 py-1 rounded bg-white border border-stone-300">{lang === 'EN' ? 'Change' : 'Ganti'}</button>
                          <button onClick={() => setAppliedVoucher(null)} className="text-[10px] text-rose-600 hover:text-rose-700 font-bold px-2 py-1 rounded bg-rose-100/70">{lang === 'EN' ? '✕ Remove' : '✕ Hapus'}</button>
                        </div>
                      </div>
                    ) : (
                      <div className="bg-amber-50/80 border border-brand-gold/40 rounded-xl p-2.5 space-y-2 shadow-2xs">
                        <div onClick={() => setCurrentScreen('voucher')} className="flex items-center justify-between cursor-pointer">
                          <div className="flex items-center gap-2">
                            <span className="text-sm">🎟️</span>
                            <div>
                              <p className="text-[10px] font-bold text-stone-900">{lang === 'EN' ? 'Have a Voucher / Promo Code?' : 'Punya Kode Voucher / Promo?'}</p>
                              <p className="text-[8px] text-stone-500">{t('use_voucher')}</p>
                            </div>
                          </div>
                          <span className="text-[10px] font-bold text-brand-goldDark">{lang === 'EN' ? 'See All ›' : 'Lihat Semua ›'}</span>
                        </div>
                        <div className="flex gap-1.5">
                          <input
                            type="text"
                            value={inputVoucherCode}
                            onChange={(e) => { setInputVoucherCode(e.target.value); setVoucherMsg({ text: '', type: '' }); }}
                            onKeyDown={(e) => { if (e.key === 'Enter') handleClaimOrApplyVoucher(); }}
                            placeholder={lang === 'EN' ? 'Enter voucher / promo code...' : 'Masukkan kode voucher / promo...'}
                            className="flex-1 bg-white text-[10px] px-2.5 py-1.5 rounded-lg border border-stone-300 uppercase font-mono font-bold outline-none focus:border-brand-gold placeholder:normal-case placeholder:font-sans placeholder:font-normal"
                          />
                          <button
                            onClick={() => handleClaimOrApplyVoucher()}
                            className="bg-[#E1B358] hover:bg-amber-500 text-stone-950 font-black text-[10px] px-3 py-1.5 rounded-lg shadow-xs flex-shrink-0"
                          >
                            {lang === 'EN' ? 'Apply' : 'Terapkan'}
                          </button>
                        </div>
                      </div>
                    )}

                    {/* KARTU PILIHAN METODE PEMBAYARAN */}
                    <div className="bg-stone-50 border border-stone-200 rounded-2xl p-3 shadow-xs">
                      <div className="flex items-center justify-between mb-2">
                        <span className="text-xs font-bold text-black flex items-center gap-1.5">
                          <span>💳</span> {t('payment_method')}
                        </span>
                        <button 
                          onClick={() => setPaymentModalOpen(true)} 
                          className="text-[10px] font-bold text-brand-mintDark hover:underline"
                        >
                          {lang === 'EN' ? 'Change ›' : 'Ubah Metode ›'}
                        </button>
                      </div>

                      <div 
                        onClick={() => setPaymentModalOpen(true)}
                        className="flex items-center justify-between bg-white p-2 rounded-xl border border-stone-200 cursor-pointer hover:border-brand-mint"
                      >
                        <div className="flex items-center gap-2">
                          <span className="text-base">{selectedPayment.icon}</span>
                          <div>
                            <p className="text-xs font-bold text-black">{selectedPayment.nama}</p>
                            <p className="text-[9px] text-stone-500">{selectedPayment.sub}</p>
                          </div>
                        </div>
                        <span className="text-[9px] bg-brand-mintSoft text-emerald-800 font-bold px-2 py-0.5 rounded-full">
                          {selectedPayment.badge}
                        </span>
                      </div>
                    </div>

                    {/* Ringkasan Pembayaran */}
                    <div className="bg-stone-50 border border-stone-200 rounded-2xl p-3 shadow-xs text-xs space-y-1">
                      <h5 className="font-bold text-black mb-1.5">{t('payment_summary')}</h5>
                      <div className="flex justify-between text-stone-600"><span>{t('subtotal')}</span><span className="font-bold text-black">{formatRp(cartSubtotal)}</span></div>
                      {orderModa === 'Delivery' && (
                        <div className="flex justify-between text-stone-600">
                          <span>{lang === 'EN' ? 'Delivery Fee' : 'Ongkos Kirim'}</span>
                          {appliedVoucher?.freeDelivery ? (
                            <span className="font-bold text-emerald-600">GRATIS <span className="line-through text-[9px] text-stone-400 font-normal">Rp10.000</span></span>
                          ) : (
                            <span className="font-bold text-black">{formatRp(deliveryFee)}</span>
                          )}
                        </div>
                      )}
                      {appliedVoucher && <div className="flex justify-between text-emerald-600 font-bold"><span>{t('discount')}</span><span>-{formatRp(discountAmount)}</span></div>}
                      <div className="h-px bg-stone-200 my-1"></div>
                      <div className="flex justify-between font-black text-black text-sm"><span>{t('total_pay')}</span><span>{formatRp(cartTotal)}</span></div>
                      <div className="pt-2 text-[10px] text-emerald-600 font-bold space-y-0.5">
                        <div className="flex justify-between"><span>🪙 Rasa Point</span><span>+{jiwaPointsEarned} {lang === 'EN' ? 'Points' : 'Poin'}</span></div>
                        <div className="flex justify-between"><span>⭐ Total XP</span><span>+{xpEarned} XP</span></div>
                      </div>
                    </div>

                  </div>

                  {/* Tombol Lanjut ke Layar Pembayaran */}
                  <div className="p-4 bg-white border-t border-stone-100 flex-shrink-0">
                    <button 
                      onClick={handleLanjutPembayaran}
                      className="w-full bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold py-3 rounded-full text-xs shadow-md transition flex items-center justify-between px-5"
                    >
                      <span>{t('checkout')}</span>
                      <span className="font-extrabold">{formatRp(cartTotal)} →</span>
                    </button>
                  </div>
                </div>
              )}

              {/* ============================================================== */}
              {/* 10. HALAMAN PEMBAYARAN LENGKAP (QRIS, E-WALLET, VA, TUNAI)     */}
              {/* ============================================================== */}
              {currentScreen === 'pembayaran' && (
                <div className="w-full h-full flex flex-col justify-between bg-white overflow-hidden relative select-none">
                  
                  {/* Top Bar Pembayaran */}
                  <header className="px-5 pt-3 pb-2.5 flex items-center justify-between border-b border-stone-100 flex-shrink-0">
                    <div className="flex items-center">
                      <button onClick={() => setCurrentScreen('detail_pesanan')} className="text-lg font-bold text-black mr-2">‹</button>
                      <div>
                        <h3 className="text-xs font-bold text-black">Pembayaran</h3>
                        <p className="text-[9px] text-stone-500 font-medium">Order #{Math.floor(100000 + countdownSeconds)}</p>
                      </div>
                    </div>

                    {/* Live Timer Countdown */}
                    <div className="flex items-center gap-1 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-full">
                      <span className="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span>
                      <span className="text-[10px] font-mono font-bold text-rose-600">{formattedTimer}</span>
                    </div>
                  </header>

                  {/* Konten Rincian Pembayaran */}
                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar space-y-3.5">
                    
                    {/* Total Tagihan Card */}
                    <div className="bg-gradient-to-r from-stone-900 to-stone-800 text-white rounded-2xl p-4 shadow-md flex items-center justify-between">
                      <div>
                        <span className="text-[10px] text-stone-300 font-medium">Total yang harus dibayar</span>
                        <h2 className="text-xl font-extrabold text-brand-goldLight mt-0.5">{formatRp(cartTotal)}</h2>
                        <p className="text-[9px] text-stone-400">Termasuk pajak & biaya layanan</p>
                      </div>
                      <div className="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-lg">
                        {selectedPayment.icon}
                      </div>
                    </div>

                    {/* TAMPILAN DINAMIS SESUAI METODE BAYAR */}
                    
                    {/* KASUS A: QRIS NASIONAL */}
                    {selectedPayment.id === 'QRIS' && (
                      <div className="bg-stone-50 border border-stone-200 rounded-3xl p-4 text-center shadow-xs">
                        <div className="flex items-center justify-between border-b border-stone-200 pb-2 mb-3">
                          <span className="text-[10px] font-bold text-stone-700">QRIS STANDAR NASIONAL</span>
                          <span className="text-[9px] bg-rose-600 text-white font-extrabold px-2 py-0.5 rounded">GPN</span>
                        </div>

                        {/* QR Code Graphic Interaktif */}
                        <div className="w-48 h-48 bg-white p-3 rounded-2xl mx-auto shadow-md border border-stone-300 flex items-center justify-center relative">
                          <svg viewBox="0 0 100 100" className="w-full h-full fill-black">
                            <rect x="5" y="5" width="28" height="28" rx="3" fill="black"/>
                            <rect x="9" y="9" width="20" height="20" rx="2" fill="white"/>
                            <rect x="13" y="13" width="12" height="12" fill="black"/>
                            
                            <rect x="67" y="5" width="28" height="28" rx="3" fill="black"/>
                            <rect x="71" y="9" width="20" height="20" rx="2" fill="white"/>
                            <rect x="75" y="13" width="12" height="12" fill="black"/>

                            <rect x="5" y="67" width="28" height="28" rx="3" fill="black"/>
                            <rect x="9" y="71" width="20" height="20" rx="2" fill="white"/>
                            <rect x="13" y="75" width="12" height="12" fill="black"/>

                            <rect x="42" y="42" width="16" height="16" rx="2" fill="#E1B358"/>
                            <rect x="65" y="40" width="8" height="8" fill="black"/>
                            <rect x="40" y="65" width="8" height="8" fill="black"/>
                            <rect x="55" y="70" width="12" height="12" fill="black"/>
                            <rect x="70" y="70" width="22" height="22" fill="black" opacity="0.9"/>
                          </svg>

                          <div className="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <span className="text-[9px] font-black bg-white/95 px-1.5 py-0.5 rounded shadow text-stone-900 border border-stone-200">
                              RUANG RASA
                            </span>
                          </div>
                        </div>

                        <p className="text-[10px] text-stone-600 mt-3 font-medium">
                          Buka aplikasi perbankan atau e-wallet apa saja (GoPay, OVO, BCA, Dana) lalu scan kode di atas.
                        </p>
                      </div>
                    )}

                    {/* KASUS B: E-WALLET (GoPay / OVO / DANA) */}
                    {(selectedPayment.id === 'GOPAY' || selectedPayment.id === 'OVO' || selectedPayment.id === 'DANA') && (
                      <div className="bg-stone-50 border border-stone-200 rounded-3xl p-4 shadow-xs space-y-3">
                        <div className="flex items-center gap-2.5">
                          <span className="text-2xl">{selectedPayment.icon}</span>
                          <div>
                            <h4 className="text-xs font-bold text-black">{selectedPayment.nama}</h4>
                            <p className="text-[10px] text-stone-500 font-mono">0856-4500-6080</p>
                          </div>
                        </div>

                        <div className="bg-white border border-stone-200 rounded-xl p-3 flex justify-between items-center text-xs">
                          <span className="text-stone-600">Saldo Tersedia:</span>
                          <span className="font-bold text-emerald-600">Cukup untuk transaksi</span>
                        </div>

                        <p className="text-[10px] text-stone-500 leading-relaxed">
                          Anda akan dialihkan ke otorisasi transaksi instan {selectedPayment.nama} dengan aman.
                        </p>
                      </div>
                    )}

                    {/* KASUS C: VIRTUAL ACCOUNT */}
                    {selectedPayment.id === 'BCA_VA' && (
                      <div className="bg-stone-50 border border-stone-200 rounded-3xl p-4 shadow-xs space-y-3">
                        <span className="text-[10px] font-bold text-stone-500 uppercase">Nomor Virtual Account</span>
                        <div className="flex items-center justify-between bg-white border border-stone-300 rounded-xl p-3 font-mono font-bold text-sm text-stone-900">
                          <span>8271 0856 4500 6080</span>
                          <button 
                            onClick={() => showToast('Nomor VA berhasil disalin!')}
                            className="text-xs text-brand-mintDark hover:underline"
                          >
                            Salin
                          </button>
                        </div>
                        <p className="text-[10px] text-stone-500">
                          Transfer via m-BCA: Masuk ke menu m-Transfer &gt; BCA Virtual Account.
                        </p>
                      </div>
                    )}

                    {/* KASUS D: TUNAI DI KASIR */}
                    {selectedPayment.id === 'CASH' && (
                      <div className="bg-stone-50 border border-stone-200 rounded-3xl p-4 shadow-xs text-center space-y-2.5">
                        <span className="text-3xl block">💵</span>
                        <h4 className="text-xs font-bold text-black">Bayar Tunai di Kasir</h4>
                        <div className="bg-white border-2 border-dashed border-brand-gold rounded-2xl py-2.5 px-5 inline-flex items-center gap-2 font-mono font-black text-lg text-stone-900 my-1 shadow-2xs">
                          <span>{cashPayCode}</span>
                          <button
                            type="button"
                            onClick={() => {
                              try { navigator.clipboard?.writeText(cashPayCode); } catch {}
                              showToast(`Kode ${cashPayCode} disalin!`);
                            }}
                            className="text-[10px] font-sans font-bold bg-amber-100 text-amber-800 px-2 py-0.5 rounded-lg"
                          >
                            Salin
                          </button>
                        </div>
                        <p className="text-[10px] text-stone-600 max-w-[235px] mx-auto leading-relaxed">
                          Tunjukkan kode pembayaran ini saat membayar tunai di kasir Ruang Rasa. Transaksi berhasil setelah kasir memasukkan kode Anda.
                        </p>
                      </div>
                    )}

                    {/* Ganti Metode Cepat */}
                    <button 
                      onClick={() => setPaymentModalOpen(true)}
                      className="w-full text-center text-xs font-bold text-stone-600 hover:text-black py-1"
                    >
                      Pilih Metode Pembayaran Lain ›
                    </button>

                  </div>

                  {/* Tombol Eksekusi Bayar */}
                  <div className="p-4 bg-white border-t border-stone-100 flex-shrink-0">
                    <button 
                      onClick={handleConfirmPayment}
                      disabled={isVerifyingPayment}
                      className="w-full bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold py-3.5 rounded-full text-xs shadow-md transition flex items-center justify-center gap-2"
                    >
                      {isVerifyingPayment ? (
                        <>
                          <span className="w-3.5 h-3.5 border-2 border-stone-900 border-t-transparent rounded-full animate-spin"></span>
                          <span>{t('verifying_pay')}</span>
                        </>
                      ) : selectedPayment.id === 'CASH' ? (
                        <span>💵 Ajukan Pembayaran Tunai di Kasir</span>
                      ) : (
                        <span>{lang === 'EN' ? 'I Have Paid (Confirm)' : 'Saya Sudah Bayar (Konfirmasi)'}</span>
                      )}
                    </button>
                  </div>

                  {/* POP-UP MENUNGGU KASIR MEMASUKKAN KODE BAYAR TUNAI */}
                  {pendingCashOrder && (
                    <div className="absolute inset-0 z-50 bg-black/55 backdrop-blur-xs flex items-center justify-center p-5 animate-fadeIn">
                      <div className="w-full max-w-[275px] bg-white rounded-3xl p-5 shadow-2xl text-center border border-amber-200 space-y-3">
                        <div className="w-14 h-14 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mx-auto shadow-xs text-2xl relative">
                          <span>💵</span>
                          <span className="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full bg-amber-500 animate-ping"></span>
                        </div>
                        <div>
                          <span className="text-[9px] font-bold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                            ⏳ Menunggu Verifikasi Kasir
                          </span>
                          <h4 className="text-sm font-extrabold text-black mt-1.5">Bayar di Kasir Ruang Rasa</h4>
                          <p className="text-[10px] text-stone-500 mt-0.5">Pesanan #{pendingCashOrder.id} • {formatRp(pendingCashOrder.total)}</p>
                        </div>

                        <div className="bg-stone-50 border-2 border-dashed border-brand-gold rounded-2xl p-3">
                          <p className="text-[9px] font-bold text-stone-500 uppercase tracking-wider mb-1">Sebutkan / Tunjukkan Kode Ini:</p>
                          <p className="font-mono font-black text-xl text-stone-900 tracking-wider">{pendingCashOrder.kodeBayar}</p>
                        </div>

                        <p className="text-[10px] text-stone-600 leading-relaxed">
                          Menunggu kasir menginput kode di atas pada sistem POS. Halaman ini akan otomatis berubah menjadi <strong>Berhasil</strong> setelah kasir memverifikasi!
                        </p>

                        <button
                          type="button"
                          onClick={() => {
                            setPendingCashOrder(null);
                            setCurrentScreen('order');
                          }}
                          className="w-full py-2.5 rounded-xl bg-stone-900 text-white font-bold text-xs hover:bg-stone-800 transition"
                        >
                          Lihat Antrean di Pesanan Saya ›
                        </button>
                      </div>
                    </div>
                  )}

                  {/* POP-UP PESANAN BERHASIL (SETELAH BAYAR) */}
                  {popupOrderSuccess && (
                    <div className="absolute inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-6 animate-fadeIn">
                      <div className="w-full max-w-[260px] bg-white rounded-3xl p-5 shadow-2xl text-center border border-stone-200">
                        <div className="w-14 h-14 rounded-full bg-[#22C55E] text-white flex items-center justify-center mx-auto mb-3 shadow-md text-2xl font-bold">✓</div>
                        <h4 className="text-base font-extrabold text-black mb-1">{lang === 'EN' ? 'Payment & Order Successful!' : 'Pesanan & Bayar Berhasil!'}</h4>
                        <p className="text-[11px] text-stone-600 mb-3 leading-relaxed">
                          {lang === 'EN' ? `Payment via ` : `Pembayaran via `}<strong>{selectedPayment.nama}</strong>{lang === 'EN' ? ` verified. Brewing your order now!` : ` telah diverifikasi. Pesananmu segera diracik!`}
                        </p>
                        {lastEarnedPoints.pts > 0 && (
                          <div className="bg-amber-50 border border-brand-gold/40 rounded-2xl p-2.5 mb-3 text-[10px] font-bold text-amber-900">
                            🪙 {lang === 'EN' ? `Earned +${lastEarnedPoints.pts} Rasa Points & +${lastEarnedPoints.xp} XP!` : `Kamu dapat +${lastEarnedPoints.pts} Rasa Point & +${lastEarnedPoints.xp} XP!`}
                          </div>
                        )}
                        <button 
                          onClick={() => {
                            setPopupOrderSuccess(false);
                            setCurrentScreen('order');
                          }}
                          className="w-full py-2.5 rounded-xl bg-[#22C55E] text-white font-bold text-xs hover:bg-emerald-600 transition"
                        >
                          {lang === 'EN' ? 'View My Orders' : 'Lihat Pesanan Saya'}
                        </button>
                      </div>
                    </div>
                  )}

                </div>
              )}

              {/* ============================================================== */}
              {/* 11. HALAMAN ORDER (Ongoing & History)                           */}
              {/* ============================================================== */}
              {currentScreen === 'order' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 border-b border-stone-100 flex-shrink-0">
                    <div className="flex justify-between items-center mb-2">
                      <h3 className="text-sm font-extrabold text-black">{t('nav_order')}</h3>
                      <button onClick={toggleLang} className="text-[10px] font-bold text-stone-500 border border-stone-200 rounded-full px-2.5 py-0.5 bg-white hover:bg-stone-50 transition cursor-pointer shadow-2xs select-none">
                        <span className={lang === 'ID' ? 'text-stone-900 font-black' : 'text-stone-400 font-medium'}>ID</span>
                        <span className="text-stone-300 mx-1">|</span>
                        <span className={lang === 'EN' ? 'text-stone-900 font-black' : 'text-stone-400 font-medium'}>EN</span>
                      </button>
                    </div>
                    
                    <div className="flex border-b border-stone-200">
                      <button onClick={() => setActiveOrderTab('Ongoing')} className={`flex-1 pb-2 text-xs font-bold transition relative ${activeOrderTab === 'Ongoing' ? 'text-black' : 'text-stone-400'}`}>
                        {t('ongoing')} ({customerOrders.filter(o => o.status !== 'Selesai').length})
                        {activeOrderTab === 'Ongoing' && <div className="absolute bottom-0 inset-x-4 h-0.5 bg-brand-mint"></div>}
                      </button>

                      <button onClick={() => setActiveOrderTab('History')} className={`flex-1 pb-2 text-xs font-bold transition relative ${activeOrderTab === 'History' ? 'text-black' : 'text-stone-400'}`}>
                        {t('history')} ({customerOrders.filter(o => o.status === 'Selesai').length})
                        {activeOrderTab === 'History' && <div className="absolute bottom-0 inset-x-4 h-0.5 bg-brand-mint"></div>}
                      </button>
                    </div>
                  </header>

                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar flex flex-col items-center pb-20">
                    {customerOrders.filter(o => activeOrderTab === 'Ongoing' ? o.status !== 'Selesai' : o.status === 'Selesai').length === 0 ? (
                      <div className="my-auto text-center">
                        <div className="w-20 h-20 rounded-full bg-[#F8DE9A] flex items-center justify-center mx-auto mb-3 text-3xl">🛍️</div>
                        <h4 className="text-sm font-bold text-black mb-1">{activeOrderTab === 'Ongoing' ? t('no_ongoing') : t('no_history')}</h4>
                        <p className="text-[10px] text-stone-500 mb-4 max-w-[200px]">{lang === 'EN' ? 'You can browse delicious coffees & toasts now' : 'kamu bisa pesan kopi & toast lezat favoritmu sekarang'}</p>
                        <button onClick={() => setCurrentScreen('menu')} className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-xs px-5 py-2.5 rounded-full shadow-xs">{t('explore_menu')}</button>
                      </div>
                    ) : (
                      <div className="w-full space-y-3">
                        {activeOrderTab === 'History' && customerOrders.filter(o => o.status === 'Selesai').length > 0 && (
                          <div className="w-full flex justify-between items-center px-1 mb-1">
                            <span className="text-[10px] text-stone-500 font-medium">{lang === 'EN' ? `History (${customerOrders.filter(o => o.status === 'Selesai').length} orders)` : `Riwayat (${customerOrders.filter(o => o.status === 'Selesai').length} pesanan)`}</span>
                            <button 
                              onClick={handleClearAllHistory}
                              className="text-[10px] text-red-500 hover:text-red-700 font-bold bg-red-50 hover:bg-red-100 px-2 py-0.5 rounded-lg border border-red-200 transition flex items-center gap-1"
                            >
                              <span>🗑️</span> {t('clear_history')}
                            </button>
                          </div>
                        )}
                        {customerOrders.filter(o => activeOrderTab === 'Ongoing' ? o.status !== 'Selesai' : o.status === 'Selesai').map(ord => (
                          <div key={ord.id} className="bg-stone-50 border border-stone-200 rounded-2xl p-4 text-left shadow-xs relative">
                            <div className="flex justify-between items-center mb-1.5">
                              <span className="text-xs font-black text-black">{ord.id}</span>
                              <div className="flex items-center gap-1.5">
                                <span className={`text-[9px] font-bold px-2 py-0.5 rounded-full ${ord.status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-brand-mintSoft text-emerald-900'}`}>
                                  {ord.status === 'Selesai' ? t('order_completed') : (ord.status === 'Sedang Diracik' ? t('order_brewing') : (ord.status === 'Siap Diambil' ? t('order_ready') : ord.status))}
                                </span>
                                {activeOrderTab === 'History' && (
                                  <button 
                                    onClick={(e) => {
                                      e.stopPropagation();
                                      handleDeleteHistoryOrder(ord.id);
                                    }}
                                    className="w-5 h-5 rounded-full hover:bg-red-100 text-stone-400 hover:text-red-500 flex items-center justify-center text-[10px] transition"
                                    title="Hapus riwayat pesanan ini"
                                  >
                                    🗑️
                                  </button>
                                )}
                              </div>
                            </div>
                            <p className="text-[10px] text-stone-600 font-medium">📍 {ord.tujuan} • {ord.tanggal}</p>
                            <p className="text-[10px] text-brand-goldDark font-semibold">{lang === 'EN' ? 'Payment:' : 'Bayar:'} {ord.metodeBayar} ({ord.statusBayar})</p>
                            {ord.statusBayar?.includes('MENUNGGU') && ord.kodeBayar && (
                              <div className="mt-1.5 bg-amber-50 border border-amber-200 rounded-xl px-2.5 py-1.5 flex items-center justify-between">
                                <span className="text-[9px] font-bold text-amber-800">💵 Kode Bayar Kasir:</span>
                                <span className="font-mono font-black text-xs text-stone-900">{ord.kodeBayar}</span>
                              </div>
                            )}
                            
                            <div className="my-2 border-t border-stone-200 pt-1.5 space-y-1">
                              {ord.items.map((it, idx) => (
                                <div key={idx} className="flex justify-between text-[10px] text-stone-700">
                                  <span>{it.qty}x {it.nama}</span>
                                  <span className="font-bold">{formatRp(it.hargaSatuan * it.qty)}</span>
                                </div>
                              ))}
                            </div>

                            <div className="flex justify-between items-center pt-2 border-t border-stone-200">
                              <span className="text-xs font-extrabold text-black">{t('total_pay')}: {formatRp(ord.total)}</span>
                              {activeOrderTab === 'Ongoing' ? (
                                ord.statusBayar?.includes('MENUNGGU') ? (
                                  <span className="bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[10px] px-2.5 py-1 rounded-lg">
                                    ⏳ Menunggu Kasir
                                  </span>
                                ) : (
                                  <button 
                                    onClick={() => {
                                      setOrders(prev => prev.map(x => x.id === ord.id ? { ...x, status: 'Selesai' } : x));
                                      showToast(lang === 'EN' ? "Order completed! Please rate it in History tab." : "Pesanan selesai! Silakan beri penilaian di tab History.");
                                    }}
                                    className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-[10px] px-3 py-1.5 rounded-lg transition shadow-xs"
                                  >
                                    {t('confirm_finish')}
                                  </button>
                                )
                              ) : (
                                ord.rated ? (
                                  <button 
                                    disabled
                                    className="bg-stone-200 text-stone-500 font-bold text-[10px] px-3 py-1.5 rounded-lg flex items-center gap-1 cursor-not-allowed border border-stone-300 select-none shadow-2xs opacity-80"
                                    title="Pesanan ini sudah diberi penilaian"
                                  >
                                    <span className="text-amber-500 font-black">★</span> {ord.rating || 5}.0 ({t('rated')})
                                  </button>
                                ) : (
                                  <button 
                                    onClick={() => {
                                      setSelectedOrderForRating(ord);
                                      setRatingStars(0);
                                      setRatingTags([]);
                                      setRatingSuggestion('');
                                      setPopupRating(true);
                                    }}
                                    className="bg-brand-gold hover:bg-brand-goldDark text-stone-900 font-bold text-[10px] px-3 py-1.5 rounded-lg flex items-center gap-1 shadow-xs transition"
                                  >
                                    <span>⭐</span> {t('rate_order')}
                                  </button>
                                )
                              )}
                            </div>
                          </div>
                        ))}
                      </div>
                    )}
                  </div>

                  <BottomNavbar active="order" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {/* ============================================================== */}
              {/* 12. HALAMAN PROFIL                                             */}
              {/* ============================================================== */}
              {currentScreen === 'profile' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex items-center justify-between">
                    <div className="flex items-center gap-1">
                      <span className="text-xl font-black text-brand-mint tracking-wider font-poppins">RASA</span>
                      <span className="w-2 h-2 rounded-full bg-brand-mint"></span>
                    </div>
                    <button onClick={toggleLang} className="text-[11px] font-bold text-stone-500 border border-stone-200 rounded-full px-2.5 py-1 bg-white hover:bg-stone-50 transition cursor-pointer shadow-2xs select-none">
                      <span className={lang === 'ID' ? 'text-stone-900 font-black' : 'text-stone-400 font-medium'}>ID</span>
                      <span className="text-stone-300 mx-1">|</span>
                      <span className={lang === 'EN' ? 'text-stone-900 font-black' : 'text-stone-400 font-medium'}>EN</span>
                    </button>
                  </header>

                  <div className="px-5 py-2 flex-1 overflow-y-auto no-scrollbar space-y-3 pb-20">
                    <div onClick={() => setEditProfileOpen(true)} className="bg-white border border-stone-200 rounded-2xl p-3 flex items-center justify-between shadow-xs cursor-pointer hover:border-brand-mint">
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-stone-900 text-white flex items-center justify-center font-bold text-xs">👤</div>
                        <div><h4 className="text-xs font-bold text-black">{user.nama || (lang === 'EN' ? 'New Customer' : 'Pelanggan Baru')}</h4><p className="text-[10px] text-stone-500 font-mono">{user.phone || (lang === 'EN' ? 'Not Logged In' : 'Belum Masuk Akun')}</p></div>
                      </div>
                      <span className="text-xs text-stone-400">✏️</span>
                    </div>

                    <div onClick={() => setCurrentScreen('referral')} className="bg-[#F8DE9A] rounded-2xl p-3 flex items-center justify-between cursor-pointer shadow-xs hover:brightness-105">
                      <div>
                        <p className="text-[9px] font-bold text-stone-800">{lang === 'EN' ? 'Invite friends and get 50% Voucher' : 'Undang teman dan dapatkan Voucher 50%'}</p>
                        <p className="text-sm font-black text-black tracking-wider">{user.referralCode || 'HAI6J5'} <span className="text-xs font-normal">📋</span></p>
                      </div>
                      <span className="text-lg">🤝</span>
                    </div>

                    <div className="bg-white border border-stone-200 rounded-2xl divide-y divide-stone-100 shadow-xs">
                      <button onClick={() => setCurrentScreen('langganan')} className="w-full p-3 flex items-center justify-between text-left hover:bg-stone-50">
                        <div className="flex items-center gap-2.5"><span className="text-xs">⭐</span><span className="text-xs font-bold text-black">{t('subscriptions')}</span></div>
                        <span className="text-stone-400 text-xs">›</span>
                      </button>
                      <button onClick={() => setCurrentScreen('order')} className="w-full p-3 flex items-center justify-between text-left hover:bg-stone-50">
                        <div className="flex items-center gap-2.5"><span className="text-xs">📖</span><span className="text-xs font-bold text-black">{lang === 'EN' ? 'Order History' : 'Riwayat Pesanan'}</span></div>
                        <span className="text-stone-400 text-xs">›</span>
                      </button>
                      <button onClick={() => setCurrentScreen('loyalty')} className="w-full p-3 flex items-center justify-between text-left hover:bg-stone-50">
                        <div className="flex items-center gap-2.5"><span className="text-xs">☕</span><span className="text-xs font-bold text-black">Loyalty Membership</span></div>
                        <span className="text-stone-400 text-xs">›</span>
                      </button>
                      <button onClick={() => setCurrentScreen('voucher')} className="w-full p-3 flex items-center justify-between text-left hover:bg-stone-50">
                        <div className="flex items-center gap-2.5"><span className="text-xs">🎟️</span><span className="text-xs font-bold text-black">{t('voucher_count')}</span></div>
                        <span className="text-stone-400 text-xs">›</span>
                      </button>
                      <button onClick={() => setCurrentScreen('referral')} className="w-full p-3 flex items-center justify-between text-left hover:bg-stone-50">
                        <div className="flex items-center gap-2.5"><span className="text-xs">👥</span><span className="text-xs font-bold text-black">{t('referral')}</span></div>
                        <span className="text-stone-400 text-xs">›</span>
                      </button>
                    </div>

                    <div className="bg-white border border-stone-200 rounded-2xl p-3 shadow-xs">
                      <button onClick={() => { switchCustomerSession({ nama: '', phone: '', points: 0, exp: 0, vouchers: 0, subscriber: 0, referralCode: '' }); showToast(lang === 'EN' ? 'You have logged out' : 'Anda telah logout'); setCurrentScreen('login1'); }} className="w-full flex items-center justify-between text-xs font-bold text-rose-600 pb-2 border-b border-stone-100">
                        <div className="flex items-center gap-2"><span>🚪</span><span>{t('logout')}</span></div>
                        <span className="text-stone-400">›</span>
                      </button>
                      <div className="flex items-center justify-between pt-2.5 text-xs text-stone-500">
                        <span className="text-[10px] font-medium">{lang === 'EN' ? 'Social Media' : 'Medsos'}</span>
                        <div className="flex gap-3 text-stone-700">
                          <span className="cursor-pointer" onClick={() => showToast('Instagram: @ruangrasa.id')}>📸</span>
                          <span className="cursor-pointer" onClick={() => showToast('Facebook: Ruang Rasa Coffee')}>👍</span>
                          <span className="cursor-pointer" onClick={() => showToast('X / Twitter: @ruangrasa')}>❌</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <BottomNavbar active="profile" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {/* ============================================================== */}
              {/* 13. HALAMAN QR CODE                                            */}
              {/* ============================================================== */}
              {currentScreen === 'qr' && (
                <div className="w-full h-full flex flex-col bg-[#2A2B2E] text-white overflow-hidden relative select-none">
                  <div className="px-6 pt-4 pb-2 flex-1 flex flex-col items-center justify-between">
                    <div className="w-full bg-stone-700/60 rounded-xl p-2.5 flex items-center justify-around text-center text-[10px] border border-stone-600">
                      <div><span className="text-stone-400 block text-[9px]">Kuota Scan Kamu</span><span className="font-bold">1x per Hari</span></div>
                      <div className="h-4 w-px bg-stone-600"></div>
                      <div><span className="text-stone-400 block text-[9px]">Bulanan</span><span className="font-bold">15x per Bulan</span></div>
                    </div>

                    {qrTab === 'My QR' ? (
                      <div className="flex flex-col items-center text-center my-auto">
                        <p className="text-[11px] text-stone-300 max-w-[240px] mb-4">Tunjukan QR Code ke kasir & dapatkan potensi cashback Rasa Points</p>
                        <div className="w-56 h-56 bg-white rounded-3xl p-4 shadow-2xl flex items-center justify-center">
                          <svg viewBox="0 0 100 100" className="w-full h-full fill-black">
                            <rect x="5" y="5" width="30" height="30" rx="4" fill="black"/><rect x="10" y="10" width="20" height="20" rx="2" fill="white"/><rect x="15" y="15" width="10" height="10" fill="black"/>
                            <rect x="65" y="5" width="30" height="30" rx="4" fill="black"/><rect x="70" y="10" width="20" height="20" rx="2" fill="white"/><rect x="75" y="15" width="10" height="10" fill="black"/>
                            <rect x="5" y="65" width="30" height="30" rx="4" fill="black"/><rect x="10" y="70" width="20" height="20" rx="2" fill="white"/><rect x="15" y="75" width="10" height="10" fill="black"/>
                            <rect x="45" y="45" width="10" height="10" fill="black"/><rect x="60" y="45" width="8" height="8" fill="black"/><rect x="45" y="60" width="8" height="8" fill="black"/><rect x="65" y="65" width="25" height="25" fill="black" opacity="0.9"/>
                          </svg>
                        </div>
                      </div>
                    ) : (
                      <div className="flex flex-col items-center text-center my-auto w-full">
                        <p className="text-[11px] text-stone-300 max-w-[240px] mb-4">Scan kode QR di meja (dine-in), QR di struk (join komunitas) Atau QR di merchandise</p>
                        <div className="w-56 h-56 border-2 border-stone-500 rounded-2xl relative flex flex-col items-center justify-center bg-stone-800/40">
                          <div className="absolute top-2 left-2 w-6 h-6 border-t-2 border-l-2 border-brand-mint"></div>
                          <div className="absolute top-2 right-2 w-6 h-6 border-t-2 border-r-2 border-brand-mint"></div>
                          <div className="absolute bottom-2 left-2 w-6 h-6 border-b-2 border-l-2 border-brand-mint"></div>
                          <div className="absolute bottom-2 right-2 w-6 h-6 border-b-2 border-r-2 border-brand-mint"></div>
                          <span className="text-xs font-bold text-stone-400 mb-2">Scan QR Code</span>
                          <button onClick={() => { setTableNo('Meja 04'); setOrderModa('Dine In'); showToast('QR Meja 04 Terhubung!'); setCurrentScreen('menu'); }} className="bg-brand-mint text-stone-900 font-bold text-[9px] px-3 py-1.5 rounded-full shadow-md hover:bg-emerald-400">
                            ⚡ Simulasikan Scan Meja 04
                          </button>
                        </div>
                      </div>
                    )}

                    <div className="w-full bg-white rounded-full p-1 flex mb-4">
                      <button onClick={() => setQrTab('My QR')} className={`flex-1 py-2 rounded-full text-xs font-bold transition ${qrTab === 'My QR' ? 'bg-[#2A2B2E] text-white shadow-xs' : 'text-stone-600'}`}>My QR</button>
                      <button onClick={() => setQrTab('Scan QR')} className={`flex-1 py-2 rounded-full text-xs font-bold transition ${qrTab === 'Scan QR' ? 'bg-[#2A2B2E] text-white shadow-xs' : 'text-stone-600'}`}>Scan QR</button>
                    </div>
                  </div>
                  <BottomNavbar active="qr" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {/* ============================================================== */}
              {/* 14. VOUCHER & REFERRAL SCREENS                                 */}
              {/* ============================================================== */}
              {currentScreen === 'voucher' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex items-center border-b border-stone-100">
                    <button onClick={() => setCurrentScreen(cartItems.length > 0 ? 'detail_pesanan' : 'home')} className="text-lg font-bold text-black mr-2">‹</button>
                    <div>
                      <h3 className="text-xs font-bold text-black">{lang === 'EN' ? 'Vouchers & Promo Discounts' : 'Voucher & Promo Diskon'}</h3>
                      <p className="text-[9px] text-stone-500">{lang === 'EN' ? 'Claim and apply discount vouchers' : 'Klaim dan gunakan voucher potongan harga'}</p>
                    </div>
                  </header>

                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar space-y-3.5 pb-20">
                    
                    {/* FORM INPUT / KLAIM KODE VOUCHER & PROMO (KODE RAHASIA TIDAK TERLIHAT) */}
                    <div className="bg-gradient-to-r from-amber-50 to-orange-50 border border-brand-gold/40 rounded-2xl p-3.5 shadow-2xs">
                      <label className="text-[11px] font-black text-stone-900 block mb-1.5">
                        🎟️ {lang === 'EN' ? 'Have a Voucher / Promo Code?' : 'Punya Kode Voucher / Promo?'}
                      </label>
                      <div className="flex gap-2">
                        <input 
                          type="text" 
                          value={inputVoucherCode} 
                          onChange={(e) => { setInputVoucherCode(e.target.value); setVoucherMsg({ text: '', type: '' }); }}
                          onKeyDown={(e) => { if (e.key === 'Enter') handleClaimOrApplyVoucher(); }}
                          placeholder={lang === 'EN' ? 'Enter your voucher / promo code...' : 'Masukkan kode voucher / promo kamu...'}
                          className="flex-1 min-w-0 bg-white text-xs px-3 py-2 rounded-xl border border-stone-300 uppercase font-mono font-bold outline-none focus:border-brand-gold placeholder:normal-case placeholder:font-sans placeholder:font-normal"
                        />
                        <button 
                          onClick={() => handleClaimOrApplyVoucher()} 
                          className="bg-[#E1B358] hover:bg-amber-500 active:scale-95 text-stone-950 font-black text-xs px-4 py-2 rounded-xl shadow-xs transition flex-shrink-0"
                        >
                          {lang === 'EN' ? 'Apply' : 'Terapkan'}
                        </button>
                      </div>

                      {voucherMsg.text && (
                        <p className={`text-[10px] font-bold mt-2 ${voucherMsg.type === 'error' ? 'text-rose-600' : (voucherMsg.type === 'warning' ? 'text-amber-700' : 'text-emerald-700')}`}>
                          {voucherMsg.text}
                        </p>
                      )}
                    </div>

                    {/* DAFTAR VOUCHER PUBLIK RUANG RASA (KODE PROMO RAHASIA DISembunyikan) */}
                    <div>
                      <div className="flex items-center justify-between mb-2">
                        <h4 className="text-xs font-bold text-stone-900">{lang === 'EN' ? 'Available Vouchers' : 'Pilihan Voucher Tersedia'}</h4>
                        <span className="text-[9px] text-stone-500">{voucherList.filter(v => v.aktif && !v.hidden && v.tipe !== 'promo' && !isVoucherUsed(v.code)).length} {lang === 'EN' ? 'Active Vouchers' : 'Voucher Aktif'}</span>
                      </div>

                      <div className="space-y-2.5">
                        {voucherList.filter(vc => vc.aktif && !vc.hidden && vc.tipe !== 'promo').length === 0 ? (
                          <div className="bg-stone-50 border border-dashed border-stone-200 rounded-2xl p-6 text-center">
                            <p className="text-xs font-bold text-stone-700 mb-1">Belum ada voucher aktif tersedia</p>
                            <p className="text-[10px] text-stone-400">Jika punya kode promo, ketik langsung pada kolom di atas.</p>
                          </div>
                        ) : voucherList.filter(vc => vc.aktif && !vc.hidden && vc.tipe !== 'promo').map((vc) => {
                          const used = isVoucherUsed(vc.code);
                          const isCurrent = appliedVoucher?.code === vc.code;
                          return (
                            <div 
                              key={vc.id || vc.code} 
                              className={`border rounded-2xl p-3.5 shadow-2xs transition flex items-center justify-between ${used ? 'bg-stone-100 border-stone-200 opacity-60' : (isCurrent ? 'bg-emerald-50 border-emerald-400 ring-1 ring-emerald-300' : 'bg-white border-stone-200 hover:border-brand-gold/60')}`}
                            >
                              <div className="flex-1 pr-2">
                                <div className="flex items-center gap-1.5 mb-1">
                                  <span className="font-mono text-[9px] font-black bg-stone-900 text-amber-300 px-1.5 py-0.5 rounded tracking-wider">
                                    {vc.code}
                                  </span>
                                  {used && (
                                    <span className="text-[8px] bg-rose-100 text-rose-700 font-bold px-2 py-0.5 rounded-full">
                                      ❌ Sudah Dipakai
                                    </span>
                                  )}
                                  {isCurrent && (
                                    <span className="text-[8px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full">
                                      ✓ Sedang Dipakai
                                    </span>
                                  )}
                                  {!used && !isCurrent && (
                                    <span className="text-[8px] bg-amber-100 text-amber-800 font-bold px-2 py-0.5 rounded-full">
                                      {vc.discPercent ? `Diskon ${vc.discPercent}%` : `Hemat ${formatRp(vc.discNominal)}`}
                                    </span>
                                  )}
                                </div>
                                <h5 className="text-xs font-bold text-black leading-tight">{vc.name}</h5>
                                <p className="text-[10px] text-stone-500 mt-0.5">
                                  {vc.sub || (vc.minOrder ? `Min. belanja ${formatRp(vc.minOrder)}` : 'Tanpa minimal belanja')}
                                </p>
                                <p className="text-[9px] text-stone-400 mt-1">
                                  {vc.exp || 'Berlaku s/d 31 Des 2026'}
                                </p>
                              </div>

                              <div className="flex-shrink-0">
                                {used ? (
                                  <button disabled className="bg-stone-300 text-stone-500 font-bold text-[10px] px-3.5 py-1.5 rounded-xl cursor-not-allowed">
                                    Terpakai
                                  </button>
                                ) : isCurrent ? (
                                  <button onClick={() => setAppliedVoucher(null)} className="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-3.5 py-1.5 rounded-xl shadow-xs transition">
                                    Lepas
                                  </button>
                                ) : (
                                  <button onClick={() => handleApplyVoucher(vc)} className="bg-[#E1B358] hover:bg-amber-500 active:scale-95 text-stone-950 font-black text-[10px] px-4 py-1.5 rounded-xl shadow-xs transition hover:brightness-105">
                                    Pakai
                                  </button>
                                )}
                              </div>
                            </div>
                          );
                        })}
                      </div>
                    </div>

                  </div>
                  <BottomNavbar active="home" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {currentScreen === 'referral' && (
                <div className="w-full h-full flex flex-col justify-between overflow-hidden relative select-none" style={{ background: 'linear-gradient(180deg, #F8DE9A 0%, #F5D68E 100%)' }}>
                  <header className="px-5 pt-3 pb-2 flex items-center justify-between">
                    <div className="flex items-center">
                      <button onClick={() => setCurrentScreen('home')} className="text-lg font-bold text-black mr-2">‹</button>
                      <h3 className="text-xs font-bold text-black">Referral</h3>
                    </div>
                    <button onClick={() => setReferralInfoOpen(true)} className="text-[10px] bg-white/40 px-2 py-0.5 rounded-full font-bold">Referral kamu ⓘ</button>
                  </header>

                  <div className="p-6 flex-1 flex flex-col items-center justify-center text-center">
                    <div className="w-48 h-36 rounded-2xl overflow-hidden shadow-xl mb-4 border-2 border-white/60">
                      <img src={IMAGES.chocoCrunchy} alt="Referral Gift" className="w-full h-full object-cover" />
                    </div>
                    <div className="bg-white/90 rounded-full px-5 py-1.5 font-bold text-xs text-stone-900 shadow-sm mb-3">Dapatkan Diskon 50%</div>
                    <p className="text-[10px] text-stone-800 leading-relaxed max-w-[240px] mb-4">Dapatkan voucher diskon setiap mengajak teman kamu menggunakan aplikasi <strong>Rasa</strong></p>
                    <div className="mb-4">
                      <p className="text-[11px] font-bold text-white mb-1.5">Bagikan Kode Referral Dibawah</p>
                      <div
                        onClick={() => {
                          const myCode = user.referralCode || 'HAI6J5';
                          if (navigator.clipboard) navigator.clipboard.writeText(myCode).catch(()=>{});
                          showToast(`Kode referral ${myCode} disalin!`);
                        }}
                        className="bg-white rounded-full px-6 py-2 font-black text-sm text-black tracking-widest inline-flex items-center gap-2 shadow-sm cursor-pointer hover:bg-stone-50"
                      >
                        <span>{user.referralCode || 'HAI6J5'}</span><span className="text-xs font-normal">📋</span>
                      </div>
                    </div>
                    <button onClick={() => setShareSheetOpen(true)} className="w-full max-w-[260px] py-3 rounded-full text-white font-bold text-xs border border-white/80 bg-white/20 backdrop-blur-xs hover:bg-white/30 transition">Share</button>
                  </div>

                  {shareSheetOpen && (
                    <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end animate-fadeIn">
                      <div className="w-full bg-[#1C1917] text-white rounded-t-3xl p-5 shadow-2xl">
                        <h4 className="text-xs font-bold text-center mb-4">Share ke Media Sosial</h4>
                        <div className="grid grid-cols-4 gap-3 text-center text-[10px] mb-4">
                          {[
                            { icon: '💬', label: 'WhatsApp', color: 'bg-emerald-500' },
                            { icon: '📸', label: 'Instagram', color: 'bg-pink-600' },
                            { icon: '✈️', label: 'Telegram', color: 'bg-sky-500' },
                            { icon: '👍', label: 'Facebook', color: 'bg-blue-600' }
                          ].map((app, i) => (
                            <div key={i} onClick={() => { showToast(`Tautan dikirim ke ${app.label}!`); setShareSheetOpen(false); }} className="cursor-pointer hover:scale-105 transition">
                              <div className={`w-10 h-10 rounded-xl ${app.color} mx-auto flex items-center justify-center text-lg mb-1`}>{app.icon}</div>
                              <span>{app.label}</span>
                            </div>
                          ))}
                        </div>
                        <button onClick={() => setShareSheetOpen(false)} className="w-full py-2.5 rounded-xl bg-stone-800 text-stone-300 font-bold text-xs">Batal</button>
                      </div>
                    </div>
                  )}

                  {referralInfoOpen && (
                    <div className="absolute inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-end animate-fadeIn">
                      <div className="w-full bg-white rounded-t-3xl p-5 shadow-2xl text-left">
                        <div className="flex justify-between items-center mb-3"><h4 className="text-xs font-bold text-black">Cara menggunakan kode referral</h4><button onClick={() => setReferralInfoOpen(false)} className="text-stone-400">✕</button></div>
                        <div className="space-y-3 text-[11px] text-stone-700">
                          <p>1. <strong>Ajak temanmu:</strong> Bagikan kode referral <strong>{user.referralCode || 'HAI6J5'}</strong>.</p>
                          <p>2. <strong>Teman mendaftar:</strong> Teman memasukkan kode saat daftar dan langsung dapat diskon 50%.</p>
                          <p>3. <strong>Dapatkan Bonus Poin &amp; Diskon 50%:</strong> Masuk otomatis ke akun Anda.</p>
                        </div>
                      </div>
                    </div>
                  )}
                </div>
              )}

              {/* ============================================================== */}
              {/* 15. LOYALTY & RASA POINT                                       */}
              {/* ============================================================== */}
              {currentScreen === 'loyalty' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex items-center justify-between border-b border-stone-100">
                    <div className="flex items-center">
                      <button onClick={() => setCurrentScreen('home')} className="text-lg font-bold text-black mr-2">‹</button>
                      <h3 className="text-xs font-bold text-black">Loyalty Membership</h3>
                    </div>
                    <span className="text-[9px] font-bold bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full">
                      {user.exp >= 100 ? 'Master Rasa' : (user.exp >= 50 ? 'Penikmat Rasa' : 'Member Baru')}
                    </span>
                  </header>

                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar space-y-3.5 pb-20">
                    <div className="bg-[#F8DE9A] rounded-2xl p-4 flex flex-col items-center text-center shadow-xs">
                      <div className="w-14 h-14 rounded-full bg-brand-mintSoft flex items-center justify-center mb-1.5 shadow-sm text-2xl">☕</div>
                      <h4 className="text-base font-black text-black">Rasa</h4>
                      <p className="text-[10px] text-stone-700 font-semibold">{user.exp} / 100 XP</p>
                      <div className="w-36 h-1.5 bg-stone-200 rounded-full mt-2 overflow-hidden">
                        <div className="h-full bg-brand-mint transition-all" style={{ width: `${Math.min(100, user.exp)}%` }}></div>
                      </div>
                      <p className="text-[9px] text-stone-700 mt-2">
                        {lang === 'EN' ? 'Buy food or drinks to earn 1 Point per Rp 1.000!' : 'Beli makanan / minuman otomatis dapat 1 Poin per Rp 1.000!'}
                      </p>
                    </div>

                    <div className="bg-white border border-stone-200 rounded-2xl p-3.5 flex items-center justify-between shadow-xs">
                      <div className="flex items-center gap-2.5">
                        <div className="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center text-lg">🪙</div>
                        <div>
                          <p className="text-[10px] text-stone-500 font-bold">Rasa Point</p>
                          <p className="text-base font-black text-black">{user.points} <span className="text-[10px] font-bold text-stone-500">{lang === 'EN' ? 'Pts' : 'Poin'}</span></p>
                        </div>
                      </div>
                      <button onClick={() => setCurrentScreen('rasa_point')} className="bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-[10px] px-3 py-1.5 rounded-lg shadow-2xs">
                        {lang === 'EN' ? 'History' : 'Riwayat'}
                      </button>
                    </div>

                    {/* TUKAR POIN DENGAN VOUCHER */}
                    <div>
                      <div className="flex items-center justify-between mb-2">
                        <h5 className="text-xs font-extrabold text-black flex items-center gap-1">
                          <span>🎁</span>
                          <span>{lang === 'EN' ? 'Redeem Points for Vouchers' : 'Tukar Poin jadi Voucher'}</span>
                        </h5>
                        <span className="text-[9px] text-stone-500">{pointRewards.filter(rw => rw.aktif !== false).length} {lang === 'EN' ? 'Rewards' : 'Pilihan'}</span>
                      </div>

                      <div className="space-y-2">
                        {pointRewards.filter(rw => rw.aktif !== false).map(rw => {
                          const canRedeem = (user.points || 0) >= rw.cost;
                          const missing = Math.max(0, rw.cost - (user.points || 0));
                          const progress = Math.min(100, Math.round(((user.points || 0) / rw.cost) * 100));
                          return (
                            <div key={rw.id} className={`rounded-2xl border p-3 shadow-2xs transition ${canRedeem ? 'bg-white border-brand-gold/60' : 'bg-stone-50 border-stone-200'}`}>
                              <div className="flex items-center justify-between gap-2">
                                <div className="flex-1 min-w-0">
                                  <div className="flex items-center gap-1.5 mb-0.5">
                                    <span className="text-[8px] font-black uppercase bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded-full">
                                      🪙 {rw.cost} Poin
                                    </span>
                                    <span className="text-[8px] font-bold bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded-full">
                                      {rw.badge}
                                    </span>
                                  </div>
                                  <p className="text-xs font-bold text-black truncate">{rw.name}</p>
                                  <p className="text-[9px] text-stone-500">{rw.desc}</p>
                                </div>
                                <button
                                  type="button"
                                  disabled={!canRedeem || isRedeemingPoint}
                                  onClick={() => handleRedeemPoints(rw)}
                                  className={`px-3 py-1.5 rounded-xl font-black text-[10px] flex-shrink-0 transition ${
                                    canRedeem
                                      ? 'bg-[#E1B358] hover:bg-amber-500 active:scale-95 text-stone-950 shadow-xs'
                                      : 'bg-stone-200 text-stone-500 cursor-not-allowed'
                                  }`}
                                >
                                  {canRedeem ? (lang === 'EN' ? 'Redeem' : 'Tukar') : `-${missing}`}
                                </button>
                              </div>
                              {!canRedeem && (
                                <div className="mt-2">
                                  <div className="w-full h-1 bg-stone-200 rounded-full overflow-hidden">
                                    <div className="h-full bg-brand-gold" style={{ width: `${progress}%` }}></div>
                                  </div>
                                  <p className="text-[8px] text-stone-400 mt-0.5">
                                    {lang === 'EN' ? `Collect ${missing} more points to unlock` : `Kumpulkan ${missing} poin lagi untuk tukar voucher ini`}
                                  </p>
                                </div>
                              )}
                            </div>
                          );
                        })}
                      </div>
                    </div>

                    {/* VOUCHER HASIL TUKAR POIN & REWARDS KAMU */}
                    <div>
                      <h5 className="text-xs font-bold text-black mb-2">
                        {lang === 'EN' ? 'Your Redeemed Rewards' : 'Rewards & Voucher Poin Kamu'}
                      </h5>
                      <div className="space-y-2">
                        {redeemedRewards.filter(rv => !isVoucherUsed(rv.code)).map(rv => (
                          <div key={rv.code} className="bg-amber-50/80 border border-brand-gold/50 rounded-2xl p-3 flex justify-between items-center">
                            <div className="pr-2">
                              <div className="flex items-center gap-1.5 mb-0.5">
                                <span className="font-mono text-[9px] font-black bg-stone-900 text-amber-300 px-1.5 py-0.5 rounded">{rv.code}</span>
                                <span className="text-[8px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded-full">Siap Pakai</span>
                              </div>
                              <p className="text-xs font-bold text-black">{rv.name}</p>
                              <p className="text-[9px] text-stone-500">{rv.sub}</p>
                            </div>
                            <button
                              onClick={() => handleApplyVoucher(rv)}
                              className="text-[10px] bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold px-3 py-1.5 rounded-xl shadow-2xs flex-shrink-0"
                            >
                              {lang === 'EN' ? 'Use' : 'Gunakan'}
                            </button>
                          </div>
                        ))}

                        <div className="bg-brand-mintSoft/50 border border-brand-mint rounded-2xl p-3 flex justify-between items-center">
                          <div>
                            <p className="text-xs font-bold text-black">Referral Benefit</p>
                            <p className="text-[10px] text-stone-600">Diskon 50% Maks. 20k</p>
                          </div>
                          <button
                            onClick={() => setCurrentScreen('referral')}
                            className="text-[9px] bg-white border border-brand-mint font-bold px-2.5 py-1 rounded-lg hover:bg-emerald-50"
                          >
                            {lang === 'EN' ? 'Invite' : 'Ajak Teman'}
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <BottomNavbar active="home" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {currentScreen === 'rasa_point' && (
                <div className="w-full h-full flex flex-col bg-white overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 flex items-center justify-between border-b border-stone-100">
                    <div className="flex items-center">
                      <button onClick={() => setCurrentScreen('loyalty')} className="text-lg font-bold text-black mr-2">‹</button>
                      <h3 className="text-xs font-bold text-black">History Rasa Point</h3>
                    </div>
                    <button onClick={() => setCurrentScreen('loyalty')} className="text-[10px] font-bold text-brand-goldDark underline">
                      {lang === 'EN' ? 'Redeem Points ›' : 'Tukar Poin ›'}
                    </button>
                  </header>

                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar space-y-3 pb-20">
                    <div className="bg-gradient-to-r from-amber-50 to-yellow-50 border border-brand-gold/40 rounded-2xl p-4 flex items-center justify-between shadow-2xs">
                      <div className="flex items-center gap-3">
                        <div className="w-12 h-12 rounded-full bg-yellow-400 flex items-center justify-center shadow-sm text-xl">🪙</div>
                        <div>
                          <p className="text-[10px] text-stone-600 font-bold">{lang === 'EN' ? 'Your Total Points' : 'Total Rasa Point Kamu'}</p>
                          <h4 className="text-lg font-black text-black">{user.points} {lang === 'EN' ? 'Points' : 'Poin'}</h4>
                        </div>
                      </div>
                      <button onClick={() => setCurrentScreen('loyalty')} className="bg-[#E1B358] hover:bg-amber-500 text-stone-950 font-black text-[10px] px-3 py-2 rounded-xl shadow-xs">
                        🎁 {lang === 'EN' ? 'Redeem' : 'Tukar Voucher'}
                      </button>
                    </div>

                    <div>
                      <h5 className="text-xs font-bold text-stone-900 mb-2">
                        {lang === 'EN' ? 'Point Transactions' : 'Riwayat Perolehan & Penukaran Poin'}
                      </h5>
                      {pointHistory.length === 0 ? (
                        <div className="text-center py-8 bg-stone-50 rounded-2xl border border-dashed border-stone-200 px-4">
                          <p className="text-xs font-bold text-stone-700 mb-1">
                            {lang === 'EN' ? 'No point activity yet' : 'Belum ada transaksi poin'}
                          </p>
                          <p className="text-[10px] text-stone-500 mb-3">
                            {lang === 'EN' ? 'Order food or drinks to automatically collect Rasa Points!' : 'Pesan makanan atau minuman untuk langsung mengumpulkan Rasa Point!'}
                          </p>
                          <button onClick={() => setCurrentScreen('menu')} className="bg-brand-mint text-stone-900 font-bold text-xs px-4 py-2 rounded-full shadow-xs">
                            {lang === 'EN' ? 'Order Now' : 'Pesan Sekarang'}
                          </button>
                        </div>
                      ) : (
                        <div className="space-y-2">
                          {pointHistory.map((ph, idx) => {
                            const isEarn = ph.tipe === 'EARN' || Number(ph.poin) > 0;
                            return (
                              <div key={ph.id || idx} className="bg-white border border-stone-200 rounded-xl p-3 flex items-center justify-between shadow-2xs">
                                <div className="flex items-center gap-2.5 min-w-0 pr-2">
                                  <span className={`w-8 h-8 rounded-xl flex items-center justify-center text-sm flex-shrink-0 ${isEarn ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'}`}>
                                    {isEarn ? '🛒' : '🎟️'}
                                  </span>
                                  <div className="min-w-0">
                                    <p className="text-[11px] font-bold text-stone-900 truncate">{ph.keterangan}</p>
                                    <p className="text-[9px] text-stone-400">{ph.waktu || 'Baru saja'}</p>
                                  </div>
                                </div>
                                <span className={`font-black text-xs flex-shrink-0 ${isEarn ? 'text-emerald-600' : 'text-rose-600'}`}>
                                  {isEarn ? `+${Math.abs(ph.poin)}` : `-${Math.abs(ph.poin)}`} Poin
                                </span>
                              </div>
                            );
                          })}
                        </div>
                      )}
                    </div>
                  </div>
                  <BottomNavbar active="home" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {currentScreen === 'langganan' && (
                <div className="w-full h-full flex flex-col bg-[#F9FAFB] overflow-hidden relative select-none">
                  <header className="px-5 pt-3 pb-2 bg-white border-b border-stone-100 flex-shrink-0">
                    <div className="flex items-center justify-between mb-2">
                      <div className="flex items-center">
                        <button onClick={() => setCurrentScreen('home')} className="text-lg font-bold text-black mr-2">‹</button>
                        <div>
                          <h3 className="text-xs font-bold text-black">Langganan & Pass</h3>
                          <p className="text-[9px] text-stone-400">Hemat tiap hari bareng Ruang Rasa Pass</p>
                        </div>
                      </div>
                      {activeSubscriptions.length > 0 && (
                        <span className="text-[9px] bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded-full">
                          ⭐ {activeSubscriptions.length} Aktif
                        </span>
                      )}
                    </div>
                    <div className="flex text-center text-xs border-b border-stone-200">
                      <button
                        onClick={() => setLanggananTab('Pencarian')}
                        className={`flex-1 pb-2 font-bold transition ${langgananTab === 'Pencarian' ? 'text-black border-b-2 border-brand-mint' : 'text-stone-400'}`}
                      >
                        Katalog Paket
                      </button>
                      <button
                        onClick={() => setLanggananTab('Saya')}
                        className={`flex-1 pb-2 font-bold transition flex items-center justify-center gap-1.5 ${langgananTab === 'Saya' ? 'text-black border-b-2 border-brand-mint' : 'text-stone-400'}`}
                      >
                        <span>Langganan saya</span>
                        {activeSubscriptions.length > 0 && (
                          <span className="bg-brand-mint text-stone-900 text-[9px] font-black px-1.5 py-0.2 rounded-full">
                            {activeSubscriptions.length}
                          </span>
                        )}
                      </button>
                    </div>
                  </header>

                  <div className="p-4 flex-1 overflow-y-auto no-scrollbar pb-24 space-y-3">
                    {langgananTab === 'Pencarian' ? (
                      <>
                        {/* Banner Intro Katalog */}
                        <div className="bg-gradient-to-r from-[#0F2F24] via-[#174636] to-[#1E5643] rounded-2xl p-3.5 text-white shadow-sm relative overflow-hidden">
                          <div className="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-brand-mint/15 blur-sm"></div>
                          <div className="flex items-start justify-between gap-2">
                            <div>
                              <span className="inline-block text-[9px] font-bold bg-brand-mint text-stone-900 px-2 py-0.5 rounded-full mb-1.5">
                                ✨ Member Pass Hemat s/d 55%
                              </span>
                              <h4 className="text-xs font-extrabold leading-snug">Minum Kopi & Makan Lebih Hemat Setiap Hari!</h4>
                              <p className="text-[10px] text-emerald-100/85 mt-1 leading-relaxed">
                                Pilih paket langganan bulanan atau bundling cup, langsung aktif & siap diklaim di menu atau checkout.
                              </p>
                            </div>
                          </div>
                        </div>

                        {/* Daftar Kartu Paket Langganan */}
                        <div className="space-y-3">
                          {subscriptionPackages.filter(p => p.aktif !== false).length === 0 ? (
                            <div className="bg-white rounded-2xl border border-stone-200 p-6 text-center shadow-xs">
                              <div className="w-12 h-12 rounded-full bg-stone-100 flex items-center justify-center mx-auto mb-2 text-xl">⭐</div>
                              <h5 className="text-xs font-bold text-stone-800 mb-1">Belum ada paket membership tersedia</h5>
                              <p className="text-[10px] text-stone-500">Nantikan paket langganan hemat terbaru dari Ruang Rasa.</p>
                            </div>
                          ) : subscriptionPackages.filter(p => p.aktif !== false).map(pkg => {
                            const savePct = pkg.hargaCoret > pkg.hargaPaket ? Math.round(((pkg.hargaCoret - pkg.hargaPaket) / pkg.hargaCoret) * 100) : 0;
                            const alreadyActive = activeSubscriptions.find(s => s.packageId === pkg.packageId);
                            const discountBadgeText = pkg.discPercent > 0
                              ? `Diskon ${pkg.discPercent}%`
                              : pkg.discNominal > 0
                                ? `Potongan ${formatRp(pkg.discNominal)}`
                                : pkg.freeDelivery
                                  ? 'Gratis Ongkir'
                                  : 'Harga Member';
                            return (
                              <div key={pkg.packageId} className={`bg-white rounded-2xl border shadow-xs p-3.5 transition ${pkg.packageId === 'SUB_PASS' ? 'border-emerald-300 ring-1 ring-emerald-100' : 'border-stone-200'}`}>
                                <div className="flex items-start justify-between gap-2 mb-2">
                                  <div>
                                    <div className="flex items-center gap-1.5 flex-wrap mb-1">
                                      <span className={`text-[9px] font-bold px-2 py-0.5 rounded-full ${pkg.packageId === 'SUB_PASS' ? 'bg-amber-100 text-amber-800' : 'bg-brand-mintSoft text-emerald-800'}`}>
                                        {pkg.badge}
                                      </span>
                                      <span className="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-600 text-white">
                                        🎟️ {discountBadgeText}
                                      </span>
                                      {savePct > 0 && (
                                        <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600">
                                          Hemat Paket {savePct}%
                                        </span>
                                      )}
                                      {pkg.freeDelivery && (
                                        <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-sky-50 text-sky-700">
                                          🚚 Gratis Ongkir
                                        </span>
                                      )}
                                    </div>
                                    <h4 className="text-sm font-extrabold text-stone-900">{pkg.name}</h4>
                                  </div>
                                  <div className="text-right flex-shrink-0">
                                    <p className="text-[10px] text-stone-400 line-through font-medium">{formatRp(pkg.hargaCoret)}</p>
                                    <p className="text-sm font-black text-emerald-700 leading-tight">
                                      {formatRp(pkg.hargaPaket)}
                                      <span className="text-[9px] font-semibold text-stone-500">{pkg.periodLabel}</span>
                                    </p>
                                  </div>
                                </div>

                                {/* Keuntungan Voucher yang Didapat (Selalu Tampil Jelas) */}
                                <div className="bg-gradient-to-r from-emerald-50 to-brand-mintSoft/70 border border-emerald-200 rounded-xl px-3 py-2 mb-2 flex items-center justify-between gap-2">
                                  <div className="flex items-center gap-2">
                                    <span className="text-base">🎟️</span>
                                    <div>
                                      <p className="text-[8px] font-bold text-emerald-700 uppercase tracking-wider">Keuntungan Voucher Didapat</p>
                                      <p className="text-[11px] font-black text-stone-900">
                                        {pkg.discPercent > 0
                                          ? `Diskon ${pkg.discPercent}% / ${pkg.kuotaUnit}`
                                          : pkg.discNominal > 0
                                            ? `Potongan ${formatRp(pkg.discNominal)} / ${pkg.kuotaUnit}`
                                            : 'Bebas Ongkir'}
                                        {pkg.freeDelivery && (pkg.discPercent > 0 || pkg.discNominal > 0) ? ' + Gratis Ongkir' : ''}
                                      </p>
                                    </div>
                                  </div>
                                  <span className="text-[10px] font-extrabold bg-white text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-lg flex-shrink-0">
                                    {pkg.kuotaTotal}x Klaim
                                  </span>
                                </div>

                                {pkg.benefitText && (
                                  <p className="text-[10px] font-medium text-stone-600 bg-stone-50 border border-stone-100 rounded-xl px-2.5 py-1.5 mb-2.5">
                                    🎁 {pkg.benefitText}
                                  </p>
                                )}

                                {/* Masa Berlaku & Kuota */}
                                <div className="grid grid-cols-2 gap-2 mb-2.5 text-[10px]">
                                  <div className="bg-emerald-50/70 border border-emerald-100 rounded-xl px-2.5 py-1.5 flex items-center gap-1.5">
                                    <span>⏳</span>
                                    <div>
                                      <p className="text-[8px] text-stone-500">Masa Berlaku</p>
                                      <p className="font-bold text-stone-800">Berlaku {pkg.durationDays} hari</p>
                                    </div>
                                  </div>
                                  <div className="bg-amber-50/70 border border-amber-100 rounded-xl px-2.5 py-1.5 flex items-center gap-1.5">
                                    <span>🎫</span>
                                    <div>
                                      <p className="text-[8px] text-stone-500">Total Kuota</p>
                                      <p className="font-bold text-stone-800">{pkg.kuotaTotal} {pkg.kuotaUnit}</p>
                                    </div>
                                  </div>
                                </div>

                                {/* Daftar Menu Berlaku */}
                                <div className="mb-3">
                                  <p className="text-[9px] font-bold text-stone-500 mb-1">☕ Menu yang Berlaku:</p>
                                  <p className="text-[10px] text-stone-700 leading-snug mb-1.5">{pkg.menusText}</p>
                                  <div className="flex flex-wrap gap-1">
                                    {(pkg.menuTags || []).map(tag => (
                                      <span key={tag} className="text-[9px] bg-stone-100 text-stone-700 font-semibold px-2 py-0.5 rounded-full">
                                        ✓ {tag}
                                      </span>
                                    ))}
                                  </div>
                                </div>

                                {/* Action Button */}
                                {alreadyActive ? (
                                  <div className="flex items-center gap-2">
                                    <button
                                      onClick={() => handleUseSubscription(alreadyActive, 'menu')}
                                      className="flex-1 bg-brand-mint text-stone-900 font-bold text-xs py-2.5 rounded-xl shadow-xs hover:brightness-95 transition"
                                    >
                                      ⚡ Gunakan Paket ({alreadyActive.kuotaSisa}/{alreadyActive.kuotaTotal} {alreadyActive.kuotaUnit})
                                    </button>
                                    <button
                                      onClick={() => openSubCheckout(pkg)}
                                      className="px-3 py-2.5 rounded-xl border border-stone-200 text-[10px] font-bold text-stone-700 hover:bg-stone-50"
                                    >
                                      + Beli
                                    </button>
                                  </div>
                                ) : (
                                  <button
                                    onClick={() => openSubCheckout(pkg)}
                                    className="w-full bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs py-2.5 rounded-xl shadow-xs transition flex items-center justify-center gap-1.5"
                                  >
                                    <span>🛒 Beli Paket Sekarang</span>
                                    <span className="text-brand-mint">• {formatRp(pkg.hargaPaket)}</span>
                                  </button>
                                )}
                              </div>
                            );
                          })}
                        </div>
                      </>
                    ) : (
                      <>
                        {/* TAB LANGGANAN SAYA */}
                        {activeSubscriptions.length === 0 ? (
                          <div className="bg-white rounded-2xl border border-stone-200 p-6 text-center shadow-xs">
                            <div className="w-14 h-14 rounded-full bg-brand-mintSoft flex items-center justify-center mx-auto mb-3 text-2xl">⭐</div>
                            <h4 className="text-xs font-bold text-black mb-1">Belum ada paket langganan aktif</h4>
                            <p className="text-[10px] text-stone-500 mb-4 max-w-[230px] mx-auto leading-relaxed">
                              Aktifkan Ruang Rasa Pass atau Coffee Pass untuk nikmati diskon hingga 55% dan gratis ongkir!
                            </p>
                            <button
                              onClick={() => setLanggananTab('Pencarian')}
                              className="bg-brand-mint text-stone-900 font-bold text-xs px-5 py-2.5 rounded-full shadow-xs hover:brightness-95 transition"
                            >
                              Lihat Katalog Paket →
                            </button>
                          </div>
                        ) : (
                          <div className="space-y-3">
                            <div className="flex items-center justify-between px-0.5">
                              <h4 className="text-xs font-extrabold text-stone-900">Paket Langganan Aktif</h4>
                              <span className="text-[10px] font-semibold text-emerald-700">{activeSubscriptions.length} Paket Berjalan</span>
                            </div>

                            {activeSubscriptions.map(sub => {
                              const pct = sub.kuotaTotal > 0 ? Math.min(100, Math.round(((sub.kuotaSisa || 0) / sub.kuotaTotal) * 100)) : 0;
                              const daysLeft = getRemainingDays(sub.expiresAt);
                              const expiryLabel = formatSubExpiryDate(sub.expiresAt);
                              const isAppliedNow = appliedVoucher && appliedVoucher.subscriptionId === sub.id;

                              return (
                                <div key={sub.id} className="bg-white rounded-2xl border border-emerald-200 shadow-sm overflow-hidden">
                                  {/* Header Kartu Paket Aktif */}
                                  <div className="bg-gradient-to-r from-[#0F2F24] to-[#1D5B45] px-4 py-3 text-white flex items-start justify-between gap-2">
                                    <div>
                                      <div className="flex items-center gap-1.5 mb-1">
                                        <span className="inline-flex items-center gap-1 text-[9px] font-bold bg-emerald-400/20 border border-emerald-300/40 text-emerald-100 px-2 py-0.5 rounded-full">
                                          <span className="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span> AKTIF
                                        </span>
                                        {sub.freeDelivery && (
                                          <span className="text-[9px] font-bold bg-amber-300 text-stone-900 px-2 py-0.5 rounded-full">
                                            Gratis Ongkir
                                          </span>
                                        )}
                                      </div>
                                      <h4 className="text-sm font-extrabold">{sub.name}</h4>
                                      <p className="text-[10px] text-emerald-100/90 mt-0.5">
                                        {sub.discPercent ? `Diskon ${sub.discPercent}% setiap transaksi` : `Potongan ${formatRp(sub.discNominal)} per ${sub.kuotaUnit}`}
                                      </p>
                                    </div>
                                    <div className="text-right flex-shrink-0">
                                      <span className="inline-block text-[9px] font-bold bg-white/15 px-2 py-1 rounded-lg">
                                        Sisa {daysLeft} Hari
                                      </span>
                                    </div>
                                  </div>

                                  <div className="p-3.5 space-y-3">
                                    {/* Sisa Kuota / Voucher Progress Bar */}
                                    <div className="bg-stone-50 border border-stone-100 rounded-xl p-2.5">
                                      <div className="flex items-center justify-between text-[11px] mb-1.5">
                                        <span className="font-semibold text-stone-600">Sisa Kuota Klaim</span>
                                        <span className="font-extrabold text-emerald-700">
                                          Tersisa {sub.kuotaSisa} dari {sub.kuotaTotal} {sub.kuotaUnit}
                                        </span>
                                      </div>
                                      <div className="w-full h-2.5 bg-stone-200 rounded-full overflow-hidden">
                                        <div
                                          className="h-full bg-gradient-to-r from-brand-mint to-emerald-500 rounded-full transition-all duration-300"
                                          style={{ width: `${pct}%` }}
                                        ></div>
                                      </div>
                                      <p className="text-[9px] text-stone-500 mt-1.5">
                                        📅 Berlaku hingga <span className="font-bold text-stone-700">{expiryLabel}</span>
                                      </p>
                                    </div>

                                    {/* Menu Berlaku */}
                                    {sub.menusText && (
                                      <p className="text-[10px] text-stone-600 leading-snug">
                                        <span className="font-bold text-stone-800">Berlaku untuk:</span> {sub.menusText}
                                      </p>
                                    )}

                                    {/* Tombol Cepat */}
                                    <div className="grid grid-cols-2 gap-2 pt-0.5">
                                      <button
                                        onClick={() => handleUseSubscription(sub, 'menu')}
                                        className="bg-brand-mint hover:brightness-95 text-stone-900 font-bold text-[11px] py-2.5 px-2 rounded-xl shadow-xs transition flex items-center justify-center gap-1"
                                      >
                                        <span>☕</span>
                                        <span>{sub.kuotaUnit === 'Cup' ? 'Klaim Kopi' : 'Gunakan Sekarang'}</span>
                                      </button>
                                      <button
                                        onClick={() => handleUseSubscription(sub, cartItems.length > 0 ? 'checkout' : 'menu')}
                                        className={`font-bold text-[11px] py-2.5 px-2 rounded-xl border transition flex items-center justify-center gap-1 ${
                                          isAppliedNow
                                            ? 'bg-emerald-50 border-emerald-400 text-emerald-700'
                                            : 'bg-white border-stone-200 text-stone-800 hover:bg-stone-50'
                                        }`}
                                      >
                                        <span>{isAppliedNow ? '✓ Terpasang' : cartItems.length > 0 ? '🎟️ Pakai Checkout' : '🛍️ Pilih Menu'}</span>
                                      </button>
                                    </div>
                                  </div>
                                </div>
                              );
                            })}
                          </div>
                        )}

                        {/* Bagian Riwayat Langganan (Habis Kuota / Kedaluwarsa) */}
                        <div className="pt-2">
                          <div className="flex items-center justify-between mb-2 px-0.5">
                            <h4 className="text-xs font-bold text-stone-700">Riwayat Langganan</h4>
                            <span className="text-[10px] text-stone-400">{historySubscriptions.length} Paket</span>
                          </div>
                          {historySubscriptions.length === 0 ? (
                            <div className="bg-white/70 border border-dashed border-stone-200 rounded-2xl p-4 text-center">
                              <p className="text-[10px] text-stone-400">Belum ada paket yang habis kuota atau kedaluwarsa.</p>
                            </div>
                          ) : (
                            <div className="space-y-2">
                              {historySubscriptions.map(sub => {
                                const isQuotaEmpty = (sub.kuotaSisa || 0) <= 0;
                                const matchPkg = subscriptionPackages.find(p => p.packageId === sub.packageId && p.aktif !== false);
                                return (
                                  <div key={sub.id} className="bg-white border border-stone-200 rounded-xl p-3 flex items-center justify-between gap-2 opacity-80">
                                    <div>
                                      <div className="flex items-center gap-1.5 mb-0.5">
                                        <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-stone-100 text-stone-600">
                                          {isQuotaEmpty ? 'Kuota Habis' : 'Kedaluwarsa'}
                                        </span>
                                        <span className="text-[9px] text-stone-400">s/d {formatSubExpiryDate(sub.expiresAt)}</span>
                                      </div>
                                      <h5 className="text-xs font-bold text-stone-800">{sub.name}</h5>
                                      <p className="text-[9px] text-stone-500">
                                        Terpakai {sub.kuotaTotal - (sub.kuotaSisa || 0)} dari {sub.kuotaTotal} {sub.kuotaUnit}
                                      </p>
                                    </div>
                                    {matchPkg && (
                                      <button
                                        onClick={() => { setLanggananTab('Pencarian'); openSubCheckout(matchPkg); }}
                                        className="text-[10px] font-bold bg-stone-900 text-white px-3 py-1.5 rounded-lg flex-shrink-0 hover:bg-stone-800"
                                      >
                                        Beli Lagi
                                      </button>
                                    )}
                                  </div>
                                );
                              })}
                            </div>
                          )}
                        </div>
                      </>
                    )}
                  </div>

                  {/* PAYMENT GATEWAY E-WALLET & QRIS UNTUK MEMBERSHIP */}
                  {selectedSubToBuy && (
                    <div className="absolute inset-0 z-50 flex flex-col justify-end bg-black/55 backdrop-blur-[1px]">
                      {/* STAGE 1: PILIH E-WALLET & RINGKASAN PAKET */}
                      {subPayStage === 'summary' && (
                        <div className="w-full bg-white rounded-t-3xl p-5 shadow-2xl max-h-[88%] overflow-y-auto no-scrollbar">
                          <div className="flex items-center justify-between pb-3 border-b border-stone-100">
                            <div>
                              <span className="text-[9px] font-bold text-emerald-700 bg-brand-mintSoft px-2 py-0.5 rounded-full">Checkout Membership</span>
                              <h4 className="text-sm font-extrabold text-stone-900 mt-1">{selectedSubToBuy.name}</h4>
                            </div>
                            <button
                              onClick={() => setSelectedSubToBuy(null)}
                              className="w-7 h-7 rounded-full bg-stone-100 text-stone-600 font-bold text-xs flex items-center justify-center"
                            >
                              ✕
                            </button>
                          </div>

                          <div className="py-3 space-y-3">
                            <div className="bg-stone-50 border border-stone-200 rounded-2xl p-3 space-y-1.5 text-xs">
                              <div className="flex justify-between text-stone-500">
                                <span>Harga Normal</span>
                                <span className="line-through">{formatRp(selectedSubToBuy.hargaCoret)}</span>
                              </div>
                              <div className="flex justify-between text-emerald-700 font-bold">
                                <span>Keuntungan Voucher</span>
                                <span>
                                  {selectedSubToBuy.discPercent > 0
                                    ? `Diskon ${selectedSubToBuy.discPercent}%`
                                    : selectedSubToBuy.discNominal > 0
                                      ? `Potongan ${formatRp(selectedSubToBuy.discNominal)}`
                                      : 'Harga Spesial'}
                                  {selectedSubToBuy.freeDelivery ? ' + Gratis Ongkir' : ''}
                                </span>
                              </div>
                              <div className="flex justify-between text-stone-700 font-semibold">
                                <span>Masa Berlaku</span>
                                <span>{selectedSubToBuy.durationDays} Hari</span>
                              </div>
                              <div className="flex justify-between text-stone-700 font-semibold">
                                <span>Jatah Kuota</span>
                                <span>{selectedSubToBuy.kuotaTotal} {selectedSubToBuy.kuotaUnit}</span>
                              </div>
                              <div className="flex justify-between text-stone-700 font-semibold">
                                <span>Biaya Admin</span>
                                <span className="text-emerald-600 font-bold">Gratis (Rp 0)</span>
                              </div>
                              <div className="h-px bg-stone-200 my-1"></div>
                              <div className="flex justify-between text-sm font-black text-stone-900">
                                <span>Total Tagihan</span>
                                <span className="text-emerald-700">{formatRp(selectedSubToBuy.hargaPaket)}</span>
                              </div>
                            </div>

                            <div>
                              <div className="flex items-center justify-between mb-2">
                                <p className="text-[11px] font-bold text-stone-800">Pilih Metode Pembayaran E-Wallet</p>
                                <span className="text-[9px] text-stone-400">Otorisasi Aman</span>
                              </div>
                              <div className="space-y-2">
                                {['DANA', 'GoPay', 'OVO', 'ShopeePay', 'QRIS'].map(pm => {
                                  const cfg = EWALLET_CONFIG[pm];
                                  const bal = ewalletBalances[pm] ?? 0;
                                  const selected = subPaymentMethod === pm;
                                  return (
                                    <button
                                      key={pm}
                                      onClick={() => setSubPaymentMethod(pm)}
                                      className={`w-full p-2.5 rounded-2xl border text-left transition flex items-center justify-between ${
                                        selected
                                          ? 'border-emerald-500 bg-emerald-50/70 ring-1 ring-emerald-200'
                                          : 'border-stone-200 bg-white hover:bg-stone-50'
                                      }`}
                                    >
                                      <div className="flex items-center gap-2.5">
                                        <span className={`w-8 h-8 rounded-xl bg-gradient-to-br ${cfg.color} text-white font-black text-[10px] flex items-center justify-center shadow-xs`}>
                                          {pm === 'QRIS' ? 'QR' : pm.slice(0, 2).toUpperCase()}
                                        </span>
                                        <div>
                                          <p className="text-xs font-extrabold text-stone-900">{cfg.name}</p>
                                          <p className="text-[9px] text-stone-500">
                                            {pm === 'QRIS' ? cfg.badge : `Saldo: ${formatRp(bal)}`}
                                          </p>
                                        </div>
                                      </div>
                                      <div className="flex items-center gap-2">
                                        {bal < selectedSubToBuy.hargaPaket && pm !== 'QRIS' && (
                                          <span className="text-[8px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded">Saldo Kurang</span>
                                        )}
                                        <span className={`w-4 h-4 rounded-full border flex items-center justify-center text-[10px] ${selected ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-stone-300'}`}>
                                          {selected ? '✓' : ''}
                                        </span>
                                      </div>
                                    </button>
                                  );
                                })}
                              </div>
                            </div>

                            <button
                              onClick={() => {
                                setSubPinError('');
                                setSubPinCode('');
                                setSubPayStage('gateway');
                              }}
                              className="w-full bg-stone-900 hover:bg-stone-800 text-white font-extrabold text-xs py-3.5 rounded-2xl shadow-md transition flex items-center justify-center gap-1.5"
                            >
                              <span>Lanjut ke Pembayaran {subPaymentMethod}</span>
                              <span>→</span>
                            </button>
                          </div>
                        </div>
                      )}

                      {/* STAGE 2: LAYAR GATEWAY E-WALLET / QRIS ASLI */}
                      {subPayStage === 'gateway' && (
                        <div className="w-full h-full bg-[#F5F7FA] flex flex-col justify-between overflow-hidden">
                          {/* Branded E-Wallet Header */}
                          <div className={`bg-gradient-to-r ${(EWALLET_CONFIG[subPaymentMethod] || EWALLET_CONFIG.DANA).color} text-white px-4 pt-4 pb-5 rounded-b-3xl shadow-md flex-shrink-0`}>
                            <div className="flex items-center justify-between mb-3">
                              <button
                                onClick={() => setSubPayStage('summary')}
                                className="text-xs font-bold bg-white/15 hover:bg-white/25 px-2.5 py-1 rounded-full"
                              >
                                ‹ Ganti
                              </button>
                              <span className="text-[10px] font-extrabold tracking-wider uppercase opacity-95">
                                {(EWALLET_CONFIG[subPaymentMethod] || EWALLET_CONFIG.DANA).tag}
                              </span>
                              <div className="flex items-center gap-1 bg-black/25 px-2 py-0.5 rounded-full">
                                <span className="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-ping"></span>
                                <span className="text-[10px] font-mono font-bold">{formatSubTimer}</span>
                              </div>
                            </div>
                            <div className="flex items-end justify-between">
                              <div>
                                <p className="text-[10px] text-white/80">Pembayaran ke Merchant</p>
                                <h4 className="text-sm font-black">RUANG RASA COFFEE OFFICIAL</h4>
                              </div>
                              <div className="text-right">
                                <p className="text-[9px] text-white/80">Total Bayar</p>
                                <p className="text-base font-black">{formatRp(selectedSubToBuy.hargaPaket)}</p>
                              </div>
                            </div>
                          </div>

                          {/* Gateway Body */}
                          <div className="p-4 flex-1 overflow-y-auto no-scrollbar space-y-3">
                            {subPaymentMethod === 'QRIS' ? (
                              <div className="bg-white border border-stone-200 rounded-3xl p-4 text-center shadow-xs space-y-3">
                                <div className="flex items-center justify-between border-b border-stone-100 pb-2">
                                  <span className="text-[10px] font-extrabold text-stone-700">SCAN QRIS UNTUK BAYAR</span>
                                  <span className="text-[9px] bg-rose-600 text-white font-black px-2 py-0.5 rounded">GPN</span>
                                </div>
                                <div className="w-44 h-44 bg-white p-2.5 rounded-2xl mx-auto shadow-md border border-stone-200 flex items-center justify-center relative">
                                  <svg viewBox="0 0 100 100" className="w-full h-full fill-black">
                                    <rect x="5" y="5" width="28" height="28" rx="3" fill="black"/>
                                    <rect x="9" y="9" width="20" height="20" rx="2" fill="white"/>
                                    <rect x="13" y="13" width="12" height="12" fill="black"/>
                                    <rect x="67" y="5" width="28" height="28" rx="3" fill="black"/>
                                    <rect x="71" y="9" width="20" height="20" rx="2" fill="white"/>
                                    <rect x="75" y="13" width="12" height="12" fill="black"/>
                                    <rect x="5" y="67" width="28" height="28" rx="3" fill="black"/>
                                    <rect x="9" y="71" width="20" height="20" rx="2" fill="white"/>
                                    <rect x="13" y="75" width="12" height="12" fill="black"/>
                                    <rect x="42" y="42" width="16" height="16" rx="2" fill="#10B981"/>
                                    <rect x="65" y="40" width="8" height="8" fill="black"/>
                                    <rect x="40" y="65" width="8" height="8" fill="black"/>
                                    <rect x="55" y="70" width="12" height="12" fill="black"/>
                                    <rect x="70" y="70" width="22" height="22" fill="black" opacity="0.9"/>
                                  </svg>
                                  <div className="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span className="text-[8px] font-black bg-white/95 px-1.5 py-0.5 rounded shadow text-stone-900 border border-stone-200">
                                      PASS QRIS
                                    </span>
                                  </div>
                                </div>
                                <p className="text-[10px] text-stone-500 leading-relaxed">
                                  Scan QR menggunakan DANA, GoPay, OVO, BCA Mobile, atau ShopeePay, lalu tekan konfirmasi di bawah.
                                </p>
                              </div>
                            ) : (
                              <>
                                {/* Akun & Saldo E-Wallet */}
                                <div className="bg-white border border-stone-200 rounded-2xl p-3.5 shadow-xs space-y-2.5">
                                  <div className="flex items-center justify-between">
                                    <span className="text-[10px] font-bold text-stone-500">Nomor Akun {subPaymentMethod}</span>
                                    <span className="text-[9px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">✓ Terhubung</span>
                                  </div>
                                  <input
                                    type="tel"
                                    value={subEwalletPhone}
                                    onChange={(e) => setSubEwalletPhone(e.target.value)}
                                    placeholder="08xxxxxxxxxx"
                                    className="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-xs font-mono font-bold text-stone-900 outline-none focus:border-emerald-500"
                                  />
                                  <div className="flex items-center justify-between pt-1 border-t border-stone-100">
                                    <div>
                                      <p className="text-[9px] text-stone-500">Saldo {subPaymentMethod} Tersedia</p>
                                      <p className={`text-sm font-black ${(ewalletBalances[subPaymentMethod] ?? 0) >= selectedSubToBuy.hargaPaket ? 'text-stone-900' : 'text-rose-600'}`}>
                                        {formatRp(ewalletBalances[subPaymentMethod] ?? 0)}
                                      </p>
                                    </div>
                                    <button
                                      type="button"
                                      onClick={() => handleTopUpEwalletDemo(subPaymentMethod)}
                                      className="text-[10px] font-bold bg-stone-100 hover:bg-stone-200 text-stone-700 px-2.5 py-1.5 rounded-xl"
                                    >
                                      + Isi Saldo
                                    </button>
                                  </div>
                                  {(ewalletBalances[subPaymentMethod] ?? 0) < selectedSubToBuy.hargaPaket && (
                                    <p className="text-[10px] text-rose-600 font-semibold bg-rose-50 px-2.5 py-1.5 rounded-xl">
                                      Saldo kurang untuk bayar {formatRp(selectedSubToBuy.hargaPaket)}. Klik "+ Isi Saldo" atau ganti ke QRIS/metode lain.
                                    </p>
                                  )}
                                </div>
                              </>
                            )}

                            {/* Rincian Tagihan */}
                            <div className="bg-white border border-stone-200 rounded-2xl p-3.5 shadow-xs space-y-1.5 text-xs">
                              <p className="text-[10px] font-bold text-stone-500 uppercase tracking-wider mb-1">Detail Pembelian</p>
                              <div className="flex justify-between">
                                <span className="text-stone-600">Paket</span>
                                <span className="font-bold text-stone-900">{selectedSubToBuy.name}</span>
                              </div>
                              <div className="flex justify-between">
                                <span className="text-stone-600">Durasi & Kuota</span>
                                <span className="font-semibold text-stone-800">{selectedSubToBuy.durationDays} Hr • {selectedSubToBuy.kuotaTotal} {selectedSubToBuy.kuotaUnit}</span>
                              </div>
                              <div className="flex justify-between">
                                <span className="text-stone-600">Biaya Layanan</span>
                                <span className="font-bold text-emerald-600">Rp 0</span>
                              </div>
                              <div className="h-px bg-stone-100 my-1"></div>
                              <div className="flex justify-between font-black text-sm text-stone-900">
                                <span>Total Potong Saldo</span>
                                <span>{formatRp(selectedSubToBuy.hargaPaket)}</span>
                              </div>
                            </div>
                          </div>

                          {/* CTA Gateway */}
                          <div className="p-4 bg-white border-t border-stone-200 flex-shrink-0">
                            {subPaymentMethod === 'QRIS' ? (
                              <button
                                onClick={() => handleBuySubscription(selectedSubToBuy, 'QRIS_OK')}
                                className="w-full bg-stone-900 hover:bg-stone-800 text-white font-extrabold text-xs py-3.5 rounded-2xl shadow-md transition"
                              >
                                ✓ Konfirmasi &amp; Cek Status QRIS
                              </button>
                            ) : (
                              <button
                                disabled={(ewalletBalances[subPaymentMethod] ?? 0) < selectedSubToBuy.hargaPaket || !subEwalletPhone.trim()}
                                onClick={() => {
                                  setSubPinCode('');
                                  setSubPinError('');
                                  setSubPayStage('pin');
                                }}
                                className={`w-full bg-gradient-to-r ${(EWALLET_CONFIG[subPaymentMethod] || EWALLET_CONFIG.DANA).color} text-white font-extrabold text-xs py-3.5 rounded-2xl shadow-md transition disabled:opacity-45`}
                              >
                                Konfirmasi &amp; Masukkan PIN {subPaymentMethod} →
                              </button>
                            )}
                          </div>
                        </div>
                      )}

                      {/* STAGE 3: INPUT PIN KEAMANAN 6 DIGIT E-WALLET */}
                      {subPayStage === 'pin' && (
                        <div className="w-full h-full bg-white flex flex-col justify-between overflow-hidden">
                          <div className={`bg-gradient-to-r ${(EWALLET_CONFIG[subPaymentMethod] || EWALLET_CONFIG.DANA).color} text-white px-4 py-3.5 flex items-center justify-between flex-shrink-0`}>
                            <button onClick={() => setSubPayStage('gateway')} className="text-xs font-bold bg-white/15 px-2.5 py-1 rounded-full">
                              ‹ Kembali
                            </button>
                            <span className="text-xs font-extrabold">Otorisasi PIN {subPaymentMethod}</span>
                            <span className="text-[10px] font-mono opacity-90">{formatSubTimer}</span>
                          </div>

                          <div className="px-5 py-4 flex-1 flex flex-col items-center justify-center text-center">
                            <div className="w-11 h-11 rounded-2xl bg-stone-100 flex items-center justify-center text-xl mb-2 shadow-xs">🔒</div>
                            <h4 className="text-sm font-extrabold text-stone-900">Masukkan 6 Digit PIN {subPaymentMethod}</h4>
                            <p className="text-[10px] text-stone-500 mt-1">
                              Otorisasi pembayaran <span className="font-bold text-stone-800">{formatRp(selectedSubToBuy.hargaPaket)}</span> untuk <span className="font-bold">{selectedSubToBuy.name}</span>
                            </p>

                            {/* 6 Indikator Titik PIN */}
                            <div className="flex items-center justify-center gap-3 my-5">
                              {[0, 1, 2, 3, 4, 5].map(idx => (
                                <div
                                  key={idx}
                                  className={`w-4 h-4 rounded-full border-2 transition-all ${
                                    idx < subPinCode.length
                                      ? 'bg-stone-900 border-stone-900 scale-110'
                                      : 'bg-stone-100 border-stone-300'
                                  }`}
                                ></div>
                              ))}
                            </div>

                            {subPinError && (
                              <p className="text-[10px] text-rose-600 font-bold mb-2 bg-rose-50 px-3 py-1 rounded-full">{subPinError}</p>
                            )}

                            <p className="text-[9px] text-stone-400">Ketuk keypad di bawah untuk memasukkan 6 angka PIN Anda</p>
                          </div>

                          {/* Keypad Numerik Interaktif */}
                          <div className="bg-stone-50 border-t border-stone-200 p-4 grid grid-cols-3 gap-2 flex-shrink-0">
                            {[1, 2, 3, 4, 5, 6, 7, 8, 9].map(num => (
                              <button
                                key={num}
                                type="button"
                                onClick={() => handleSubPinPress(num)}
                                className="bg-white hover:bg-stone-100 active:scale-95 border border-stone-200 rounded-2xl py-3 text-base font-extrabold text-stone-900 shadow-2xs transition"
                              >
                                {num}
                              </button>
                            ))}
                            <button
                              type="button"
                              onClick={() => handleSubPinPress('DEL')}
                              className="bg-stone-200/80 hover:bg-stone-300 active:scale-95 rounded-2xl py-3 text-xs font-bold text-stone-700 transition"
                            >
                              ⌫ Hapus
                            </button>
                            <button
                              type="button"
                              onClick={() => handleSubPinPress(0)}
                              className="bg-white hover:bg-stone-100 active:scale-95 border border-stone-200 rounded-2xl py-3 text-base font-extrabold text-stone-900 shadow-2xs transition"
                            >
                              0
                            </button>
                            <button
                              type="button"
                              onClick={() => handleBuySubscription(selectedSubToBuy, subPinCode)}
                              className="bg-brand-mint hover:brightness-95 active:scale-95 rounded-2xl py-3 text-xs font-extrabold text-stone-900 shadow-xs transition"
                            >
                              Bayar ✓
                            </button>
                          </div>
                        </div>
                      )}

                      {/* STAGE 4: MEMPROSES PEMBAYARAN KE GATEWAY */}
                      {subPayStage === 'processing' && (
                        <div className="w-full h-full bg-white flex flex-col items-center justify-center p-6 text-center">
                          <div className="w-16 h-16 rounded-full border-4 border-stone-200 border-t-emerald-500 animate-spin mb-4"></div>
                          <h4 className="text-sm font-extrabold text-stone-900">Memproses Pembayaran {subPaymentMethod}...</h4>
                          <p className="text-[11px] text-stone-500 mt-1.5 max-w-[230px] leading-relaxed">
                            Sedang memverifikasi otorisasi &amp; memotong saldo sebesar <span className="font-bold text-stone-800">{formatRp(selectedSubToBuy.hargaPaket)}</span>. Mohon tunggu...
                          </p>
                        </div>
                      )}

                      {/* STAGE 5: BUKTI PEMBAYARAN BERHASIL (RESI E-WALLET) */}
                      {subPayStage === 'success' && subPayReceipt && (
                        <div className="w-full h-full bg-[#F5F7FA] flex flex-col justify-between p-5 overflow-y-auto no-scrollbar">
                          <div className="my-auto bg-white border border-stone-200 rounded-3xl p-5 shadow-md text-center space-y-3">
                            <div className="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mx-auto shadow-xs">
                              ✓
                            </div>
                            <div>
                              <span className="text-[9px] font-bold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">
                                Transaksi {subPayReceipt.method} Berhasil
                              </span>
                              <h4 className="text-base font-black text-stone-900 mt-1.5">{formatRp(subPayReceipt.amount)}</h4>
                              <p className="text-[10px] text-stone-500">Paket <span className="font-bold text-stone-800">{subPayReceipt.packageName}</span> sudah aktif!</p>
                            </div>

                            <div className="bg-stone-50 border border-stone-200 rounded-2xl p-3 text-[11px] space-y-1.5 text-left">
                              <div className="flex justify-between">
                                <span className="text-stone-500">No. Referensi</span>
                                <span className="font-mono font-bold text-stone-800">{subPayReceipt.trxId}</span>
                              </div>
                              <div className="flex justify-between">
                                <span className="text-stone-500">Metode Bayar</span>
                                <span className="font-bold text-stone-800">{subPayReceipt.method}</span>
                              </div>
                              {subPayReceipt.method !== 'QRIS' && (
                                <div className="flex justify-between">
                                  <span className="text-stone-500">Sisa Saldo {subPayReceipt.method}</span>
                                  <span className="font-bold text-emerald-700">{formatRp(subPayReceipt.remainingBalance)}</span>
                                </div>
                              )}
                              <div className="flex justify-between">
                                <span className="text-stone-500">Waktu Bayar</span>
                                <span className="font-semibold text-stone-700">{subPayReceipt.paidAt}</span>
                              </div>
                            </div>

                            <button
                              onClick={() => {
                                setSelectedSubToBuy(null);
                                setSubPayStage('summary');
                                setLanggananTab('Saya');
                              }}
                              className="w-full bg-brand-mint hover:brightness-95 text-stone-900 font-extrabold text-xs py-3.5 rounded-2xl shadow-sm transition"
                            >
                              Lihat Paket Langganan Saya →
                            </button>
                          </div>
                        </div>
                      )}
                    </div>
                  )}

                  <BottomNavbar active="home" onNavigate={setCurrentScreen} lang={lang} />
                </div>
              )}

              {/* ============================================================== */}
              {/* 16. POP-UP MODAL SELEKSI METODE PEMBAYARAN                     */}
              {/* ============================================================== */}
              {paymentModalOpen && (
                <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end animate-fadeIn">
                  <div className="w-full bg-white rounded-t-3xl p-5 shadow-2xl max-h-[82%] overflow-y-auto no-scrollbar">
                    <div className="flex justify-between items-center mb-3 border-b border-stone-100 pb-2">
                      <h4 className="text-xs font-bold text-black">Pilih Metode Pembayaran</h4>
                      <button onClick={() => setPaymentModalOpen(false)} className="text-stone-400">✕</button>
                    </div>

                    <div className="space-y-2 mb-3">
                      {PAYMENT_METHODS.map(pm => {
                        const isChosen = selectedPayment.id === pm.id;
                        return (
                          <div 
                            key={pm.id}
                            onClick={() => {
                              setSelectedPayment(pm);
                              setPaymentModalOpen(false);
                              showToast(`Metode: ${pm.nama}`);
                            }}
                            className={`p-3 rounded-2xl border flex items-center justify-between cursor-pointer transition ${
                              isChosen ? 'bg-amber-50/70 border-brand-mint shadow-xs' : 'border-stone-200 hover:bg-stone-50'
                            }`}
                          >
                            <div className="flex items-center gap-3">
                              <span className="text-2xl">{pm.icon}</span>
                              <div className="text-left">
                                <h5 className="text-xs font-bold text-black">{pm.nama}</h5>
                                <p className="text-[10px] text-stone-500">{pm.sub}</p>
                              </div>
                            </div>

                            <div className="flex items-center gap-2">
                              <span className="text-[9px] bg-stone-100 text-stone-700 font-semibold px-2 py-0.5 rounded-md">
                                {pm.badge}
                              </span>
                              <div className={`w-4 h-4 rounded-full border flex items-center justify-center ${isChosen ? 'border-brand-mint bg-brand-mint text-stone-900 text-[10px] font-bold' : 'border-stone-300'}`}>
                                {isChosen && '✓'}
                              </div>
                            </div>
                          </div>
                        );
                      })}
                    </div>
                  </div>
                </div>
              )}

              {/* Pop-up Rating Modal (Khusus History Pesanan Selesai) */}
              {popupRating && (
                <div className="absolute inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-6 animate-fadeIn">
                  <div className="w-full max-w-[280px] bg-white rounded-3xl p-5 shadow-2xl text-center border border-stone-200">
                    <div className="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200 text-amber-500 flex items-center justify-center text-2xl mx-auto mb-2">⭐</div>
                    <h4 className="text-sm font-extrabold text-black mb-0.5">Penilaian Pesanan</h4>
                    <p className="text-[10px] text-stone-500 mb-3">
                      {selectedOrderForRating ? `Pesanan #${selectedOrderForRating.id}` : 'Beri ulasan pesanan yang telah selesai'}
                    </p>

                    <div className="flex justify-center gap-2 mb-2">
                      {[1, 2, 3, 4, 5].map(st => (
                        <button key={st} onClick={() => setRatingStars(st)} className={`text-2xl transition cursor-pointer ${st <= ratingStars ? 'text-amber-400 scale-110' : 'text-stone-300'}`}>
                          {st <= ratingStars ? '★' : '☆'}
                        </button>
                      ))}
                    </div>
                    <p className="text-[11px] font-bold text-amber-700 mb-3 min-h-[16px]">
                      {ratingStars === 5 ? '⭐⭐⭐⭐⭐ Luar Biasa (5.0)' : (ratingStars === 4 ? '⭐⭐⭐⭐ Sangat Enak (4.0)' : (ratingStars === 3 ? '⭐⭐⭐ Cukup Baik (3.0)' : (ratingStars === 2 ? '⭐⭐ Kurang Puas (2.0)' : (ratingStars === 1 ? '⭐ Kecewa (1.0)' : 'Ketuk bintang untuk memberi penilaian'))))}
                    </p>

                    {/* Feedback Tags Cepat (Klik untuk pilih beberapa) */}
                    <div className="mb-3">
                      <p className="text-[9px] font-bold text-stone-400 mb-1.5">Pilih penilaian cepat (bisa lebih dari 1):</p>
                      <div className="flex flex-wrap gap-1.5 justify-center">
                        {['Rasa Enak ☕', 'Porsi Pas 🥪', 'Pelayanan Ramah ✨', 'Kemasan Rapi 📦', 'Penyajian Cepat ⚡', 'Perlu Ditingkatkan 🛠️'].map((tag) => {
                          const isPicked = ratingTags.includes(tag);
                          return (
                            <button
                              key={tag}
                              type="button"
                              onClick={() => toggleRatingTag(tag)}
                              className={`text-[9px] px-2.5 py-1 rounded-full border font-semibold transition active:scale-95 cursor-pointer ${
                                isPicked
                                  ? 'bg-amber-100 border-brand-gold text-amber-900 font-bold shadow-2xs ring-1 ring-brand-gold/40'
                                  : 'bg-stone-100 hover:bg-stone-200 text-stone-700 border-stone-200'
                              }`}
                            >
                              {isPicked ? `✓ ${tag}` : tag}
                            </button>
                          );
                        })}
                      </div>
                    </div>

                    {/* Kotak Saran / Masukan Pelanggan */}
                    <div className="text-left mb-3.5">
                      <label className="text-[10px] font-bold text-stone-700 block mb-1">
                        💬 Saran &amp; Masukan (Opsional)
                      </label>
                      <textarea
                        rows={2}
                        value={ratingSuggestion}
                        onChange={(e) => setRatingSuggestion(e.target.value)}
                        placeholder="Tulis saran, pujian, atau masukan agar Ruang Rasa makin baik..."
                        className="w-full bg-stone-50 border border-stone-200 focus:border-brand-gold rounded-xl p-2 text-[11px] text-stone-900 outline-none resize-none placeholder:text-stone-400"
                      />
                    </div>

                    <div className="flex gap-2">
                      <button 
                        onClick={() => {
                          setPopupRating(false);
                          setSelectedOrderForRating(null);
                          setRatingTags([]);
                          setRatingSuggestion('');
                        }} 
                        className="flex-1 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-600 font-bold text-xs transition"
                      >
                        {t('rate_cancel')}
                      </button>
                      <button 
                        onClick={() => {
                          if (ratingStars === 0) {
                            showToast(lang === 'EN' ? "Please tap a star to give rating!" : "Silakan ketuk bintang untuk memberi penilaian!");
                            return;
                          }
                          if (selectedOrderForRating) {
                            const orderId = selectedOrderForRating.id;

                            // 1. Simpan ke rated orders per akun pelanggan agar tombol dinonaktifkan permanen
                            const cleanUserPhone = normalizePhone(user.phone);
                            let ratedMap = cleanUserPhone ? readUserStorage('ruang_rasa_rated_orders', cleanUserPhone, {}) : {};
                            if (!ratedMap || typeof ratedMap !== 'object') ratedMap = {};
                            ratedMap[orderId] = ratingStars;
                            if (cleanUserPhone) writeUserStorage('ruang_rasa_rated_orders', cleanUserPhone, ratedMap);

                            // 2. Tandai pesanan ini langsung sebagai rated di state (tombol Beri Penilaian langsung nonaktif)
                            setOrders(prev => prev.map(x => x.id === orderId ? { ...x, rated: true, rating: ratingStars } : x));

                            // 3. Catat ulasan & saran akun pelanggan ke riwayat review admin
                            const boughtItems = selectedOrderForRating.items || [];
                            const boughtNamesArr = boughtItems.map(it => `${it.qty || 1}x ${it.nama}`).filter(Boolean);
                            const customerName = user.nama || (selectedOrderForRating.pelanggan ? selectedOrderForRating.pelanggan.split('(')[0].trim() : 'Pelanggan');
                            const customerPhone = user.phone || '081234567890';
                            const finalTags = ratingTags.length > 0
                              ? [...ratingTags]
                              : (ratingStars >= 4 ? ['Rasa Enak ☕', 'Pelayanan Ramah ✨'] : ['Cukup Baik 👍']);
                            const finalSuggestion = ratingSuggestion.trim();

                            const newCustReview = {
                              id: 'REV-' + Date.now(),
                              orderId: orderId,
                              nama: customerName,
                              phone: customerPhone,
                              items: boughtNamesArr.join(', ') || 'Menu Kopi',
                              rating: ratingStars,
                              tags: finalTags,
                              saran: finalSuggestion,
                              tgl: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) + ' ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'
                            };
                            let existingReviews = [];
                            try { existingReviews = JSON.parse(localStorage.getItem('ruang_rasa_customer_reviews') || '[]'); } catch(e){}
                            existingReviews.unshift(newCustReview);
                            try { localStorage.setItem('ruang_rasa_customer_reviews', JSON.stringify(existingReviews)); } catch(e){}

                            // 4. Sync rating, tags & saran ke backend API & database
                            fetch('api.php?action=submit_rating', {
                              method: 'POST',
                              headers: { 'Content-Type': 'application/json' },
                              body: JSON.stringify({
                                orderId: orderId,
                                rating: ratingStars,
                                nama: customerName,
                                phone: customerPhone,
                                items: boughtItems,
                                tags: finalTags,
                                saran: finalSuggestion
                              })
                            }).catch(() => {});

                            // 5. Terapkan penilaian bintang dan terjual ke menuData & localStorage
                            const boughtNames = boughtItems.map(it => it.nama).filter(Boolean);

                            setMenuData(prev => {
                              const next = {};
                              let savedRatings = {};
                              try { savedRatings = JSON.parse(localStorage.getItem('ruang_rasa_menu_ratings') || '{}'); } catch(e){}

                              Object.keys(prev).forEach(cat => {
                                next[cat] = prev[cat].map(prod => {
                                  // Cari apakah produk ini dibeli dalam pesanan yang dinilai
                                  const match = boughtItems.find(it => {
                                    if (it.productId && prod.id && it.productId === prod.id) return true;
                                    if (it.KodeProduk && prod.id && it.KodeProduk === prod.id) return true;
                                    if (it.id && prod.id && it.id === prod.id) return true;
                                    if (it.nama && prod.nama) {
                                      const n1 = it.nama.toLowerCase().replace(/[^a-z0-9]/g, '');
                                      const n2 = prod.nama.toLowerCase().replace(/[^a-z0-9]/g, '');
                                      if (n1 === n2 || n1.includes(n2) || n2.includes(n1)) return true;
                                    }
                                    return false;
                                  });

                                  if (match) {
                                    const currentTerjual = typeof prod.terjual === 'number' ? prod.terjual : (parseInt(prod.terjual) || 0);
                                    const addQty = match.qty || 1;
                                    const newTerjual = currentTerjual + addQty;
                                    
                                    const currentReviews = prod.reviewCount || (prod.rating ? 1 : 0);
                                    const newReviews = currentReviews + 1;
                                    const currentRatingNum = prod.rating ? parseFloat(prod.rating) : 0;
                                    
                                    const newRatingVal = currentRatingNum > 0 
                                      ? parseFloat(((currentRatingNum * currentReviews + ratingStars) / newReviews).toFixed(1))
                                      : parseFloat(Number(ratingStars).toFixed(1));

                                    const updated = {
                                      ...prod,
                                      rating: newRatingVal,
                                      terjual: newTerjual,
                                      reviewCount: newReviews
                                    };

                                    savedRatings[prod.id] = { rating: updated.rating, terjual: updated.terjual, reviewCount: updated.reviewCount };
                                    savedRatings[prod.nama] = savedRatings[prod.id];
                                    return updated;
                                  }
                                  return prod;
                                });
                              });

                              try {
                                localStorage.setItem('ruang_rasa_menu_ratings', JSON.stringify(savedRatings));
                              } catch(e){}

                              return next;
                            });

                            showToast(boughtNames.length > 0 
                              ? (lang === 'EN' ? `Rating ${ratingStars}★ applied to ${boughtNames.slice(0, 2).join(', ')}!` : `Penilaian ${ratingStars}★ masuk ke menu ${boughtNames.slice(0, 2).join(', ')}!`) 
                              : (lang === 'EN' ? `Rating ${ratingStars}★ saved successfully!` : `Penilaian ${ratingStars}★ berhasil disimpan!`));
                          }
                          setPopupRating(false);
                          setSelectedOrderForRating(null);
                          setRatingTags([]);
                          setRatingSuggestion('');
                          if (window.confetti) window.confetti({ particleCount: 45, spread: 65 });
                        }} 
                        className="flex-1 py-2 rounded-xl bg-brand-gold hover:bg-brand-goldDark text-stone-900 font-bold text-xs transition shadow-xs"
                      >
                        {t('rate_submit')}
                      </button>
                    </div>
                  </div>
                </div>
              )}

              {/* Modal Ubah Alamat / Pilih Gerai Take Away / Pilih Meja Dine In */}
              {addressModalOpen && (
                <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end animate-fadeIn">
                  <div className="w-full bg-white rounded-t-3xl p-5 shadow-2xl max-h-[85%] overflow-y-auto no-scrollbar">
                    <div className="flex justify-between items-center mb-3 border-b border-stone-100 pb-2">
                      <div>
                        <h4 className="text-xs font-extrabold text-black">
                          {orderModa === 'Delivery'
                            ? (lang === 'EN' ? 'Delivery Address' : 'Alamat Pengantaran')
                            : orderModa === 'Take Away'
                              ? (lang === 'EN' ? 'Pickup Store (Take Away)' : 'Pilih Lokasi Ambil (Take Away)')
                              : (lang === 'EN' ? 'Select Dining Table (Dine In)' : 'Pilih Meja Santap (Dine In)')}
                        </h4>
                        <p className="text-[10px] text-stone-500">
                          {orderModa === 'Delivery'
                            ? (lang === 'EN' ? 'Enter full delivery address details' : 'Tuliskan detail alamat pengantaran')
                            : orderModa === 'Take Away'
                              ? (lang === 'EN' ? 'Choose outlet branch and pickup estimate' : 'Pilih gerai Ruang Rasa dan estimasi waktu ambil')
                              : (lang === 'EN' ? 'Select an available green table' : 'Pilih meja hijau yang masih kosong')}
                        </p>
                      </div>
                      <button onClick={() => setAddressModalOpen(false)} className="text-stone-400 p-1 text-sm font-bold">✕</button>
                    </div>

                    {orderModa === 'Delivery' ? (
                      <div className="space-y-3">
                        <textarea 
                          value={deliveryAddress} 
                          onChange={(e) => setDeliveryAddress(e.target.value)} 
                          placeholder={lang === 'EN' ? 'Enter full address & delivery notes...' : 'Tuliskan alamat lengkap & catatan pengantaran...'}
                          className="w-full bg-stone-100 p-3 rounded-2xl text-xs text-stone-900 outline-none border border-stone-200 focus:border-brand-mint" 
                          rows="3" 
                        />
                        <button 
                          onClick={() => { setAddressModalOpen(false); showToast(lang === 'EN' ? 'Address saved!' : 'Alamat berhasil disimpan!'); }} 
                          className="w-full bg-brand-mint text-stone-900 font-bold text-xs py-3 rounded-xl shadow-xs"
                        >
                          {lang === 'EN' ? 'Save Address' : 'Simpan Alamat'}
                        </button>
                      </div>
                    ) : orderModa === 'Take Away' ? (
                      <div className="space-y-3">
                        <div>
                          <p className="text-[10px] font-bold text-stone-700 mb-1.5">🏪 {lang === 'EN' ? 'Select Store Branch' : 'Pilih Gerai Pengambilan'}</p>
                          <div className="space-y-2">
                            {[
                              { name: 'Ruang Rasa Store - Jl. Sudirman No. 12', status: lang === 'EN' ? 'Open • Near You' : 'Buka • Terdekat' },
                              { name: 'Ruang Rasa Overste - Jl. Overste Isdiman No. 42', status: lang === 'EN' ? 'Open • Purwokerto' : 'Buka • Purwokerto' },
                              { name: 'Ruang Rasa Kemang - Jl. Kemang Raya No. 88', status: lang === 'EN' ? 'Open • South Area' : 'Buka • Area Selatan' }
                            ].map(st => {
                              const selected = pickupStore === st.name;
                              return (
                                <button
                                  key={st.name}
                                  type="button"
                                  onClick={() => setPickupStore(st.name)}
                                  className={`w-full p-3 rounded-2xl border text-left transition flex items-center justify-between ${
                                    selected
                                      ? 'bg-amber-50 border-brand-gold ring-1 ring-brand-gold shadow-2xs'
                                      : 'bg-white border-stone-200 hover:bg-stone-50'
                                  }`}
                                >
                                  <div>
                                    <p className="text-xs font-bold text-stone-900">{st.name}</p>
                                    <p className="text-[9px] text-emerald-700 font-semibold mt-0.5">{st.status}</p>
                                  </div>
                                  <span className={`text-xs font-black ${selected ? 'text-brand-goldDark' : 'text-stone-300'}`}>
                                    {selected ? '✓' : '○'}
                                  </span>
                                </button>
                              );
                            })}
                          </div>
                        </div>

                        <div>
                          <p className="text-[10px] font-bold text-stone-700 mb-1.5">⏱️ {lang === 'EN' ? 'Pickup Time Estimate' : 'Waktu Pengambilan'}</p>
                          <div className="grid grid-cols-3 gap-1.5">
                            {[
                              'Ambil Langsung (±10-15 mnt)',
                              '20 Menit Lagi',
                              '30 Menit Lagi'
                            ].map(tm => (
                              <button
                                key={tm}
                                type="button"
                                onClick={() => setPickupTime(tm)}
                                className={`py-2 px-2 rounded-xl text-[10px] font-bold border text-center transition ${
                                  pickupTime === tm
                                    ? 'bg-emerald-50 border-brand-mint text-emerald-900'
                                    : 'bg-stone-50 border-stone-200 text-stone-600'
                                }`}
                              >
                                {tm === 'Ambil Langsung (±10-15 mnt)' ? (lang === 'EN' ? 'Now (±15m)' : 'Langsung (±15m)') : tm}
                              </button>
                            ))}
                          </div>
                        </div>

                        <button
                          onClick={() => {
                            setAddressModalOpen(false);
                            showToast(lang === 'EN' ? 'Pickup store selected!' : 'Lokasi ambil berhasil dipilih!');
                          }}
                          className="w-full bg-brand-mint hover:bg-emerald-400 text-stone-900 font-bold text-xs py-3 rounded-xl shadow-xs"
                        >
                          {lang === 'EN' ? 'Confirm Pickup Location' : 'Konfirmasi Lokasi Ambil'}
                        </button>
                      </div>
                    ) : (
                      <div className="space-y-3">
                        {/* Indikator Status */}
                        <div className="flex items-center justify-between text-[10px] bg-stone-50 p-2.5 rounded-xl border border-stone-200">
                          <span className="text-stone-600 font-medium">Meja merah sedang digunakan tamu lain.</span>
                          <div className="flex items-center gap-3">
                            <span className="flex items-center gap-1 text-emerald-700 font-bold"><span className="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span> Tersedia</span>
                            <span className="flex items-center gap-1 text-red-600 font-bold"><span className="w-2 h-2 rounded-full bg-red-500 inline-block"></span> Terisi</span>
                          </div>
                        </div>

                        {/* Grid Pilihan Meja */}
                        <div className="grid grid-cols-4 gap-2 py-1">
                          {tables.map(tbl => {
                            const occupied = isTableOccupied(tbl.no);
                            const isSelected = tableNo === tbl.no;
                            return (
                              <button
                                key={tbl.id}
                                type="button"
                                disabled={occupied}
                                onClick={() => {
                                  if (occupied) {
                                    showToast(tbl.no + ' sedang digunakan tamu lain!');
                                    return;
                                  }
                                  setTableNo(tbl.no);
                                }}
                                className={'p-2.5 rounded-2xl border text-center transition relative flex flex-col items-center justify-between min-h-[90px] ' + 
                                  (occupied 
                                    ? 'bg-stone-100/90 border-stone-200 text-stone-400 cursor-not-allowed opacity-60' 
                                    : (isSelected 
                                        ? 'bg-amber-500/15 border-brand-gold text-brand-goldDark ring-2 ring-brand-gold shadow-xs' 
                                        : 'bg-white border-stone-200 text-stone-800 hover:border-brand-mint hover:bg-stone-50'))
                                }
                              >
                                <span className={'text-[8px] font-black px-1.5 py-0.5 rounded-full ' + 
                                  (occupied 
                                    ? 'bg-red-100 text-red-600 font-bold' 
                                    : (isSelected ? 'bg-brand-gold text-stone-900 font-extrabold' : 'bg-emerald-100 text-emerald-700 font-bold'))
                                }>
                                  {occupied ? '🔴 Terisi' : (isSelected ? '✓ Terpilih' : '🟢 Kosong')}
                                </span>

                                <div className="my-1">
                                  <span className="text-lg block">🪑</span>
                                  <span className="font-extrabold text-[11px] block">{tbl.no}</span>
                                </div>

                                <span className="text-[9px] text-stone-500 font-medium">
                                  {tbl.kapasitas} Kursi
                                </span>
                              </button>
                            );
                          })}
                        </div>

                        {tableNo && isTableOccupied(tableNo) && (
                          <div className="p-2.5 bg-red-50 border border-red-200 rounded-xl text-red-700 text-xs font-bold flex items-center gap-2">
                            <span>⚠️</span>
                            <span>{tableNo} saat ini sedang terisi. Silakan pilih meja hijau yang masih kosong!</span>
                          </div>
                        )}

                        <button 
                          disabled={!tableNo || isTableOccupied(tableNo)}
                          onClick={() => { 
                            if (!tableNo) {
                              showToast('Pilih salah satu meja yang kosong!');
                              return;
                            }
                            if (isTableOccupied(tableNo)) {
                              showToast(tableNo + ' sedang terisi! Pilih meja lain.');
                              return;
                            }
                            setAddressModalOpen(false); 
                            showToast(tableNo + ' berhasil dipilih!'); 
                          }} 
                          className={'mt-2 w-full font-bold text-xs py-3 rounded-xl transition ' + 
                            (!tableNo || isTableOccupied(tableNo)
                              ? 'bg-stone-200 text-stone-400 cursor-not-allowed'
                              : 'bg-brand-mint hover:bg-emerald-400 text-stone-900 shadow-xs')
                          }
                        >
                          Gunakan {tableNo || 'Nomor Meja'}
                        </button>
                      </div>
                    )}
                  </div>
                </div>
              )}

              {/* Notification Modal */}
              {notifModalOpen && (
                <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end animate-fadeIn">
                  <div className="w-full bg-white rounded-t-3xl p-5 shadow-2xl max-h-[70%] overflow-y-auto no-scrollbar">
                    <div className="flex justify-between items-center mb-3 border-b border-stone-100 pb-2">
                      <h4 className="text-xs font-bold text-black">Notifikasi Sistem</h4>
                      <button onClick={() => setNotifModalOpen(false)} className="text-stone-400">✕</button>
                    </div>
                    <div className="space-y-2.5 text-left text-xs">
                      <div className="bg-amber-50 p-2.5 rounded-xl border border-amber-200">
                        <p className="font-bold text-stone-900">🎉 Diskon 20% Kopi Susu!</p>
                        <p className="text-[10px] text-stone-600">Promo spesial hari ini untuk semua varian Teman Rasa.</p>
                      </div>
                    </div>
                  </div>
                </div>
              )}

              {/* Edit Profile Modal */}
              {editProfileOpen && (
                <div className="absolute inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end animate-fadeIn">
                  <div className="w-full bg-white rounded-t-3xl p-5 shadow-2xl">
                    <div className="flex justify-between items-center mb-3">
                      <h4 className="text-xs font-bold text-black">Edit Profil Pengguna</h4>
                      <button onClick={() => setEditProfileOpen(false)} className="text-stone-400">✕</button>
                    </div>
                    <div className="space-y-2.5 mb-4">
                      <div>
                        <label className="text-[10px] font-bold text-stone-600 block mb-1">Nama</label>
                        <input type="text" value={user.nama} onChange={(e) => setUser({ ...user, nama: e.target.value })} className="w-full bg-stone-100 p-2 rounded-xl text-xs text-stone-900 outline-none" />
                      </div>
                      <div>
                        <label className="text-[10px] font-bold text-stone-600 block mb-1">Nomor Telepon</label>
                        <input type="text" value={user.phone} onChange={(e) => setUser({ ...user, phone: e.target.value })} className="w-full bg-stone-100 p-2 rounded-xl text-xs text-stone-900 outline-none" />
                      </div>
                    </div>
                    <button onClick={() => { setEditProfileOpen(false); showToast('Profil berhasil disimpan!'); }} className="w-full bg-brand-mint text-stone-900 font-bold text-xs py-2.5 rounded-xl">
                      Simpan Profil
                    </button>
                  </div>
                </div>
              )}

              {/* iOS Home Indicator Bar (Hanya tampil pada frame simulasi desktop) */}
              <div className="iphone-home-indicator hidden sm:flex w-full h-4 items-center justify-center z-40 bg-transparent pointer-events-none">
                <div className="w-32 h-1 bg-stone-900/40 rounded-full"></div>
              </div>

            </div>

            {/* iPhone Hardware Physical Buttons */}
            <div className="iphone-buttons absolute -left-3 top-28 w-1 h-10 bg-stone-700 rounded-l-sm"></div>
            <div className="iphone-buttons absolute -left-3 top-42 w-1 h-12 bg-stone-700 rounded-l-sm"></div>
            <div className="iphone-buttons absolute -left-3 top-58 w-1 h-12 bg-stone-700 rounded-l-sm"></div>
            <div className="iphone-buttons absolute -right-3 top-36 w-1 h-16 bg-stone-700 rounded-r-sm"></div>

          </main>
          ) : !adminSession ? (
            <AdminLoginScreen
              onSuccess={(adm) => {
                setAdminSession(adm);
                try { localStorage.setItem('ruang_rasa_admin_session', JSON.stringify(adm)); } catch {}
              }}
              onBackCustomer={() => {}}
              showToast={showToast}
            />
          ) : (
            <AdminPortal 
              orders={orders}
              setOrders={setOrders}
              menuData={menuData}
              setMenuData={setMenuData}
              tables={tables}
              setTables={setTables}
              voucherList={voucherList}
              setVoucherList={setVoucherList}
              pointRewards={pointRewards}
              setPointRewards={setPointRewards}
              subscriptionPackages={subscriptionPackages}
              setSubscriptionPackages={setSubscriptionPackages}
              onSwitchCustomer={() => {}}
              showToast={showToast}
              onPrintReceipt={(ord) => setReceiptOrder(ord)}
              isTableOccupied={isTableOccupied}
              adminSession={adminSession}
              onLogoutAdmin={() => {
                setAdminSession(null);
                try { localStorage.removeItem('ruang_rasa_admin_session'); } catch {}
                showToast('Berhasil logout dari Portal Admin');
              }}
            />
          )}

          {/* Modal Scan QR Code Akses HP */}
          <HpQrModal
            isOpen={showHpModal}
            onClose={() => setShowHpModal(false)}
            serverUrl={window.SERVER_HP_URL || window.location.href.split('#')[0]}
          />

          {/* Modal Cetak Struk Kasir */}
          {receiptOrder && (
            <ThermalReceiptModal 
              order={receiptOrder} 
              onClose={() => setReceiptOrder(null)} 
            />
          )}
        </div>
      );
    }

    // BOTTOM NAVBAR 5 ITEMS
    function BottomNavbar({ active, onNavigate, lang = 'ID' }) {
      const isEn = lang === 'EN';
      return (
        <nav aria-label="Bilah Navigasi Bawah" className="w-full h-16 bg-white border-t border-stone-200 px-3 flex items-center justify-between text-stone-400 z-30 flex-shrink-0 select-none">
          <button onClick={() => onNavigate('home')} className={`flex-1 flex flex-col items-center gap-0.5 ${active === 'home' ? 'text-brand-mintDark font-bold' : 'hover:text-stone-700'}`}>
            <span className="text-base leading-none">🏠</span><span className="text-[9px]">Home</span>
          </button>

          <button onClick={() => onNavigate('menu')} className={`flex-1 flex flex-col items-center gap-0.5 ${active === 'menu' ? 'text-brand-mintDark font-bold' : 'hover:text-stone-700'}`}>
            <span className="text-base leading-none">☕</span><span className="text-[9px]">Menu</span>
          </button>

          <div className="relative -top-3 flex flex-col items-center">
            <button onClick={() => onNavigate('qr')} className="w-13 h-13 rounded-full bg-white p-1 shadow-lg border-2 border-brand-mint flex items-center justify-center hover:scale-105 transition">
              <div className="w-10 h-10 rounded-full bg-brand-mintSoft flex items-center justify-center text-stone-900 font-bold text-lg">📷</div>
            </button>
            <span className="text-[8px] font-bold text-stone-700 mt-0.5">{isEn ? 'QR Code' : 'Qr code'}</span>
          </div>

          <button onClick={() => onNavigate('order')} className={`flex-1 flex flex-col items-center gap-0.5 ${active === 'order' ? 'text-brand-mintDark font-bold' : 'hover:text-stone-700'}`}>
            <span className="text-base leading-none">📋</span><span className="text-[9px]">{isEn ? 'Orders' : 'Pesanan'}</span>
          </button>

          <button onClick={() => onNavigate('profile')} className={`flex-1 flex flex-col items-center gap-0.5 ${active === 'profile' ? 'text-brand-mintDark font-bold' : 'hover:text-stone-700'}`}>
            <span className="text-base leading-none">👤</span><span className="text-[9px]">Profile</span>
          </button>
        </nav>
      );
    }

    const root = ReactDOM.createRoot(document.getElementById('root'));
    root.render(<App />);
  </script>
</body>
</html>
