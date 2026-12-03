# SiRNaMa (Sistem Informasi, Reminder, dan Layanan Mahasiswa)

Platform CRM layanan akademik & kemahasiswaan terintegrasi WhatsApp Fonnte, Chatbot Web, dan Live Chat Admin terpusat. Dirancang dengan prinsip **Dual-Environment (Local Laragon & Instant Serverless Hosting Ready)** serta model multi-kampus (*white-label generic*).

---

## 1. Fitur Utama Sistem

1. **Pengelolaan Informasi Kampus Satu Pintu (`CampusInformation`):**
   - Admin mengelola informasi berbasis kategori: *Akademik*, *Kalender Akademik*, *Jadwal Perkuliahan & Ujian*, *Pengumuman Kampus*, *Kegiatan & Agenda*, *Administrasi Layanan*, dan *Informasi Pembayaran*.
   - Data yang dipublikasikan menjadi satu sumber kebenaran tunggal (*Single Source of Truth*) yang otomatis menyuplai portal web publik, chatbot website, dan chatbot WhatsApp Fonnte.
2. **Dual-Channel Chatbot (Web & WhatsApp Fonnte):**
   - Chatbot responsif berbasis angka dan kata kunci terstruktur tanpa ketergantungan AI generatif.
   - Sinkronisasi instan dengan perubahan data kampus dan informasi terbaru.
3. **Live Chat Admin Terpusat (`LiveChatController`):**
   - Eskalasi otomatis percakapan dari mode `BOT_ACTIVE` ke `WAITING_ADMIN`.
   - Admin dapat mengambil alih percakapan (`ADMIN_ACTIVE`), membalas langsung ke nomor WhatsApp mahasiswa melalui API Fonnte, dan mengembalikan sesi ke bot (`CLOSED` / `BOT_ACTIVE`).
   - Pencatatan identitas otomatis (NIM, Nama Mahasiswa, nomor kontak, serta kanal asal percakapan).
4. **Reminder Akademik & Pembayaran (`PaymentReminder`):**
   - Pengiriman pengingat manual maupun otomatis berbasis scheduler.
   - Pilihan target penerima yang fleksibel: seluruh mahasiswa aktif, mahasiswa per kelas reguler, personal per mahasiswa, atau nomor kustom.
   - Audit log pengiriman per nomor mahasiswa secara real-time.
5. **Keamanan & Otorisasi Berlapis:**
   - 3 Role Akun: `Superadmin`, `Admin Reguler`, dan `Admin Chat` (dibatasi khusus live chat).
   - Rate limiting / throttling `throttle:60,1` pada login, chatbot web, dan webhook.
   - Header proteksi no-cache (`PreventBackHistory`) untuk memblokir celah tombol back setelah logout.
   - Validasi ketat payload webhook WhatsApp (anti-fuzzing & filter nomor telepon).

---

## 2. Akun Demo Default (Hasil Seeder)

- **URL Portal Publik:** `http://localhost/crm_layanan_mahasiswa/public/` (atau `http://127.0.0.1:8000`)
- **URL Login Admin:** `http://localhost/crm_layanan_mahasiswa/public/login` (atau `http://127.0.0.1:8000/login`)
- **Akun Superadmin:**
  - Email: `superadmin@unpam.ac.id` (atau `admin@unpam.ac.id`)
  - Password: `password123`
- **Akun Admin Chat:**
  - Email: `adminchat@unpam.ac.id`
  - Password: `password123`

---

## 3. Cara Instalasi & Menjalankan Secara Lokal di Laragon

1. **Prasyarat & Clone Proyek:**
   - Pastikan **Laragon** (Apache + MySQL + PHP `>= 8.2`, disarankan `8.3` atau `8.5`), **Composer**, dan **Node.js (npm)** sudah terpasang.
   - Clone repositori ke direktori web Laragon, lalu masuk ke folder proyek:
     ```powershell
     git clone https://github.com/mizuhashi26/SiRNaMa.git C:\laragon\www\crm_layanan_mahasiswa
     cd C:\laragon\www\crm_layanan_mahasiswa
     ```
