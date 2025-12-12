# 📋 Sistem Pengaduan Masyarakat

Aplikasi web berbasis **Laravel 12** untuk mengelola pengaduan masyarakat dengan fitur lengkap dan user-friendly interface.

## 🎯 Fitur Utama

### Untuk Masyarakat (Citizen)
- ✅ Registrasi dan login aman
- ✅ Buat pengaduan dengan kategori, judul, deskripsi, dan upload media (foto/video)
- ✅ Lihat status pengaduan (Menunggu, Diproses, Selesai, Ditolak)
- ✅ Edit atau batalkan pengaduan (jika masih pending)
- ✅ Berkomunikasi dengan admin melalui komentar
- ✅ Menerima notifikasi otomatis perubahan status
- ✅ Kelola profil dan ubah password

### Untuk Admin
- ✅ Dashboard dengan statistik dan grafik
- ✅ Kelola semua pengaduan dengan filter lengkap
- ✅ Ubah status pengaduan dan berikan tanggapan
- ✅ Tugaskan pengaduan ke admin lain
- ✅ Manajemen kategori pengaduan
- ✅ Manajemen data masyarakat dan admin
- ✅ Export laporan ke PDF dan Excel
- ✅ Arsipkan pengaduan yang sudah selesai
- ✅ View audit trail (riwayat perubahan)

---

## 🛠️ Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js
- **Database:** MySQL/MariaDB
- **Authentication:** Laravel Breeze
- **Build Tool:** Vite

---

## 📦 Instalasi

### Prasyarat
Pastikan sudah terinstall:
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL/MariaDB
- Node.js & npm
- Git

### Langkah-Langkah Setup

1. **Clone Repository** (jika dari Git)
```bash
git clone <repository-url>
cd pengaduan-masyarakat
```

2. **Install Composer Dependencies**
```bash
composer install
```

3. **Setup Environment File**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_masyarakat
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan Migrations & Seeding**
```bash
php artisan migrate --seed
```

Ini akan membuat 8 tabel dan mengisi data awal termasuk test users.

6. **Install Node Dependencies**
```bash
npm install
```

7. **Build Assets**
```bash
npm run build
# Untuk development mode dengan hot reload:
npm run dev
```

8. **Setup Storage Link**
```bash
php artisan storage:link
```

Ini membuat symbolic link dari `storage/app/public` ke `public/storage` agar file yang di-upload bisa diakses.

9. **Jalankan Development Server**
```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## 👤 Test Accounts

Setelah seeding, tersedia 3 akun uji:

### Super Admin
- **Email:** `superadmin@example.com`
- **Password:** `password`

### Admin
- **Email:** `admin@example.com`
- **Password:** `password`

### Citizen (Masyarakat)
- **Email:** `citizen@example.com`
- **Password:** `password`

Anda juga bisa membuat akun baru dengan mendaftar di halaman registrasi.

---

## 📖 Struktur Folder

```
📦 pengaduan-masyarakat/
├── 📂 app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Controllers untuk Admin
│   │   │   │   ├── ComplaintController.php
│   │   │   │   ├── UserController.php
│   │   │   │   └── CategoryController.php
│   │   │   └── Citizen/            # Controllers untuk Citizen
│   │   │       ├── ComplaintController.php
│   │   │       └── ProfileController.php
│   │   └── Middleware/             # Custom Middleware
│   │       ├── IsAdmin.php
│   │       └── IsCitizen.php
│   ├── Models/                     # Eloquent Models
│   │   ├── User.php
│   │   ├── Complaint.php
│   │   ├── Category.php
│   │   ├── Comment.php
│   │   ├── ComplaintMedia.php
│   │   ├── Notification.php
│   │   └── ComplaintHistory.php
│   └── Policies/
│       └── ComplaintPolicy.php     # Authorization Policies
├── 📂 database/
│   ├── migrations/                 # Database Migrations
│   ├── seeders/                    # Database Seeders
│   └── factories/                  # Model Factories
├── 📂 resources/
│   ├── views/
│   │   ├── layouts/                # Layout templates
│   │   ├── admin/                  # Admin views
│   │   ├── citizen/                # Citizen views
│   │   └── auth/                   # Authentication views
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── 📂 routes/
│   ├── web.php                     # Web routes
│   └── auth.php                    # Auth routes
├── 📂 storage/                     # File storage
│   └── app/
│       └── public/
│           └── complaints/         # Folder untuk upload pengaduan
├── 📂 public/
│   └── storage/ → (symbolic link)
├── 📄 .env.example
├── 📄 composer.json
├── 📄 package.json
├── 📄 vite.config.js
├── 📄 DOCUMENTATION.md             # Dokumentasi lengkap
└── 📄 README.md                    # File ini
```

---

## 🚀 Penggunaan Aplikasi

### Untuk Masyarakat

#### 1. Membuat Pengaduan
1. Login ke dashboard
2. Klik tombol "Laporan Baru"
3. Pilih kategori pengaduan
4. Isi judul dan deskripsi detail
5. Upload foto/video (max 5 file, 5MB per file)
6. Klik "Kirim Laporan"

#### 2. Melihat Status
- Dashboard menampilkan ringkasan status semua laporan
- Klik laporan untuk melihat detail lengkap
- Lihat riwayat perubahan status

#### 3. Komunikasi dengan Admin
- Di halaman detail laporan, bagian "Komentar"
- Tulis pesan dan klik "Kirim Komentar"
- Admin akan merespons di kolom yang sama

#### 4. Notifikasi
- Notifikasi otomatis muncul saat:
  - Status berubah
  - Ada respons dari admin
  - Laporan selesai diproses
- Lihat semua di menu "Notifikasi"

### Untuk Admin

#### 1. Dashboard
- Lihat statistik total pengaduan, breakdown status
- Grafik pengaduan per kategori
- Laporan terbaru yang masuk

#### 2. Kelola Pengaduan
- Menu "Pengaduan" → List semua pengaduan
- Filter: status, kategori, tanggal, pencarian
- Klik laporan untuk detail dan aksi

#### 3. Ubah Status Pengaduan
1. Buka detail pengaduan
2. Klik "Ubah Status"
3. Pilih status baru: Pending → Processing → Resolved/Rejected
4. Tambahkan catatan/respons
5. Klik "Simpan"

#### 4. Tugaskan Pengaduan
1. Di detail pengaduan, bagian "Tugaskan"
2. Pilih admin untuk menangani
3. Klik "Simpan"
4. Admin yang ditugaskan akan menerima notifikasi

#### 5. Manajemen Kategori
- Menu "Kategori"
- Tambah, edit, hapus, atau aktifkan/nonaktifkan kategori
- Kategori yang nonaktif tidak tampil di form masyarakat

#### 6. Manajemen Pengguna
- Menu "Pengguna"
- Lihat daftar masyarakat dan admin
- Tambah admin baru
- Edit, deaktifkan, atau hapus pengguna

#### 7. Export Data
- Menu "Pengaduan" → "Export"
- Filter data sesuai kebutuhan
- Export ke PDF atau Excel

---

## 🔐 Security Features

1. **Authentication:** Password di-hash dengan bcrypt
2. **Authorization:** Role-based access control (Citizen/Admin)
3. **CSRF Protection:** Token protection pada semua form
4. **SQL Injection Prevention:** Eloquent ORM dengan prepared statements
5. **XSS Protection:** Blade automatic escaping
6. **File Upload Security:**
   - Whitelist tipe file (jpeg, png, jpg, gif, mp4, webm)
   - Validasi ukuran (max 5MB per file)
   - File disimpan di folder yang aman

---

## 🐛 Troubleshooting

### Error: "database.default configuration not found"
```bash
# Pastikan .env sudah dikonfigurasi dengan benar
# Lalu jalankan:
php artisan config:cache
```

### Error: "File not found" pada upload
```bash
# Buat symbolic link untuk storage
php artisan storage:link

