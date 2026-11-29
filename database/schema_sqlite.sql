-- Skema SQLite otomatis (digunakan jika MySQL tidak aktif / mode lokal)

CREATE TABLE IF NOT EXISTS intents (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  intent_name TEXT NOT NULL UNIQUE,
  patterns TEXT NOT NULL,
  response TEXT NOT NULL,
  quick_replies TEXT DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  session_id TEXT NOT NULL,
  sender TEXT NOT NULL CHECK (sender IN ('user', 'bot')),
  message TEXT NOT NULL,
  matched_intent TEXT DEFAULT NULL,
  confidence REAL DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_messages_session_created
  ON messages (session_id, created_at);

INSERT OR IGNORE INTO intents (intent_name, patterns, response, quick_replies) VALUES
('greet', 'halo|hai|hi|hello|selamat pagi|selamat siang|selamat sore|selamat malam|permisi|assalamualaikum', 'Halo! Saya RasaChat Lite, asisten virtual sederhana berbasis PHP & SQL. Ada yang bisa saya bantu hari ini?', 'Apa yang bisa kamu lakukan?|Apa itu IPPL?|Jam berapa sekarang?'),
('bot_info', 'siapa kamu|kamu siapa|tentang bot|kamu bot apa|apa itu rasa|rasa lite', 'Saya adalah chatbot sederhana yang terinspirasi dari konsep intent & response pada Rasa NLU, dibangun dengan HTML, CSS, JavaScript, PHP, dan SQL.', 'Lihat daftar menu|Coba latih intent baru|Terima kasih'),
('help', 'bantuan|help|menu|fitur|bisa apa|panduan', 'Saya bisa menjawab pertanyaan sesuai intent di database SQL, menampilkan confidence score pencocokan pesan, menyimpan riwayat chat, dan Anda juga bisa menambah intent baru lewat panel kiri.', 'Siapa kamu?|Apa itu IPPL?|Jam berapa sekarang?'),
('train_info', 'latih intent|intent baru|tambah intent|cara melatih', 'Untuk melatih intent baru, isi form "Latih Intent Baru" di panel kiri: masukkan nama intent, pola kata kunci yang dipisahkan tanda |, lalu respons bot.', 'Bantuan|Siapa kamu?|Terima kasih'),
('ippl_info', 'ippl|apa itu ippl|implementasi perangkat lunak|pengujian perangkat lunak|tugas|proyek', 'IPPL (Implementasi dan Pengujian Perangkat Lunak) berfokus pada bagaimana rancangan perangkat lunak diwujudkan menjadi kode yang rapi serta diuji agar berjalan sesuai kebutuhan.', 'Bantuan|Siapa kamu?|Terima kasih'),
('time_query', 'jam berapa|pukul berapa|waktu sekarang|tanggal berapa|hari apa|sekarang tanggal', 'Sekarang tanggal {{DATE}} pukul {{TIME}} WIB.', 'Bantuan|Halo|Terima kasih'),
('thanks', 'terima kasih|makasih|thanks|thank you|thx|mantap|oke makasih', 'Sama-sama! Senang bisa membantu. Jangan ragu untuk bertanya lagi ya.', 'Menu bantuan|Sampai jumpa'),
('goodbye', 'dadah|bye|sampai jumpa|selamat tinggal|keluar|selesai|udah', 'Sampai jumpa lagi! Semoga harimu menyenangkan.', 'Halo');
