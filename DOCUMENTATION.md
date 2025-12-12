# Sistem Pengaduan Masyarakat

Sistem web berbasis Laravel 12 untuk mengelola pengaduan dari masyarakat dengan dua role utama: **Masyarakat** dan **Admin**.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Database Schema](#database-schema)
- [Instalasi & Setup](#instalasi--setup)
- [Panduan Penggunaan](#panduan-penggunaan)
- [API Endpoints](#api-endpoints)
- [Struktur File](#struktur-file)

---

## ✨ Fitur Utama

### 1. Untuk Masyarakat (Citizen)
- ✅ **Registrasi & Login** - Sistem autentikasi yang aman
- ✅ **Buat Pengaduan** - Form untuk membuat laporan baru dengan kategori, judul, deskripsi, dan upload media (foto/video)
- ✅ **Lihat Status** - Dashboard untuk melihat status semua laporan (Menunggu, Diproses, Selesai, Ditolak)
- ✅ **Riwayat Laporan** - Daftar lengkap semua laporan yang dibuat
- ✅ **Komunikasi** - Mengirim pesan balasan/komentar kepada admin
- ✅ **Edit Laporan** - Edit atau batalkan laporan (hanya jika masih pending)
- ✅ **Notifikasi** - Menerima notifikasi otomatis saat ada perubahan status
- ✅ **Kelola Profil** - Edit data pribadi, foto profil, ubah password

### 2. Untuk Admin
- ✅ **Dashboard Statistik** - Visualisasi data: jumlah laporan, grafik status, tren bulanan
- ✅ **Kelola Pengaduan** - Melihat semua laporan dengan filter tanggal, kategori, status
- ✅ **Tanggapan Laporan** - Memberikan respons tertulis kepada masyarakat
- ✅ **Ubah Status** - Mengelola status laporan (pending → processing → resolved/rejected)
- ✅ **Manajemen Kategori** - CRUD kategori laporan
- ✅ **Manajemen Data Masyarakat** - View dan kelola data pengguna
- ✅ **Manajemen Admin** - Tambah/edit/hapus admin lain
- ✅ **Export Data** - Export laporan ke PDF dan Excel
- ✅ **Arsip Laporan** - Arsipkan laporan yang sudah selesai

---

## 🏗️ Arsitektur Sistem

### Stack Teknologi
- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade Templates + Tailwind CSS + Alpine.js
- **Database:** MySQL/MariaDB
- **Authentication:** Laravel Breeze
- **File Storage:** Local/Public Storage

### Struktur MVC
```
app/
├── Http/Controllers/
│   ├── Admin/
│   │   ├── ComplaintController.php      # Kelola pengaduan
│   │   ├── UserController.php           # Kelola pengguna
│   │   └── CategoryController.php       # Kelola kategori
│   └── Citizen/
│       ├── ComplaintController.php      # Buat & lihat pengaduan
│       └── ProfileController.php        # Profil & notifikasi
├── Models/
│   ├── User.php                         # Model pengguna
│   ├── Complaint.php                    # Model pengaduan
│   ├── Category.php                     # Model kategori
│   ├── Comment.php                      # Model komentar
│   ├── ComplaintMedia.php               # Model media
│   ├── Notification.php                 # Model notifikasi
│   └── ComplaintHistory.php             # Model history
├── Policies/
│   └── ComplaintPolicy.php              # Authorization policy
└── Http/Middleware/
    ├── IsAdmin.php                      # Middleware admin
    └── IsCitizen.php                    # Middleware citizen
```

---

## 🗄️ Database Schema

### Tabel Users
```sql
- id: Primary Key
- name: Nama pengguna
- email: Email (unique)
- password: Password terenkripsi
- role: citizen | admin | superadmin
- phone: Nomor telepon
- address: Alamat
- photo: Foto profil
- status: active | inactive | suspended
- bio: Biografi singkat
- last_login_at: Waktu login terakhir
- created_at, updated_at: Timestamps
```

### Tabel Complaints
```sql
- id: Primary Key
- user_id: FK to users (pembuat laporan)
- category_id: FK to categories
- title: Judul laporan
- description: Deskripsi laporan
- status: pending | processing | resolved | rejected
- admin_response: Respons dari admin
- assigned_to: FK to users (admin yang ditugaskan)
- processed_at: Waktu mulai diproses
- resolved_at: Waktu selesai
- is_archived: Status arsip
- created_at, updated_at: Timestamps
```

### Tabel Categories
```sql
- id: Primary Key
- name: Nama kategori (unique)
- description: Deskripsi kategori
- icon: Emoji/icon
- order: Urutan tampilan
- is_active: Status aktif
- created_at, updated_at: Timestamps
```

### Tabel Complaint_Media
```sql
- id: Primary Key
- complaint_id: FK to complaints
- file_path: Path file di storage
- type: image | video
- mime_type: Tipe MIME file
- size: Ukuran file dalam bytes
- created_at, updated_at: Timestamps
```

### Tabel Comments
```sql
- id: Primary Key
- complaint_id: FK to complaints
- user_id: FK to users (pembuat komentar)
- content: Isi komentar
- user_type: citizen | admin
- created_at, updated_at: Timestamps
```

### Tabel Notifications
```sql
- id: Primary Key
- user_id: FK to users
- complaint_id: FK to complaints
- title: Judul notifikasi
- message: Pesan notifikasi
- type: status_changed | new_comment | assigned
- is_read: Status terbaca
- read_at: Waktu dibaca
- created_at, updated_at: Timestamps
```

### Tabel Complaint_History
```sql
- id: Primary Key
- complaint_id: FK to complaints
- user_id: FK to users (yang melakukan aksi)
- action: created | status_changed | commented | archived
- old_value: Nilai lama
- new_value: Nilai baru
- description: Deskripsi aksi
- created_at, updated_at: Timestamps
```

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL/MariaDB
- Node.js & npm

### Langkah-langkah Instalasi

1. **Clone Repository**
```bash
cd c:\pengaduan-masyarakat
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_masyarakat
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan Migrations & Seeders**
```bash
php artisan migrate --seed
```

6. **Build Assets (CSS/JS)**
```bash
npm run build
# atau untuk development:
npm run dev
```

7. **Generate Symbolic Link untuk Storage**
```bash
php artisan storage:link
```

8. **Jalankan Server**
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

### Test Accounts
```
Super Admin:
- Email: superadmin@example.com
- Password: password

Admin:
- Email: admin@example.com
- Password: password

Citizen:
- Email: citizen@example.com
- Password: password
```

---

## 📖 Panduan Penggunaan

### Untuk Masyarakat

#### 1. Registrasi & Login
- Klik "Daftar" di homepage
- Isi form dengan email dan password
- Konfirmasi email Anda
- Login dengan kredensial yang telah terdaftar

#### 2. Buat Pengaduan Baru
- Masuk ke menu "Laporan Saya" → "Buat Laporan Baru"
- Pilih kategori yang sesuai
- Isi judul laporan (singkat, jelas)
- Tuliskan deskripsi detail (minimal 10 karakter)
- Upload foto/video maksimal 5 file (max 5MB per file)
- Klik "Kirim Laporan"

#### 3. Lihat Status Laporan
- Dashboard menampilkan ringkasan status laporan
- Klik pada laporan untuk melihat detail lengkap
- Lihat riwayat perubahan status dan respons admin

#### 4. Edit Laporan
- Laporan hanya dapat diedit jika status masih "Menunggu"
- Klik "Edit" pada laporan yang ingin diubah
- Ubah data yang diperlukan
- Tambah atau hapus media
- Klik "Simpan Perubahan"

#### 5. Batalkan Laporan
- Laporan dapat dibatalkan jika status "Menunggu" atau "Diproses"
- Klik "Batalkan Laporan" pada detail laporan
- Konfirmasi pembatalan

#### 6. Komunikasi dengan Admin
- Di halaman detail laporan, bagian "Komentar"
- Ketik pesan Anda dan klik "Kirim Komentar"
- Admin akan merespons di bagian komentar yang sama

#### 7. Notifikasi
- Notifikasi otomatis akan dikirim saat:
  - Status laporan berubah
  - Admin memberikan respons/komentar
  - Laporan selesai diproses
- Lihat semua notifikasi di menu "Notifikasi"

#### 8. Kelola Profil
- Klik profil di top-right → "Profil Saya"
- Edit data pribadi, foto profil
- Ubah password di menu "Ubah Password"

---

### Untuk Admin

#### 1. Dashboard Admin
- **Statistik Ringkas:** Total laporan, status breakdown, perbandingan periode
- **Grafik Tren:** Visualisasi laporan per hari dalam 7 hari terakhir
- **Laporan Terbaru:** Daftar 10 laporan terbaru yang masuk

#### 2. Kelola Pengaduan
- Masuk ke menu "Pengaduan"
- **Filter:** Berdasarkan status, kategori, tanggal, pencarian teks
- **Sortir:** Berdasarkan tanggal dibuat atau diubah
- **Tombol Aksi:**
  - 👁️ **Lihat Detail** - Buka detail lengkap laporan
  - ✏️ **Edit Status** - Ubah status laporan
  - 👤 **Tugaskan** - Berikan ke admin lain
  - 💬 **Respons** - Berikan tanggapan
  - 📦 **Arsipkan** - Pindahkan ke arsip

#### 3. Detail Pengaduan & Respons
- Lihat:
  - Data pelapor (nama, kontak, alamat)
  - Detail laporan (kategori, deskripsi, media)
  - Riwayat lengkap perubahan status
  - Semua komentar/respons sebelumnya

- Aksi:
  - **Ubah Status:** Pending → Processing → Resolved/Rejected
  - **Tugaskan:** Pilih admin untuk menangani
  - **Tambah Respons:** Ketik pesan untuk masyarakat
  - **Lihat Media:** Preview foto/video laporan

#### 4. Export Laporan
- Menu "Pengaduan" → "Export"
- Pilih format: PDF atau Excel
- Filter data sesuai kebutuhan (status, kategori, tanggal)
- Klik "Export"

#### 5. Manajemen Kategori
- Menu "Kategori"
- **Tambah Kategori:**
  - Klik "Tambah Kategori"
  - Isi nama, deskripsi, icon
  - Tentukan urutan tampilan
  - Klik "Simpan"

- **Edit Kategori:**
  - Klik "Edit" pada kategori
  - Ubah informasi
  - Klik "Simpan"

- **Aktifkan/Nonaktifkan:**
  - Toggle status aktif/nonaktif
  - Kategori yang nonaktif tidak akan tampil di form masyarakat

#### 6. Manajemen Pengguna
- Menu "Pengguna"

**Filter & Cari:**
- Berdasarkan role (Masyarakat, Admin)
- Berdasarkan status (Aktif, Nonaktif, Suspend)
- Pencarian nama/email

**Tambah Admin Baru:**
- Klik "Tambah Admin"
- Isi nama, email, password
- Pilih role: Admin atau Super Admin
- Klik "Simpan"

**Kelola Pengguna:**
- Klik nama pengguna untuk lihat detail
- **Edit:** Ubah nama, email, kontak
- **Deaktifkan:** Nonaktifkan akun pengguna
- **Aktivkan:** Aktifkan kembali akun
- **Hapus:** Hapus pengguna dari sistem

#### 7. Dashboard Analytics
- **Statistik Keseluruhan:**
  - Total pengaduan, masyarakat, admin
  - Breakdown status laporan
  
- **Laporan per Kategori:**
  - Top 5 kategori dengan laporan terbanyak
  
- **Tren Laporan:**
  - Grafik laporan per hari (7 hari terakhir)
  - Breakdown berdasarkan status

---

## 📡 API Endpoints

### Authentication Routes
```
GET  /login                              # Login page
POST /login                              # Process login
GET  /register                           # Register page
POST /register                           # Process register
POST /logout                             # Logout
```

### Citizen Routes (`/citizen`)

**Complaints**
```
GET    /citizen/dashboard                               # Dashboard
GET    /citizen/complaints                              # List complaints
GET    /citizen/complaints/create                       # Create form
POST   /citizen/complaints                              # Store complaint
GET    /citizen/complaints/{complaint}                  # Show detail
GET    /citizen/complaints/{complaint}/edit             # Edit form
PATCH  /citizen/complaints/{complaint}                  # Update complaint
POST   /citizen/complaints/{complaint}/cancel           # Cancel complaint
DELETE /citizen/complaints/media/{media}                # Delete media
POST   /citizen/complaints/{complaint}/comments         # Add comment
POST   /citizen/notifications/mark-read                 # Mark notifications read
```

**Profile**
```
GET    /citizen/profile                                 # Show profile
GET    /citizen/profile/edit                            # Edit form
PATCH  /citizen/profile                                 # Update profile
GET    /citizen/profile/password                        # Change password form
PATCH  /citizen/profile/password                        # Update password
GET    /citizen/notifications                           # View notifications
```

### Admin Routes (`/admin`)

**Dashboard**
```
GET    /admin/dashboard                                 # Admin dashboard
```

**Complaints**
```
GET    /admin/complaints                                # List all complaints
GET    /admin/complaints/{complaint}                    # Show detail
PATCH  /admin/complaints/{complaint}/status             # Update status
PATCH  /admin/complaints/{complaint}/assign             # Assign admin
POST   /admin/complaints/{complaint}/response           # Add response
PATCH  /admin/complaints/{complaint}/archive            # Archive
PATCH  /admin/complaints/{complaint}/restore            # Restore from archive
GET    /admin/complaints/export/pdf                     # Export PDF
GET    /admin/complaints/export/excel                   # Export Excel
```

**Users**
```
GET    /admin/users                                     # List users
GET    /admin/users/{user}                              # Show user detail
GET    /admin/users/create                              # Create admin form
POST   /admin/users                                     # Store new admin
GET    /admin/users/{user}/edit                         # Edit form
PATCH  /admin/users/{user}                              # Update user
PATCH  /admin/users/{user}/deactivate                   # Deactivate user
PATCH  /admin/users/{user}/activate                     # Activate user
DELETE /admin/users/{user}                              # Delete user
```

**Categories**
```
GET    /admin/categories                                # List categories
GET    /admin/categories/create                         # Create form
POST   /admin/categories                                # Store category
GET    /admin/categories/{category}/edit                # Edit form
PATCH  /admin/categories/{category}                     # Update category
PATCH  /admin/categories/{category}/toggle              # Toggle active
DELETE /admin/categories/{category}                     # Delete category
```

---

## 📁 Struktur File

```
pengaduan-masyarakat/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── ComplaintController.php
│   │   │   │   ├── UserController.php
│   │   │   │   └── CategoryController.php
│   │   │   └── Citizen/
│   │   │       ├── ComplaintController.php
│   │   │       └── ProfileController.php
│   │   └── Middleware/
│   │       ├── IsAdmin.php
│   │       └── IsCitizen.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Complaint.php
│   │   ├── Category.php
│   │   ├── Comment.php
│   │   ├── ComplaintMedia.php
│   │   ├── Notification.php
│   │   └── ComplaintHistory.php
│   └── Policies/
│       └── ComplaintPolicy.php
├── database/
│   ├── migrations/
│   │   ├── 2025_01_01_000003_create_roles_table.php
│   │   ├── 2025_01_01_000004_create_categories_table.php
│   │   ├── 2025_01_01_000005_create_complaints_table.php
│   │   ├── 2025_01_01_000006_create_complaint_media_table.php
│   │   ├── 2025_01_01_000007_create_comments_table.php
│   │   ├── 2025_01_01_000008_create_notifications_table.php
│   │   ├── 2025_01_01_000009_add_fields_to_users_table.php
│   │   └── 2025_01_01_000010_create_complaint_history_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── CategorySeeder.php
│   └── factories/
│       └── UserFactory.php
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── complaints/
│   │   │   ├── users/
│   │   │   └── categories/
│   │   ├── citizen/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── complaints/
│   │   │   └── profile/
│   │   └── auth/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── storage/
│   └── app/
│       └── public/
│           └── complaints/
├── bootstrap/
│   └── app.php
├── config/
├── .env.example
├── package.json
├── composer.json
├── vite.config.js
└── README.md (file ini)
```

---

## 🔒 Security Features

1. **Authentication & Authorization**
   - Laravel Breeze untuk autentikasi
   - Middleware untuk role-based access control
   - Policies untuk fine-grained authorization

2. **Data Protection**
   - Password terenkripsi dengan bcrypt
   - CSRF protection pada semua form
   - SQL injection prevention via Eloquent ORM
   - XSS protection via Blade escaping

3. **File Upload Security**
   - Validasi tipe file (whitelist: jpeg, png, jpg, gif, mp4, webm)
   - Validasi ukuran file (max 5MB per file)
   - File disimpan di direktori yang aman
   - Symbolic link untuk public access

4. **Rate Limiting** (Optional - dapat diimplementasikan)
   - Limit request per IP
   - Limit complaint creation per user

---

## 🐛 Troubleshooting

### Database Migration Error
```bash
# Reset database (development only!)
php artisan migrate:fresh --seed

# Atau rollback one step
php artisan migrate:rollback
```

### Storage Link Error
```bash
# Hapus symbolic link lama jika ada
rm public/storage

# Buat symbolic link baru
php artisan storage:link
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Permission Issues
```bash
# Set folder permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

---

## 📦 Packages yang Digunakan

- **laravel/framework** - Web framework
- **laravel/breeze** - Authentication scaffolding
- **laravel/tinker** - REPL untuk debugging
- **tailwindcss** - CSS framework
- **alpinejs** - Lightweight JavaScript framework

### Optional Packages (untuk development lebih lanjut)
```bash
# PDF Export
composer require barryvdh/laravel-dompdf

# Excel Export
composer require maatwebsite/excel

# Real-time notifications (Pusher)
composer require pusher/pusher-php-server

# Task scheduling & queue
php artisan queue:table
php artisan queue:failed-table
```

---

## 📝 Lisensi

Sistem Pengaduan Masyarakat ini dibuat untuk kebutuhan publik dan dapat dimodifikasi sesuai kebutuhan.

---

## 👥 Support & Kontribusi

Untuk pertanyaan atau saran, silakan hubungi tim development.

**Dibuat dengan ❤️ menggunakan Laravel 12**
