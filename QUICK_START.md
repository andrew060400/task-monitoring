# Quick Start - Cara Menjalankan Aplikasi

## 🚀 Cara Cepat (Windows)

### 1. Setup Database
```bash
# Buka MySQL (XAMPP Control Panel > Start MySQL)
# Buka phpMyAdmin: http://localhost/phpmyadmin
# Buat database: task_monitoring
# Import: database/schema.sql
```

### 2. Konfigurasi .env
```bash
cd backend-ci
copy env .env
```

Edit `backend-ci/.env`, uncomment dan edit bagian database:
```env
database.default.hostname = localhost
database.default.database = task_monitoring
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 3. Install Dependencies
```bash
cd backend-ci
composer install
```

### 4. Jalankan Aplikasi

**Cara 1: Menggunakan Script (Paling Mudah)**
```bash
# Double-click file start.bat
# Atau jalankan di terminal:
start.bat
```

**Cara 2: Manual (2 Terminal)**

**Terminal 1:**
```bash
cd backend-ci
php spark serve
```

**Terminal 2:**
```bash
cd backend-ci
php spark websocket:serve
```

### 5. Akses Aplikasi
```
http://localhost:8082
```

---

## 📋 Checklist Sebelum Running

- [ ] MySQL sudah running (XAMPP Control Panel)
- [ ] Database `task_monitoring` sudah dibuat
- [ ] File `schema.sql` sudah diimport
- [ ] File `.env` sudah dikonfigurasi
- [ ] `composer install` sudah dijalankan
- [ ] Port 8080 tidak digunakan aplikasi lain

---

## ⚙️ Konfigurasi Detail

### Database Setup

**Via Command Line:**
```bash
mysql -u root -p
CREATE DATABASE task_monitoring;
EXIT;

mysql -u root -p task_monitoring < database/schema.sql
```

**Via phpMyAdmin:**
1. Buka: `http://localhost/phpmyadmin`
2. Klik "New" untuk buat database
3. Nama: `task_monitoring`
4. Klik "Import" → Pilih `database/schema.sql` → Go

### Environment Configuration

File: `backend-ci/.env`

**Minimal yang perlu di-uncomment:**
```env
# Database
database.default.hostname = localhost
database.default.database = task_monitoring
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306

# Base URL (opsional, default sudah localhost:8082)
# app.baseURL = 'http://localhost:8082/'
```

---

## 🔧 Troubleshooting

### Port 8080 sudah digunakan

**Gunakan port lain:**
```bash
# CI4 Server
php spark serve --port 8081

# WebSocket Server  
php spark websocket:serve 8081
```

**Update frontend WebSocket URL:**
Edit `backend-ci/app/Views/dashboard/index.php`:
```javascript
const WS_URL = 'ws://localhost:8081'; // Ganti port
```

### Database connection error

**Cek:**
1. MySQL service running? (XAMPP Control Panel)
2. Database `task_monitoring` sudah dibuat?
3. Credentials di `.env` benar?
4. User MySQL punya akses?

**Test:**
```bash
mysql -u root -p task_monitoring
```

### Composer tidak ditemukan

**Windows dengan XAMPP:**
```bash
# Gunakan PHP dari XAMPP
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install
```

**Atau install Composer global:**
- Download: https://getcomposer.org/download/
- Install sesuai OS

### WebSocket tidak connect

1. Pastikan WebSocket server running
2. Cek browser console (F12) untuk error
3. Pastikan port WebSocket sama dengan di frontend
4. Cek firewall tidak block port

---

## 📝 Step-by-Step Detail

### Step 1: Database Setup

1. **Start MySQL:**
   - Buka XAMPP Control Panel
   - Klik "Start" pada MySQL

2. **Buat Database:**
   ```sql
   CREATE DATABASE task_monitoring;
   ```

3. **Import Schema:**
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Pilih database `task_monitoring`
   - Klik tab "Import"
   - Pilih file `database/schema.sql`
   - Klik "Go"

### Step 2: Environment Setup

1. **Copy env file:**
   ```bash
   cd backend-ci
   copy env .env
   ```

2. **Edit .env:**
   - Buka `backend-ci/.env` dengan text editor
   - Cari bagian `#--------------------------------------------------------------------
# DATABASE`
   - Uncomment dan edit:
     ```env
     database.default.hostname = localhost
     database.default.database = task_monitoring
     database.default.username = root
     database.default.password = 
     database.default.DBDriver = MySQLi
     database.default.port = 3306
     ```

### Step 3: Install Dependencies

```bash
cd backend-ci
composer install
```

**Jika composer tidak ada:**
- Download: https://getcomposer.org/download/
- Atau gunakan PHP dari XAMPP:
  ```bash
  C:\xampp\php\php.exe -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
  C:\xampp\php\php.exe composer-setup.php
  C:\xampp\php\php.exe composer.phar install
  ```

### Step 4: Start Servers

**Opsi A: Menggunakan Script (Recommended)**
```bash
# Windows
start.bat

# Linux/Mac
chmod +x start.sh
./start.sh
```

**Opsi B: Manual (2 Terminal)**

**Terminal 1 - CI4 Server:**
```bash
cd backend-ci
php spark serve
```

**Terminal 2 - WebSocket Server:**
```bash
cd backend-ci
php spark websocket:serve
```

### Step 5: Akses Aplikasi

1. Buka browser
2. Go to: `http://localhost:8082`
3. Login dengan credentials yang ada di database

**Jika belum ada user, buat di database:**
```sql
INSERT INTO users (email, password, role, name, is_active) 
VALUES ('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin', 1);
-- Password: password
```

---

## ✅ Verifikasi

Setelah semua step selesai, cek:

1. **CI4 Server:**
   - Browser bisa akses `http://localhost:8082`
   - Tidak ada error di halaman

2. **WebSocket:**
   - Indikator di bottom-right corner aplikasi
   - Status: "Connected" (hijau)

3. **Database:**
   - Login berhasil
   - Data bisa di-load

4. **API:**
   - Test di browser: `http://localhost:8082/api/check-auth`
   - Response JSON (bisa error jika belum login, itu normal)

---

## 📚 Dokumentasi Lengkap

Lihat `RUNNING_GUIDE.md` untuk dokumentasi lebih detail.

---

## 🎯 Quick Commands

```bash
# Setup database
mysql -u root -p task_monitoring < database/schema.sql

# Setup environment
cd backend-ci && copy env .env

# Install dependencies
cd backend-ci && composer install

# Start servers (Windows)
start.bat

# Start servers (Linux/Mac)
chmod +x start.sh && ./start.sh
```

---

**Selamat! Aplikasi sudah siap digunakan! 🎉**

