# 🎓 CBT Application - Computer Based Test

Aplikasi **Computer Based Test (CBT)** berbasis web yang dibangun menggunakan **Laravel 12**, **Vue.js 3**, dan **Inertia.js**. Aplikasi ini dirancang untuk memudahkan sekolah dalam menyelenggarakan ujian online dengan fitur manajemen soal, ujian, penilaian otomatis, dan **sistem anti-kecurangan (proctoring)**.

---

## ✨ Fitur Utama

### 👨‍🏫 Admin Panel
- **Dashboard** dengan statistik (total siswa, soal, ujian aktif, rata-rata nilai)
- **Manajemen Siswa** (CRUD + Import Excel)
- **Manajemen Soal** dengan kategori **Kelas (X, XI, XII)** dan **Jurusan (IPA, IPS, Bahasa, Umum)**
- **Import Soal dari Excel** + Download Template
- **Manajemen Ujian** (Jadwal, Durasi, KKM, Acak Soal, Tampil/Sembunyi Nilai)
- **Pilih Soal untuk Ujian** berdasarkan Kelas & Jurusan
- **Laporan Nilai** per ujian + Export CSV

### 👩‍🎓 Student Panel
- **Dashboard** dengan statistik ujian
- **Daftar Ujian Tersedia** (sesuai Kelas & Jurusan)
- **Pengerjaan Ujian** dengan Timer Real-Time
- **Auto-save Jawaban**
- **Penilaian Otomatis**
- **Riwayat Nilai** dengan filter & statistik
- **Nilai disembunyikan** jika Admin tidak menampilkan

### 🔒 Fitur Anti-Kecurangan (Proctoring)
- **Fullscreen Mode Otomatis** - Layar otomatis fullscreen saat ujian dimulai
- **Disable Right Click** - Mencegah klik kanan (copy-paste)
- **Disable Keyboard Shortcuts** - Blokir F12, Ctrl+C/V/A/P, Ctrl+U, Ctrl+Shift+I/J, ESC, F11
- **Disable Text Selection** - Mencegah seleksi teks soal
- **Deteksi Keluar Fullscreen** - Peringatan & penghitungan pelanggaran (3x = ujian diakhiri)
- **Deteksi Pindah Tab/Aplikasi** - Peringatan & penghitungan pelanggaran (3x = ujian diakhiri)
- **Interval Checker** - Memastikan deteksi akurat setiap 1 detik
- **Visual Warning Counter** - Menampilkan jumlah pelanggaran (Fullscreen: X/3 | Tab: Y/3)

---

## 🛠️ Teknologi yang Digunakan

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12 |
| Frontend | Vue.js 3 + Inertia.js |
| Database | MySQL |
| Styling | Tailwind CSS |
| Icons | Heroicons |
| Import/Export | Laravel Excel (Maatwebsite) |

---

## 📋 Persyaratan Sistem

- **PHP** >= 8.1
- **Composer**
- **Node.js** >= 18 + **NPM**
- **MySQL** / MariaDB

---

## 🚀 Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/cbt-capstone.git
cd cbt-capstone

2. Install Backend Dependencies
bash
composer install

3. Install Frontend Dependencies
bash
npm install

4. Setup Environment
bash
cp .env.example .env
php artisan key:generate

5. Konfigurasi Database
Edit file .env:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cbt_db
DB_USERNAME=root
DB_PASSWORD=

APP_TIMEZONE=Asia/Jakarta

6. Jalankan Migration & Seeder
bash
php artisan migrate:fresh --seed

Seeder akan otomatis membuat:
Mata Pelajaran (Matematika, Bahasa Indonesia, dll)
Admin Account

7. Jalankan Aplikasi
Terminal 1 (Laravel):

bash
php artisan serve
Terminal 2 (Vite):

bash
npm run dev

8. Akses Aplikasi
Buka browser dan akses: http://localhost:8000

🔑 Akun Default
Role	Email	Password
Admin	admin@cbt.com	password123
Siswa	(Register sendiri atau import)	Password = NISN

📁 Struktur Folder Penting
text
cbt-capstone/
├── app/
│   ├── Http/Controllers/
│   ├── Imports/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── js/
│       ├── Pages/
│       │   ├── Auth/          # Login & Register
│       │   ├── Dashboard.vue
│       │   ├── Students/      # Admin - Manajemen Siswa
│       │   ├── Questions/     # Admin - Manajemen Soal
│       │   ├── Exams/         # Admin - Manajemen Ujian
│       │   └── Student/       # Siswa - Ujian & Riwayat
│       └── Layouts/
├── routes/
│   └── web.php
└── README.md


📊 Format Import Excel
Import Siswa
nama	email	nisn	kelas	jurusan	telepon	alamat	jenis_kelamin
Budi	budi@mail.com	123	XI	IPA	08123	Jl. A	L

Kelas: X, XI, XII
Jurusan: IPA, IPS, Bahasa, Umum
Jenis Kelamin: L, P
Password default = NISN

Import Soal
kode_mapel	pertanyaan	opsi_a	opsi_b	opsi_c	opsi_d	opsi_e	kunci_jawaban	kelas	jurusan	pembahasan
MTK	2+2=?	3	4	5	6		B	X	IPA	2+2=4
Kode Mapel: MTK, BIN, BIG, FIS, KIM, BIO, SEJ
Kunci Jawaban: A, B, C, D, E

🧪 Testing
Testing sebagai Admin
Login dengan admin@cbt.com / password123
Tambah siswa (manual atau import)
Tambah soal (manual atau import)
Buat ujian & pilih soal
Lihat laporan nilai

Testing sebagai Siswa
Register akun baru (atau gunakan akun yang diimport)
Login sebagai siswa
Buka Ujian Saya → Mulai ujian
Ujian akan otomatis fullscreen - coba keluar fullscreen (ESC) atau pindah tab
Perhatikan counter pelanggaran di bagian bawah
Kerjakan soal dengan timer
Submit & lihat hasil
Cek Riwayat Nilai


Testing Fitur Anti-Kecurangan
Aksi	Hasil yang Diharapkan
Tekan ESC	Diblokir, muncul peringatan
Tekan F11	Diblokir
Klik kanan	Diblokir
Ctrl+C / Ctrl+V	Diblokir
Keluar fullscreen (via gesture/button)	Fullscreen Warning +1, layar kembali fullscreen
Pindah tab (Alt+Tab)	Tab Warning +1
3x pelanggaran	Ujian otomatis diakhiri & submit

📝 Catatan Penting
Timezone
Aplikasi menggunakan Asia/Jakarta (WIB) . Pastikan timezone di .env:

text
APP_TIMEZONE=Asia/Jakarta

Soal & Ujian Berdasarkan Kelas & Jurusan:
Siswa hanya bisa melihat ujian yang sesuai dengan Kelas & Jurusan mereka
Soal yang ditampilkan di ujian juga difilter berdasarkan Kelas & Jurusan ujian
Ujian dengan jurusan "Umum" bisa diakses oleh semua jurusan

Tampil/Sembunyi Nilai
Admin dapat mengatur apakah nilai langsung tampil setelah ujian selesai
Jika tidak, siswa akan melihat "Nilai disembunyikan" di halaman hasil dan riwayat

Keamanan Ujian
Ujian wajib dalam mode fullscreen
Keluar fullscreen atau pindah tab 3x akan mengakhiri ujian secara otomatis
Semua shortcut keyboard yang berpotensi curang diblokir