# Task Monitoring System - CodeIgniter 4

## Struktur Project Saat Ini

### Folder Aktif

#### `backend-ci/`
Backend utama menggunakan CodeIgniter 4 dengan struktur MVC lengkap.

**Struktur:**
```
backend-ci/
├── app/
│   ├── Commands/          # CLI Commands (WebSocket server)
│   ├── Config/            # Konfigurasi CI4
│   ├── Controllers/       # API Controllers
│   │   └── Api/          # RESTful API endpoints
│   ├── Filters/          # Authentication filters
│   ├── Helpers/          # Helper functions
│   ├── Libraries/        # WebSocket library
│   ├── Models/           # Database models
│   └── Views/            # Frontend views
│       └── dashboard/    # Dashboard view
├── public/               # Public assets
└── vendor/               # Dependencies
```

#### `database/`
Database schema dan migration files.

**File:**
- `schema.sql` - Database schema utama
- `master_tasks_schema.sql` - Schema master tasks
- `programmer_plan_alokasi.sql` - Schema plan alokasi
- `programmer_qc_assignments.sql` - Schema assignments

### Folder Backup

#### `backup/`
File-file lama yang sudah dimigrasi (tidak digunakan lagi).

**Isi:**
- `backend/` - Backend lama (native PHP)
- `frontend/` - Frontend lama (HTML standalone)
- Script migrasi

Lihat `backup/README.md` untuk detail.

## Quick Start

### 1. Setup Database
```bash
mysql -u root -p < database/schema.sql
```

### 2. Konfigurasi Environment
Edit `backend-ci/env` dan rename ke `.env`:
```bash
cd backend-ci
cp env .env
# Edit .env dengan database credentials
```

### 3. Install Dependencies
```bash
cd backend-ci
composer install
```

### 4. Start Server
```bash
# Terminal 1: CI4 Server
cd backend-ci
php spark serve

# Terminal 2: WebSocket Server
cd backend-ci
php spark websocket:serve
```

### 5. Akses Aplikasi
```
http://localhost:8082
```

## Dokumentasi

- `MIGRATION_FINAL_SUMMARY.md` - Ringkasan migrasi
- `WEBSOCKET_SETUP.md` - Setup WebSocket server
- `FRONTEND_MIGRATION_GUIDE.md` - Panduan migrasi frontend
- `MIGRATION_COMPLETE.md` - Status migrasi lengkap

## API Endpoints

Semua API endpoints tersedia di `/api/`:
- `POST /api/login` - Login
- `POST /api/logout` - Logout
- `GET /api/check-auth` - Check authentication
- `GET /api/tasks` - Get tasks
- `POST /api/tasks` - Create task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task
- Dan lainnya...

Lihat `backend-ci/app/Config/Routes.php` untuk daftar lengkap.

## Features

✅ Full CodeIgniter 4 MVC structure
✅ RESTful API
✅ Real-time WebSocket updates
✅ Role-based access control (Admin, Programmer, QC)
✅ Task management dengan drag & drop
✅ Master tasks management
✅ Plan alokasi programmer
✅ Programmer-QC assignments
✅ Excel upload/download untuk master tasks
✅ Admin dashboard dengan statistics

## Requirements

- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Apache/Nginx dengan mod_rewrite

## Support

Untuk pertanyaan atau masalah, lihat dokumentasi di folder root atau file README di masing-masing folder.

