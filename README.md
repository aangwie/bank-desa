# LKD System - Layanan Keuangan Digital

LKD System adalah aplikasi manajemen keuangan digital untuk Lembaga Keuangan Desa (Bank Desa) yang dirancang untuk mengelola simpan pinjam, keanggotaan, dan laporan keuangan secara efisien, transparan, dan modern.

![LKD System Preview](public/preview.png)

## 🌟 Fitur Unggulan

### 1. Portal Publik & Pendaftaran

- **Landing Page Modern**: Halaman depan yang informatif dan estetis (Dark Mode & Glassmorphism).
- **Pendaftaran Anggota Mandiri**: Calon nasabah dapat mendaftar sendiri dengan mengunggah KTP.
- **Sistem Persetujuan**: Pendaftaran baru harus disetujui oleh Admin sebelum bisa login.
- **Cek Angsuran Publik**: Fitur bagi nasabah untuk mengecek sisa angsuran hanya dengan NIK dan Kode Internal tanpa perlu login.

### 2. Manajemen Simpanan (Tabungan)

- **Simpanan Wajib & Sukarela**: Pencatatan otomatis simpanan wajib saat pencairan pinjaman.
- **Pengajuan Penarikan**: Nasabah dapat mengajukan penarikan saldo (sebagian atau penuh).
- **Workflow Persetujuan**: Admin dapat menyetujui, menolak, atau membatalkan pencairan dana.
- **Riwayat Transaksi**: Log lengkap riwayat masuk dan keluar dana simpanan.

### 3. Manajemen Pinjaman (Kredit)

- **Pengajuan Pinjaman**: Form pengajuan pinjaman yang mudah.
- **Kalkulasi Otomatis**: Perhitungan bunga flat, denda keterlambatan, dan total angsuran otomatis.
- **Persetujuan & Pencairan**: Workflow validasi admin untuk menyetujui dan mencairkan dana.
- **Pembayaran Angsuran**: Dukungan pembayaran angsuran dengan validasi kelebihan bayar (masuk ke saldo sukarela).
- **Pelunasan Dipercepat & Bonus**: Sistem otomatis menghitung potongan bunga (rebate) jika nasabah melunasi lebih awal.

### 4. Manajemen Keuangan & Laporan

- **Dashboard Finansial**: Grafik dan ringkasan real-time untuk Modal, Profit, dan Biaya Operasional.
- **Manajemen Modal**: Pelacakan modal awal dan tambahan modal lembaga.
- **Biaya Operasional**: Pencatatan pengeluaran operasional (Gaji, Listrik, ATK, dll).
- **Laporan Laba/Rugi**: Kalkulasi otomatis laba bersih berdasarkan pendapatan bunga dikurangi biaya operasional.

### 5. Manajemen Pengguna & Keamanan

- **Role-Based Access**: Akses terpisah untuk Admin dan Nasabah (Member).
- **Profil Pengguna**: Manajemen data diri, foto profil, dan ubah password.
- **Verifikasi KTP**: Penyimpanan aman dokumen identitas nasabah.

### 6. Pengaturan Sistem Global

- **Konfigurasi Dinamis**: Admin dapat mengubah suku bunga (%), biaya admin, denda, dan plafon pinjaman tanpa menyentuh kodingan.

## 🛠 Teknologi

Aplikasi ini dibangun menggunakan teknologi web modern:

- **Framework**: [Laravel 11](https://laravel.com) (PHP)
- **Database**: SQLite / MySQL
- **Frontend**: Blade Templates
- **Styling**: [Tailwind CSS](https://tailwindcss.com) v4
- **Interactivity**: [Alpine.js](https://alpinejs.dev) & jQuery
- **Tables**: DataTables.net (Server-side & Client-side searching/sorting)

## 🚀 Instalasi

Ikuti langkah berikut untuk menjalankan proyek di lokal:

1.  **Clone Repository**

    ```bash
    git clone https://github.com/aangwie/bank-desa.git
    cd bank-desa
    ```

2.  **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3.  **Setup Environment**
    Salin file `.env.example` ke `.env` dan atur database.

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Migrasi Database & Seeder**

    ```bash
    php artisan migrate --seed
    ```

    _Seeder akan membuat akun Admin default: `admin@lkd.com` / `password`_

5.  **Jalankan Aplikasi**
    ```bash
    npm run dev
    php artisan serve
    ```

## 📱 Tampilan Mobile

Aplikasi ini didesain _Fully Responsive_ untuk kenyamanan akses melalui Smartphone, Tablet, maupun Desktop.

---

© 2026 Layanan Keuangan Digital.
