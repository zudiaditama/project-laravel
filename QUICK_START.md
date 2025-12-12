# 🚀 Quick Start Guide - Sistem Pengaduan Masyarakat

Panduan cepat untuk memulai menggunakan Sistem Pengaduan Masyarakat dalam 5 menit.

---

## ⚡ 5-Minute Setup

### Prerequisites Checklist
- [ ] PHP 8.2 or higher
- [ ] MySQL running
- [ ] Node.js installed
- [ ] Composer installed

### Step 1: Configure Database (1 min)
```bash
# Edit .env file
DB_DATABASE=pengaduan_masyarakat
DB_USERNAME=root
DB_PASSWORD=
```

### Step 2: Install Dependencies & Setup (2 min)
```bash
# Install Composer packages
composer install

# Generate app key
php artisan key:generate

# Run migrations and seeders
php artisan migrate --seed

# Create storage link
php artisan storage:link
```

### Step 3: Install Frontend & Build (1 min)
```bash
# Install Node dependencies
npm install

# Build assets
npm run build
```

### Step 4: Start Server (1 min)
```bash
# Start Laravel server
php artisan serve

# Open browser: http://localhost:8000
```

---

## 🧑‍💻 Test Accounts

Login dengan akun ini untuk testing:

```
CITIZEN (Masyarakat)
Email:    citizen@example.com
Password: password

ADMIN
Email:    admin@example.com
Password: password

SUPER ADMIN
Email:    superadmin@example.com
Password: password
```

---

## 📌 Key Features at a Glance

### Untuk Masyarakat
1. **Buat Laporan** → `/citizen/complaints/create`
2. **Lihat Laporan** → `/citizen/complaints`
3. **Profil** → `/citizen/profile`

### Untuk Admin
1. **Dashboard** → `/admin/dashboard`
2. **Kelola Pengaduan** → `/admin/complaints`
3. **Manajemen User** → `/admin/users`
4. **Kategori** → `/admin/categories`

---

## 🎯 Common Tasks

### Create a Complaint (As Citizen)
```
1. Login with citizen account
2. Click "Laporan Baru"
3. Fill in:
   - Kategori (dropdown)
   - Judul (title)
   - Deskripsi (description)
   - Media (optional: up to 5 files)
4. Click "Kirim Laporan"
```

### Process a Complaint (As Admin)
```
1. Login with admin account
2. Go to "Pengaduan"
3. Click on complaint
4. Change status from dropdown
5. Add response if needed
6. Click "Simpan"
7. Citizen gets notification automatically
```

### Add Category
```
1. Go to "Kategori" menu
2. Click "Tambah Kategori"
3. Fill name, description, icon
4. Click "Simpan"
```

---

## 🔧 Useful Commands

```bash
# Clear all cache
php artisan cache:clear

# Reset database (WARNING: deletes all data!)
php artisan migrate:fresh --seed

# Watch for CSS/JS changes (dev mode)
npm run dev

# Build for production
npm run build

# Open Tinker (Laravel REPL)
php artisan tinker

# Create new migration
php artisan make:migration migration_name

# Show all routes
php artisan route:list
```

---

## 📁 Important Directories

```
/app/Models              → Database models
/app/Http/Controllers   → Business logic
/database/migrations    → Database schema
/resources/views        → HTML templates
/storage/app/public     → Uploaded files
/config                 → Configuration files
```

---

## 🆘 Troubleshooting

### "Database connection refused"
```bash
# Check MySQL is running
# Verify .env has correct credentials
# Run: php artisan migrate
```

### "File not found" errors
```bash
# Create storage link
php artisan storage:link

# Check file permissions
chmod -R 755 storage
```

### "Class not found"
```bash
# Regenerate autoloader
composer dump-autoload

# Clear cache
php artisan cache:clear
```

### Assets not loading
```bash
# Rebuild assets
npm run build

# Or dev mode:
npm run dev
```

