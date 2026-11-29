-- Skema Database MySQL / MariaDB untuk Aplikasi Chatbot Sederhana (Rasa Lite)
-- Impor file ini melalui phpMyAdmin atau MySQL CLI.

CREATE DATABASE IF NOT EXISTS `chatbot_rasa`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `chatbot_rasa`;

CREATE TABLE IF NOT EXISTS `intents` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `intent_name` VARCHAR(80) NOT NULL,
  `patterns` TEXT NOT NULL COMMENT 'Kata kunci atau frasa dipisahkan dengan tanda |',
  `response` TEXT NOT NULL,
  `quick_replies` VARCHAR(255) DEFAULT NULL COMMENT 'Saran tombol balas cepat dipisahkan dengan |',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_intent_name` (`intent_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` VARCHAR(64) NOT NULL,
  `sender` ENUM('user', 'bot') NOT NULL,
  `message` TEXT NOT NULL,
  `matched_intent` VARCHAR(80) DEFAULT NULL,
  `confidence` DECIMAL(4,2) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_session_created` (`session_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `intents` (`intent_name`, `patterns`, `response`, `quick_replies`) VALUES
('greet', 'halo|hai|hi|hello|selamat pagi|selamat siang|selamat sore|selamat malam|permisi|assalamualaikum', 'Halo! Saya RasaChat Lite, asisten virtual sederhana berbasis PHP & SQL. Ada yang bisa saya bantu hari ini?', 'Apa yang bisa kamu lakukan?|Apa itu IPPL?|Jam berapa sekarang?'),
('bot_info', 'siapa kamu|kamu siapa|tentang bot|kamu bot apa|apa itu rasa|rasa lite', 'Saya adalah chatbot sederhana yang terinspirasi dari konsep intent & response pada Rasa NLU, dibangun dengan HTML, CSS, JavaScript, PHP, dan SQL.', 'Lihat daftar menu|Coba latih intent baru|Terima kasih'),
('help', 'bantuan|help|menu|fitur|bisa apa|panduan', 'Saya bisa menjawab pertanyaan sesuai intent di database SQL, menampilkan confidence score pencocokan pesan, menyimpan riwayat chat, dan Anda juga bisa menambah intent baru lewat panel kiri.', 'Siapa kamu?|Apa itu IPPL?|Jam berapa sekarang?'),
('train_info', 'latih intent|intent baru|tambah intent|cara melatih', 'Untuk melatih intent baru, isi form "Latih Intent Baru" di panel kiri: masukkan nama intent, pola kata kunci yang dipisahkan tanda |, lalu respons bot.', 'Bantuan|Siapa kamu?|Terima kasih'),
('ippl_info', 'ippl|apa itu ippl|implementasi perangkat lunak|pengujian perangkat lunak|tugas|proyek', 'IPPL (Implementasi dan Pengujian Perangkat Lunak) berfokus pada bagaimana rancangan perangkat lunak diwujudkan menjadi kode yang rapi serta diuji agar berjalan sesuai kebutuhan.', 'Bantuan|Siapa kamu?|Terima kasih'),
('time_query', 'jam berapa|pukul berapa|waktu sekarang|tanggal berapa|hari apa|sekarang tanggal', 'Sekarang tanggal {{DATE}} pukul {{TIME}} WIB.', 'Bantuan|Halo|Terima kasih'),
('thanks', 'terima kasih|makasih|thanks|thank you|thx|mantap|oke makasih', 'Sama-sama! Senang bisa membantu. Jangan ragu untuk bertanya lagi ya.', 'Menu bantuan|Sampai jumpa'),
('goodbye', 'dadah|bye|sampai jumpa|selamat tinggal|keluar|selesai|udah', 'Sampai jumpa lagi! Semoga harimu menyenangkan.', 'Halo')
ON DUPLICATE KEY UPDATE
  `patterns` = VALUES(`patterns`),
  `response` = VALUES(`response`),
  `quick_replies` = VALUES(`quick_replies`);
