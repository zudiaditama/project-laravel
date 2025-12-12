# ✅ Setup & Testing Checklist

Checklist lengkap untuk setup dan testing Sistem Pengaduan Masyarakat

---

## 🔧 Setup Environment

- [ ] PHP 8.2+ terinstall
- [ ] Composer terinstall
- [ ] Node.js & npm terinstall
- [ ] MySQL/MariaDB running
- [ ] Git terinstall (optional)

---

## 📥 Initial Setup

### Database Setup
```bash
# 1. Create database (via MySQL client)
mysql -u root -p
> CREATE DATABASE pengaduan_masyarakat;
> EXIT;

# 2. Configure .env
cp .env.example .env

# Edit .env dengan text editor:
# - DB_DATABASE=pengaduan_masyarakat
# - DB_USERNAME=root
# - DB_PASSWORD= (sesuai setup MySQL Anda)

# 3. Generate application key
php artisan key:generate

# 4. Run migrations & seeders
php artisan migrate --seed

# 5. Create storage symbolic link
php artisan storage:link

# 6. Clear cache
php artisan cache:clear
php artisan config:clear
```

- [ ] Database created successfully
- [ ] Migrations completed
- [ ] Seeders ran (test data inserted)
- [ ] Storage link created
- [ ] Cache cleared

### Dependencies
```bash
# 1. Composer dependencies
composer install

# 2. NPM dependencies
npm install

# 3. Build assets
npm run build
```

- [ ] Composer dependencies installed
- [ ] NPM dependencies installed
- [ ] Assets built successfully

### Launch Application
```bash
# 1. Start Laravel development server
php artisan serve

# 2. Open browser
# Navigate to: http://localhost:8000
```

- [ ] Server started on localhost:8000
- [ ] Homepage loads without errors

---

## 🧪 Testing Checklist

### 1. Authentication & Authorization

#### Register & Login (Citizen)
- [ ] Register page displays
- [ ] Form validation works (email, password confirmation)
- [ ] Can create new account
- [ ] Can login with new credentials
- [ ] Dashboard shows after login
- [ ] Logout works

#### Login with Test Accounts
```
Citizen:
- [ ] Email: citizen@example.com / Password: password
- [ ] Can access /citizen routes
- [ ] Cannot access /admin routes

Admin:
- [ ] Email: admin@example.com / Password: password
- [ ] Can access /admin routes
- [ ] Cannot create admin from citizen account

Super Admin:
- [ ] Email: superadmin@example.com / Password: password
- [ ] Full access to all features
```

### 2. Citizen Features

#### Dashboard
- [ ] Dashboard loads with stats
- [ ] 5 stat cards display correct counts
- [ ] Recent complaints list shows
- [ ] Recent notifications shows
- [ ] Quick action buttons visible

#### Create Complaint
- [ ] Navigation to create page works
- [ ] Form displays with:
  - [ ] Category dropdown populated
  - [ ] Title input field
  - [ ] Description textarea
  - [ ] Media upload field
- [ ] Form validation works:
  - [ ] Required fields cannot be empty
  - [ ] Title min 5 characters
  - [ ] Description min 10 characters
  - [ ] Media file type validation
  - [ ] Media file size validation (max 5MB)
- [ ] Can upload up to 5 files
- [ ] Submit creates complaint in database
- [ ] Success message displays
- [ ] Redirected to complaints list

#### View Complaints
- [ ] List page shows all citizen's complaints
- [ ] Can filter by status
- [ ] Can filter by category
- [ ] Can search by title/description
- [ ] Pagination works
- [ ] Click complaint opens detail view

#### Complaint Detail
- [ ] Shows all complaint information
- [ ] Displays media (photos/videos)
- [ ] Shows current status with badge color
- [ ] Displays creation date
- [ ] Shows category
- [ ] Comments section visible
- [ ] Can add new comment
- [ ] History/changelog visible

#### Edit Complaint
- [ ] Edit button only appears if status = pending
- [ ] Can edit title and description
- [ ] Can add more media files
- [ ] Can delete existing media
- [ ] Changes save correctly
- [ ] Success message displays

#### Cancel Complaint
- [ ] Cancel button appears if status = pending or processing
- [ ] Confirmation dialog shows
- [ ] Status changes to rejected after cancel
- [ ] History recorded

#### Notifications
- [ ] Notification bell shows unread count
- [ ] Dropdown displays recent notifications
- [ ] Click notification goes to complaint
- [ ] Mark as read works
- [ ] View all notifications page works

#### Profile
- [ ] Can view profile information
- [ ] Can edit name, email, phone, address
- [ ] Can upload profile photo
- [ ] Password change page works
- [ ] Current password validation
- [ ] New password matches confirmation
- [ ] Password updated successfully

### 3. Admin Features

#### Admin Dashboard
- [ ] Dashboard loads with all stats
- [ ] 7 stat cards show correct values:
  - [ ] Total complaints
  - [ ] Pending complaints
  - [ ] Processing complaints
  - [ ] Resolved complaints
  - [ ] Rejected complaints
  - [ ] Total citizens
  - [ ] Total admins
- [ ] Quick action cards visible
- [ ] Complaints by category chart
- [ ] Export buttons visible
- [ ] Recent complaints table shows data

