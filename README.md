# InfoHilang

InfoHilang adalah platform berbasis Laravel untuk membuat, mencari, dan menindaklanjuti laporan kehilangan orang, hewan, dan barang.

## Fitur

### User

- Registrasi, login, reset password, dan login Google.
- Dashboard pribadi dengan statistik laporan, status laporan, dan laporan terbaru.
- Membuat, melihat, mengubah, menghapus, dan mencetak poster laporan.
- Laporan orang hilang, hewan hilang, dan barang hilang.
- Lokasi terakhir berbasis koordinat dan peta.
- Upload foto serta dokumen pendukung.
- Cek duplikat laporan menggunakan Gemini AI.
- Laporan penemuan dan konfirmasi laporan ditemukan.
- Komentar, artikel, pengaturan profil, serta verifikasi email OTP.
- Customer chat dengan pemisahan percakapan berdasarkan user login atau session guest.

### Admin

- Dashboard statistik dan grafik laporan berdasarkan tanggal.
- Pengelolaan laporan berdasarkan kategori, status, dan rentang tanggal.
- Pengelolaan user dan chat.
- Customer service chat dengan pagination, notifikasi unread, WebSocket, dan polling fallback.
- Audit log tindakan penting dan perubahan status.

### Keamanan dan integritas data

- User hanya dapat mengubah atau menghapus laporan miliknya sendiri.
- `user_id` laporan ditentukan dari user yang sedang login.
- Status `Ditemukan` memerlukan laporan penemuan yang sudah dikonfirmasi.
- Laporan duplikat ditolak di backend dan submit form diblokir di frontend.
- Data jenis dan ras hewan disimpan di database.

## Teknologi

- PHP 8.1+, Laravel 10, dan Livewire 3.
- Blade, Tailwind CSS, Alpine.js, dan Vite.
- MySQL/MariaDB.
- Laravel Broadcasting/Reverb.
- Gemini API untuk deteksi duplikat dan chatbot.
- Leaflet, DataTables, dan DomPDF.

## Instalasi

Persyaratan: PHP >= 8.1, Composer, Node.js/npm, MySQL/MariaDB, serta ekstensi PHP standar Laravel.

```bash
git clone <repository-url>
cd infoHilang
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, kemudian jalankan:

```bash
php artisan migrate
php artisan storage:link
php artisan db:seed
npm run build
php artisan serve
```

Saat development, Vite dapat dijalankan dengan:

```bash
npm run dev
```

## Konfigurasi Gemini AI

```env
GEMINI_API_KEY=your-gemini-api-key
GEMINI_MODEL=gemini-1.5-flash-latest
```

Konfigurasi ini digunakan untuk cek duplikat dan chatbot.

## Konfigurasi email

```env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Gunakan SMTP provider production yang sesuai untuk deployment nyata.

## Konfigurasi realtime

```env
BROADCAST_DRIVER=reverb
REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http
```

Jalankan Reverb saat development:

```bash
php artisan reverb:start
```

Jika WebSocket tidak tersedia, customer chat tetap menggunakan polling fallback.

## Pengujian

```bash
php artisan test
php artisan view:cache
php artisan route:list
php artisan migrate:status
```

## Struktur penting

```text
app/Http/Controllers/Admin       Controller admin
app/Http/Controllers/Dashboard   Controller dashboard user
app/Livewire                     Komponen Livewire
app/Models                       Model Eloquent
app/Services                     Logika bisnis dan integrasi AI
database/migrations              Struktur database
resources/views                  Template Blade
routes/web.php                   Route web user dan admin
```

## Catatan deployment

- Jangan menjalankan `migrate:fresh --seed` pada production.
- Pastikan `APP_DEBUG=false` pada production.
- Jalankan queue worker jika pengiriman email menggunakan queue.
- Pastikan konfigurasi Reverb dan reverse proxy/WebSocket sudah aktif.

## Lisensi

MIT.

## Kontribusi

Buat branch baru, jalankan test, lalu ajukan pull request dengan ringkasan perubahan dan langkah pengujian.