---

## 📖 Full Documentation

For detailed information, read:
- **Setup Details:** `README_SETUP.md`
- **Full Documentation:** `DOCUMENTATION.md`
- **Implementation Summary:** `IMPLEMENTATION_SUMMARY.md`
- **File Manifest:** `FILE_MANIFEST.md`
- **Testing Guide:** `TESTING_CHECKLIST.md`

---

## 🎯 Architecture Overview

```
┌─────────────────────────────────────────────────┐
│          SISTEM PENGADUAN MASYARAKAT            │
├─────────────────────────────────────────────────┤
│                                                 │
│  FRONTEND (Blade + Tailwind + Alpine)          │
│  ├── Citizen Dashboard                         │
│  ├── Admin Dashboard                           │
│  └── Forms & Views                             │
│                    ↓                            │
│  CONTROLLERS (Business Logic)                  │
│  ├── Admin Controllers (5)                     │
│  └── Citizen Controllers (2)                   │
│                    ↓                            │
│  MODELS (Data Layer)                           │
│  ├── User, Complaint, Category                 │
│  ├── Comment, Media, Notification              │
│  └── History                                   │
│                    ↓                            │
│  DATABASE (MySQL)                              │
│  ├── 8 Tables                                  │
│  ├── Foreign Keys                              │
│  └── Indexes                                   │
│                                                 │
└─────────────────────────────────────────────────┘
```

---

## ✨ Key Technologies

- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js
- **Database:** MySQL/MariaDB
- **Authentication:** Laravel Breeze
- **Build Tool:** Vite

---

## 📊 File Statistics

```
Total Files Created: 40+
├── Migrations:      8
├── Models:          7
├── Controllers:     5
├── Middleware:      2
├── Policies:        1
├── Requests:        2
├── Helpers:         2
├── Views:           4
├── Configs:         1
├── Seeders:         2
└── Documentation:   5
```

---

## 🎓 Learning Path

### Beginner
1. Read `README_SETUP.md` for installation
2. Login with test accounts
3. Explore dashboards
4. Create test complaint
5. Process complaint as admin

### Intermediate
1. Read `DOCUMENTATION.md`
2. Review controller files
3. Check model relationships
4. Study routes in `routes/web.php`
5. Modify views and styles

### Advanced
1. Review migrations
2. Understand authorization policies
3. Modify controllers for new features
4. Add new database tables
5. Deploy to production

---

## 🚀 Ready to Launch?

```bash
# One-command setup (from project root):
php artisan migrate --seed && npm install && npm run build && php artisan storage:link

# Then start server:
php artisan serve

# Visit: http://localhost:8000
```

---

## 💡 Pro Tips

1. **Development**: Use `npm run dev` for auto-reload
2. **Testing**: Create test users for each role
3. **Upload**: Files stored in `storage/app/public/complaints/`
4. **Database**: Always backup before major changes
5. **Deployment**: Use `.env.production` file

---

## 📞 Support Resources

| Need Help With | Resource |
|---|---|
| Installation | README_SETUP.md |
| Features | DOCUMENTATION.md |
| Code Structure | IMPLEMENTATION_SUMMARY.md |
| Testing | TESTING_CHECKLIST.md |
| File Locations | FILE_MANIFEST.md |

---

## ✅ Pre-Launch Checklist

Before going live:

- [ ] Database migrations run
- [ ] Seeders populated test data
- [ ] Storage link created
- [ ] Assets built
- [ ] Test all user roles
- [ ] Test complaint creation
- [ ] Test status changes
- [ ] Test notifications
- [ ] Test file uploads
- [ ] Check responsive design

---

## 🎉 You're All Set!

The system is now ready for:
✅ Development
✅ Testing
✅ Customization
✅ Deployment

**Start with login page: http://localhost:8000**

---

**Happy coding! 🚀**

*Dibuat dengan ❤️ menggunakan Laravel 12*