#### Manage Complaints
- [ ] List page shows all complaints (not just admin's)
- [ ] Pagination works
- [ ] Filter by status works
- [ ] Filter by category works
- [ ] Filter by date range works
- [ ] Search functionality works
- [ ] Show archived checkbox works
- [ ] Click complaint opens detail view

#### Complaint Detail & Response
- [ ] Shows full complaint info + citizen data
- [ ] Media gallery displays
- [ ] All comments visible
- [ ] History tab shows audit trail
- [ ] Can change status:
  - [ ] pending → processing
  - [ ] processing → resolved/rejected
  - [ ] Other status transitions prevented
- [ ] Can add response/comment
- [ ] Response saved and notification sent
- [ ] Can assign to another admin
- [ ] Can archive complaint
- [ ] Archived status prevents changes

#### Export Features
- [ ] Export PDF button works (opens template)
- [ ] Export Excel button works (opens template)
- [ ] Can filter data before export
- [ ] Note: Requires packages to fully work

#### Manage Categories
- [ ] List page shows all categories
- [ ] Can create new category:
  - [ ] Name required and unique
  - [ ] Can add description
  - [ ] Can set order
  - [ ] Can toggle active status
- [ ] Can edit category
- [ ] Can toggle active/inactive
- [ ] Cannot delete if has complaints
- [ ] Can delete if no complaints

#### Manage Users
- [ ] List page shows all users
- [ ] Can filter by role (citizen/admin)
- [ ] Can filter by status
- [ ] Can search by name/email
- [ ] Can create new admin:
  - [ ] Form displays
  - [ ] Email validation (unique)
  - [ ] Password confirmation required
  - [ ] Can select role (admin/superadmin)
  - [ ] Successfully creates admin
- [ ] Can edit user info
- [ ] Can deactivate/activate users
- [ ] Can delete users (except self)
- [ ] User detail shows complaint history

### 4. Database & Data Integrity

- [ ] Migrations created all 8 tables
- [ ] Seeders populated test data:
  - [ ] 1 SuperAdmin
  - [ ] 1 Admin
  - [ ] 1 Citizen
  - [ ] 5 Dummy Citizens
  - [ ] 10 Categories
- [ ] Foreign key constraints work
- [ ] Soft deletes work (if applicable)
- [ ] Timestamps updated correctly

### 5. File Upload & Storage

- [ ] Storage link exists at `public/storage`
- [ ] Can upload image files
- [ ] Can upload video files
- [ ] Files stored in correct directory
- [ ] Can download/view uploaded files
- [ ] File size validation works
- [ ] File type validation works

### 6. Notifications & History

- [ ] Notifications created on:
  - [ ] Complaint created (optional for admin)
  - [ ] Status changed
  - [ ] Comment added
  - [ ] Assigned to admin
- [ ] History records on:
  - [ ] Complaint created
  - [ ] Status changed
  - [ ] Assigned
  - [ ] Comment added
  - [ ] Archived
- [ ] Unread notification count updates
- [ ] Mark as read functionality works

### 7. Security & Permissions

- [ ] Citizen cannot access /admin routes
- [ ] Admin cannot access /citizen routes (if implemented differently)
- [ ] Citizen can only see own complaints
- [ ] Citizen can only edit pending complaints
- [ ] Cannot modify other users' data
- [ ] CSRF tokens present on forms
- [ ] Passwords hashed in database
- [ ] No sensitive data in query strings

### 8. UI & UX

- [ ] Layout responsive on mobile/tablet/desktop
- [ ] Navigation works on all pages
- [ ] Flash messages display correctly
- [ ] Error messages helpful
- [ ] Form validation messages clear
- [ ] Status badges show correct colors
- [ ] Icons display properly
- [ ] Footer displays on all pages

---

## 🐛 Error Testing

Test that errors are handled gracefully:

- [ ] 404 page when accessing non-existent complaint
- [ ] 403 when unauthorized
- [ ] Validation errors show on form
- [ ] Database error handling
- [ ] File upload error handling
- [ ] No SQL errors visible to users

---

## 🔐 Security Testing

- [ ] SQL injection attempts fail
- [ ] XSS attempts fail
- [ ] CSRF token required on POST/PUT/DELETE
- [ ] User can't access other users' data
- [ ] Password reset works (if implemented)
- [ ] Account lockout after failed attempts (optional)
- [ ] Password strength requirements (optional)

---

## 📊 Performance Testing

- [ ] Dashboard loads within 2 seconds
- [ ] Complaint list loads quickly (with pagination)
- [ ] Export operations complete
- [ ] Large file uploads work
- [ ] Database queries optimized (no N+1 problems)
- [ ] Eager loading used appropriately

---

## 🚀 Deployment Checklist

Before deploying to production:

- [ ] `.env` configured for production
- [ ] Debug mode set to false
- [ ] Database migrated on production
- [ ] Storage configured for production
- [ ] File permissions set correctly
- [ ] Backup system configured
- [ ] Monitoring setup
- [ ] Email notifications configured
- [ ] SSL certificate installed
- [ ] Rate limiting configured

---

## 📝 Manual Testing Report Template

```
Date: [DATE]
Tester: [NAME]
Environment: [LOCAL/STAGING/PRODUCTION]

=== Summary ===
Total Tests: []
Passed: []
Failed: []
Skipped: []

=== Issues Found ===
[List any bugs or issues]

=== Notes ===
[Additional notes]
```

---

## ✨ Final Verification

Before considering project complete:

- [ ] All migrations run successfully
- [ ] All seeders populate data correctly
- [ ] No console errors in browser
- [ ] No PHP errors in logs
- [ ] All features work as documented
- [ ] Mobile responsive design verified
- [ ] Security measures implemented
- [ ] Performance acceptable
- [ ] Documentation complete and accurate
- [ ] Code follows Laravel conventions

---

**Good luck with your testing! 🎉**
