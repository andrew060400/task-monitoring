# Task Monitoring System - CodeIgniter 4

## Requirements
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Apache/Nginx dengan mod_rewrite

## Quick Installation

### 1. Clone/Extract Project
```bash
git clone <repository-url>
cd task_mon
```

### 2. Setup Database
```bash
mysql -u root -p < database/schema.sql
```

### 3. Configure Environment
```bash
cd backend-ci
cp env .env
# Edit .env dengan database credentials Anda
```

Edit file `.env`:
```env
database.default.hostname = localhost
database.default.database = task_monitoring
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Install Dependencies

**Jika Error PHP Version (PHP 7.4):**
```bash
# Jalankan script fix terlebih dahulu
fix-php-version.bat
```

**Manual:**
```bash
cd backend-ci
composer install --ignore-platform-reqs

# Jika composer tidak ditemukan (Windows dengan XAMPP):
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install --ignore-platform-reqs
```

**Catatan:** Flag `--ignore-platform-reqs` diperlukan jika menggunakan PHP 7.4

### 5. Start Services

**Cara Paling Mudah (Windows):**
```bash
# Double-click file start.bat
# Atau jalankan di Command Prompt:
start.bat
```

**Manual (2 Terminal):**

**Terminal 1: CI4 Server**
```bash
cd backend-ci
php spark serve

# Jika PHP tidak di PATH (Windows dengan XAMPP):
C:\xampp\php\php.exe spark serve
```

**Terminal 2: WebSocket Server (Opsional)**
```bash
cd backend-ci
php spark websocket:serve

# Jika PHP tidak di PATH:
C:\xampp\php\php.exe spark websocket:serve
```

**⚠️ PENTING:** Jangan tutup terminal-terminal tersebut!

### 6. Access Application
```
http://localhost:8082
```

**⚠️ Jika Error "localhost refused to connect":**
- Pastikan server sudah running (lihat terminal)
- Jangan tutup terminal yang menjalankan server
- Lihat `CARA_MENJALANKAN.md` untuk solusi lengkap

## Project Structure

```
task_mon/
├── backend-ci/          # Backend CodeIgniter 4 (AKTIF)
│   ├── app/
│   │   ├── Commands/    # CLI Commands
│   │   ├── Config/      # Konfigurasi
│   │   ├── Controllers/ # API Controllers
│   │   ├── Models/      # Database Models
│   │   ├── Views/       # Frontend Views
│   │   └── ...
│   └── public/          # Public assets
├── database/            # Database schema
├── backup/              # File lama (backup)
│   ├── backend/         # Backend lama (tidak digunakan)
│   └── frontend/        # Frontend lama (tidak digunakan)
└── readme.md            # File ini
```

## Features

✅ **Full CodeIgniter 4 MVC Structure**
- RESTful API dengan proper routing
- Models dengan Query Builder
- Controllers dengan role-based access control
- Views dengan layout system

✅ **Task Management**
- Drag & Drop tasks
- Multiple views (Day/Week/Month)
- Real-time updates via WebSocket
- Task workflow management

✅ **Master Tasks**
- Hierarchical master tasks
- Excel upload/download
- HW breakdown (UI/UX/API/Multibahasa)
- Default assignments

✅ **User Management**
- Role-based access (Admin, Programmer, QC)
- Programmer-QC assignments
- Plan alokasi programmer

✅ **Admin Dashboard**
- Statistics dan performance metrics
- Task monitoring
- Programmer workload tracking

## API Endpoints

Semua API tersedia di `/api/`:

**Authentication:**
- `POST /api/login` - Login
- `POST /api/logout` - Logout
- `GET /api/check-auth` - Check authentication

**Tasks:**
- `GET /api/tasks` - Get tasks
- `POST /api/tasks` - Create task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task
- `POST /api/update-task-status` - Update task status

**Master Tasks:**
- `GET /api/master-tasks` - Get master tasks
- `POST /api/master-tasks` - Create master task
- `PUT /api/master-tasks/{id}` - Update master task
- `DELETE /api/master-tasks/{id}` - Delete master task
- `POST /api/upload-master-tasks` - Upload Excel
- `GET /api/download-template` - Download template

**Plan Alokasi:**
- `GET /api/plan-alokasi` - Get plan alokasi
- `POST /api/plan-alokasi` - Create/Update plan
- `DELETE /api/plan-alokasi` - Delete plan

**Assignments:**
- `GET /api/programmer-qc-assignments` - Get assignments
- `POST /api/programmer-qc-assignments` - Create assignment
- `DELETE /api/programmer-qc-assignments` - Delete assignment
- `GET /api/master-task-assignments` - Get master task assignments
- `POST /api/master-task-assignments` - Create assignment
- `DELETE /api/master-task-assignments` - Delete assignment

**Dashboard:**
- `GET /api/admin-dashboard` - Admin dashboard data

Lihat `backend-ci/app/Config/Routes.php` untuk daftar lengkap.

## WebSocket

WebSocket server untuk real-time updates:
```bash
php spark websocket:serve
```

WebSocket akan berjalan di `ws://localhost:8082`

Lihat `WEBSOCKET_SETUP.md` untuk detail setup.

## Documentation

**Panduan Running:**
- `CARA_MENJALANKAN.md` ⭐ - **BACA INI JIKA ERROR "localhost refused to connect"**
- `STEP_BY_STEP_RUNNING.md` - Panduan step-by-step lengkap
- `QUICK_START.md` - Quick reference
- `RUNNING_GUIDE.md` - Dokumentasi lengkap running
- `TROUBLESHOOTING.md` - Troubleshooting lengkap

**Setup & Konfigurasi:**
- `WEBSOCKET_SETUP.md` - Setup WebSocket server
- `README_CURRENT.md` - Struktur project saat ini
- `backup/README.md` - Info file backup

## Troubleshooting

### ⚠️ Error "localhost refused to connect"
**Ini berarti server belum running!**

**Solusi:**
1. Pastikan server sudah running (lihat terminal)
2. Jangan tutup terminal yang menjalankan server
3. Lihat `CARA_MENJALANKAN.md` untuk solusi lengkap

**Quick Fix:**
```bash
# Windows dengan XAMPP
cd backend-ci
C:\xampp\php\php.exe spark serve
```

### PHP tidak ditemukan
**Error:** `'php' is not recognized`

**Solusi:**
- Gunakan full path: `C:\xampp\php\php.exe spark serve`
- Atau tambahkan PHP ke PATH
- Atau gunakan `start.bat` (auto-detect PHP)

### Port sudah digunakan
Jika port 8080 sudah digunakan:
```bash
php spark serve --port 8081
```

Atau edit `backend-ci/app/Config/App.php`:
```php
public $baseURL = 'http://localhost:8081';
```

### Database connection error
Pastikan:
1. Database sudah dibuat
2. File `.env` sudah dikonfigurasi
3. Credentials di `.env` benar
4. MySQL service running (XAMPP Control Panel)

### WebSocket tidak connect
1. Pastikan WebSocket server running: `php spark websocket:serve`
2. Cek firewall settings
3. Cek browser console untuk error

**Lihat `TROUBLESHOOTING.md` untuk troubleshooting lengkap!**

## Support

Untuk pertanyaan atau masalah, lihat dokumentasi di folder root.

## License

[Your License Here]
