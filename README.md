<<<<<<< HEAD
# RasaChat Lite — Chatbot Sederhana (HTML, CSS, JS, PHP, SQL)

Aplikasi chatbot sederhana yang terinspirasi dari konsep **intent**, **pattern matching**, **confidence score**, dan **quick replies** pada Rasa, dibuat menggunakan HTML, CSS, JavaScript, PHP, dan SQL.

## Struktur Folder

- `index.html` — Antarmuka chat & panel pelatihan intent.
- `assets/css/style.css` — Styling responsif untuk desktop dan mobile.
- `assets/js/app.js` — Logika frontend (Fetch API, riwayat sesi, quick replies, CRUD intent).
- `config/database.php` — Konfigurasi PDO MySQL dengan fallback otomatis ke SQLite lokal.
- `includes/ChatbotEngine.php` — Engine pencocokan intent NLU sederhana & penyimpanan pesan.
- `includes/http.php` — Helper JSON response & sanitasi request.
- `api/chat.php` — Endpoint `POST` untuk mengirim pesan & menerima balasan bot.
- `api/history.php` — Endpoint `GET` / `DELETE` untuk riwayat percakapan per sesi.
- `api/intents.php` — Endpoint `GET` / `POST` / `DELETE` untuk mengelola intent di database SQL.
- `database/schema.sql` — Skema & data awal untuk MySQL / MariaDB.
- `database/schema_sqlite.sql` — Skema & data awal untuk SQLite.

## Cara Menjalankan

### Opsi 1: Dengan MySQL (XAMPP / Laragon)
1. Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Impor file `database/schema.sql` melalui phpMyAdmin (database `chatbot_rasa` akan dibuat otomatis).
3. Salin atau arahkan root folder proyek ke `htdocs` (atau jalankan PHP server lokal di folder ini).
4. Buka di browser, badge database di pojok kiri atas akan tampil `mysql`.

### Opsi 2: Cepat dengan PHP Built-in Server (SQLite otomatis)
Jika MySQL belum dijalankan, aplikasi otomatis membuat `database/chatbot.sqlite` dari `database/schema_sqlite.sql`:

```powershell
D:\xampp\php\php.exe -n -d extension_dir=D:\xampp\php\ext -d extension=pdo_mysql -d extension=pdo_sqlite -S localhost:8000
```

Lalu buka `http://localhost:8000` di browser.
=======
# Tubes IPPL Kelompok 2

Jundi Amru Abbas Difaullah (103112400143)

Devi Yuliana (103112400151)

Zalfa Athallah Pasha H (103112400196)

Fandika Primadani (103112400231)
>>>>>>> origin/main