2. **Aktifkan Layanan Laragon & Buat Database:**
   - Jalankan modul **Apache** dan **MySQL** di Laragon (`Start All`).
   - Buat database MySQL baru bernama `crm_layanan_mahasiswa` (melalui HeidiSQL / phpMyAdmin / MySQL CLI).
3. **Konfigurasi Environment (`.env`):**
   - Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database lokal (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=crm_layanan_mahasiswa`, `DB_USERNAME=root`, `DB_PASSWORD=`):
     ```powershell
     Copy-Item .env.example .env
     ```
4. **Install Dependensi, Generate Key, Migrasi & Seeder:**
   ```powershell
   composer install
   npm install
   php artisan key:generate
   php artisan migrate --seed
   ```
5. **Kompilasi Aset Frontend (Vite / Tailwind CSS):**
   ```powershell
   npm run build
   ```
6. **Buka Aplikasi di Browser Lokal:**
   - **Cara 1 (Laragon Dev Server - disarankan):**
     ```powershell
     php artisan serve
     ```
     Akses di browser melalui `http://127.0.0.1:8000` (login admin: `http://127.0.0.1:8000/login`).
   - **Cara 2 (Apache Laragon):**
     Akses via `http://localhost/crm_layanan_mahasiswa/public/` (atau arahkan `DocumentRoot` Virtual Host Apache Laragon ke `C:/laragon/www/crm_layanan_mahasiswa/public` agar dapat diakses langsung lewat `http://crm_layanan_mahasiswa.test/`).
7. **Jalankan Scheduler Reminder Otomatis (Opsional):**
   ```powershell
   php artisan schedule:work
   ```

---

## 4. Konfigurasi WhatsApp (Fonnte) & Webhook

1. Masukkan token Fonnte ke file `.env` (atau melalui menu Pengaturan di Dashboard Superadmin):
   ```env
   FONNTE_TOKEN=token_fonnte_anda
   FONNTE_API_URL=https://api.fonnte.com/send
   FONNTE_WEBHOOK_SECRET=
   ```
2. Saat pengujian di komputer lokal, gunakan tunneling (seperti Cloudflare Tunnel atau ngrok) agar webhook cloud Fonnte dapat mencapai komputer lokal:
   ```powershell
   ngrok http 8000
   ```
3. Arahkan Webhook URL di dashboard Fonnte ke endpoint:
   ```text
   https://domain-tunnel-anda/api/webhook/fonnte
   ```

---

## 5. Pengujian Sistem Otomatis

Seluruh alur fitur, keamanan role, validasi webhook, dan isolasi data telah diverifikasi melalui rangkaian pengujian otomatis end-to-end:
```powershell
php artisan test
```
Hasil: **40 pengujian lulus 100% (321 assertions pass)**.

---

## 6. Lisensi & Hak Cipta

Proyek **SiRNaMa (Sistem Informasi Reminder dan Layanan Mahasiswa)** dilindungi oleh *Academic & Personal Use License (Non-Commercial)* &copy; 2026 Muhammad Hilmi Aaqilah (MHA-Project).

- **Diperbolehkan:** Menggunakan, mempelajari, menyalin, dan memodifikasi kode sumber untuk keperluan akademik, pembelajaran, evaluasi tugas kuliah, maupun penggunaan pribadi (non-komersial).
- **Dilarang:** Menjual, menyewakan, melisensikan ulang, atau menggunakan sebagian/seluruh perangkat lunak ini (termasuk hasil modifikasi) untuk tujuan komersial maupun operasional bisnis tanpa izin tertulis dari Pemegang Hak Cipta.
- **Teks Lengkap:** Lihat file [LICENSE](LICENSE).