# Atau manual:
mklink /D public\storage storage\app\public  # Windows
ln -s storage/app/public public/storage     # Linux/Mac
```

### Error: "Class not found"
```bash
# Jalankan autoload
composer dump-autoload
```

### Database Error
```bash
# Reset database (development hanya!)
php artisan migrate:fresh --seed

# Atau rollback dan migrate lagi
php artisan migrate:rollback
php artisan migrate
```

### Cache Issues
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## 🔄 Development Workflow

### File Watcher (Hot Reload CSS/JS)
```bash
npm run dev
```
Biarkan terminal ini berjalan saat development. Perubahan CSS/JS akan auto-reload.

### Build untuk Production
```bash
npm run build
```

### Running Tests
```bash
php artisan test
```

### Tinker (REPL)
```bash
php artisan tinker

# Contoh: membuat user baru
> App\Models\User::create([...])

# Exit dengan: exit
```

---

## 📝 Database Schema

### Tabel Users
```sql
- id, name, email, password, role (citizen/admin/superadmin)
- phone, address, photo, status, bio
- last_login_at, timestamps
```

### Tabel Complaints
```sql
- id, user_id, category_id, title, description
- status (pending/processing/resolved/rejected)
- admin_response, assigned_to, processed_at, resolved_at
- is_archived, timestamps
```

### Tabel Categories
```sql
- id, name, description, icon, order, is_active, timestamps
```

### Tabel Complaint_Media
```sql
- id, complaint_id, file_path, type (image/video)
- mime_type, size, timestamps
```

### Tabel Comments
```sql
- id, complaint_id, user_id, content
- user_type (citizen/admin), timestamps
```

### Tabel Notifications
```sql
- id, user_id, complaint_id, title, message
- type, is_read, read_at, timestamps
```

### Tabel Complaint_History
```sql
- id, complaint_id, user_id, action
- old_value, new_value, description, timestamps
```

---

## 🔗 Useful Links

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Alpine.js Documentation](https://alpinejs.dev)
- [Laravel Blade](https://laravel.com/docs/blade)

---

## 📞 Support

Untuk pertanyaan atau laporan bug, silakan hubungi tim development.

---

## 📄 Lisensi

Proyek ini dibuat untuk kebutuhan publik dan dapat digunakan, dimodifikasi, dan didistribusikan sesuai kebutuhan.

---

## ✨ Dibuat dengan

- ❤️ Laravel 12
- 🎨 Tailwind CSS
- ⚡ Alpine.js
- 📦 Modern PHP

**Terima kasih telah menggunakan Sistem Pengaduan Masyarakat!**
