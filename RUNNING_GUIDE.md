# Panduan Menjalankan Aplikasi Task Monitoring

## Prerequisites

Pastikan sudah terinstall:
- ✅ PHP 7.4 atau lebih tinggi
- ✅ MySQL 5.7+ atau MariaDB 10.3+
- ✅ Composer
- ✅ XAMPP (jika menggunakan Windows)

## Step 1: Setup Database

### 1.1 Buat Database
```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE task_monitoring;
EXIT;
```

### 1.2 Import Schema
```bash
# Import schema utama
mysql -u root -p task_monitoring < database/schema.sql

# Import schema tambahan (jika ada)
mysql -u root -p task_monitoring < database/master_tasks_schema.sql
mysql -u root -p task_monitoring < database/programmer_plan_alokasi.sql
mysql -u root -p task_monitoring < database/programmer_qc_assignments.sql
```

**Atau menggunakan MySQL Workbench/phpMyAdmin:**
1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Buat database baru: `task_monitoring`
3. Import file `database/schema.sql`

## Step 2: Konfigurasi Environment

### 2.1 Copy File Environment
```bash
cd backend-ci
copy env .env
```

**Windows PowerShell:**
```powershell
cd backend-ci
Copy-Item env .env
```

**Linux/Mac:**
```bash
cd backend-ci
cp env .env
```

### 2.2 Edit File .env

Buka file `backend-ci/.env` dan edit bagian database:

```env
#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------

database.default.hostname = localhost
database.default.database = task_monitoring
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**Sesuaikan dengan konfigurasi MySQL Anda:**
- `hostname`: Biasanya `localhost`
- `database`: `task_monitoring` (sesuai database yang dibuat)
- `username`: Biasanya `root`
- `password`: Password MySQL Anda (kosongkan jika tidak ada)
- `port`: Biasanya `3306`

### 2.3 Set Base URL (Opsional)

Jika ingin menggunakan port selain 8080, edit `backend-ci/app/Config/App.php`:

```php
public $baseURL = 'http://localhost:8082';
```

## Step 3: Install Dependencies

```bash
cd backend-ci
composer install
```

**Jika composer tidak tersedia di PATH:**
```bash
# Windows dengan XAMPP
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install

# Atau jika composer global
php composer.phar install
```

Tunggu sampai semua dependencies terinstall.

## Step 4: Set Permissions (Linux/Mac)

Jika menggunakan Linux/Mac, set permissions untuk folder writable:

```bash
cd backend-ci
chmod -R 777 writable/
```

## Step 5: Start Server

### 5.1 Terminal 1: CodeIgniter 4 Server

```bash
cd backend-ci
php spark serve
```

**Output yang diharapkan:**
```
CodeIgniter v4.x.x Development Server
http://localhost:8082
```

**Jika port 8080 sudah digunakan:**
```bash
php spark serve --port 8081
```

### 5.2 Terminal 2: WebSocket Server

Buka terminal baru dan jalankan:

```bash
cd backend-ci
php spark websocket:serve
```

**Output yang diharapkan:**
```
Starting WebSocket server...
Port: 8080
Host: 0.0.0.0
Connect using: ws://localhost:8082
WebSocket server is running!
```

**Jika port 8080 sudah digunakan:**
```bash
php spark websocket:serve 8081
```

**Catatan:** Jika menggunakan port berbeda untuk WebSocket, update di frontend:
- Edit `backend-ci/app/Views/dashboard/index.php`
- Cari: `const WS_URL = 'ws://localhost:8082';`
- Ganti dengan port yang digunakan

## Step 6: Akses Aplikasi

### 6.1 Buka Browser

```
http://localhost:8082
```

### 6.2 Login

**Default Admin User (jika sudah ada di database):**
- Email: `admin@example.com` (atau sesuai database)
- Password: `password` (atau sesuai database)

**Jika belum ada user, buat user admin:**
```sql
INSERT INTO users (email, password, role, name, is_active) 
VALUES ('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin', 1);
-- Password: password
```

## Step 7: Verifikasi

### 7.1 Cek API Endpoints

Test API dengan browser atau Postman:
```
GET http://localhost:8082/api/check-auth
```

### 7.2 Cek WebSocket

1. Buka aplikasi di browser
2. Lihat indikator WebSocket di bottom-right corner
3. Status harus "Connected" (hijau)

### 7.3 Test Fitur

- ✅ Login/Logout
- ✅ Load tasks
- ✅ Create task
- ✅ Update task
- ✅ Real-time updates (WebSocket)

## Troubleshooting

### Problem: Port 8080 sudah digunakan

**Solusi 1: Gunakan port lain**
```bash
# CI4 Server
php spark serve --port 8081

# WebSocket Server
php spark websocket:serve 8081
```

**Solusi 2: Stop service yang menggunakan port 8080**
```bash
# Windows
netstat -ano | findstr :8080
taskkill /PID <PID> /F

# Linux/Mac
lsof -ti:8080 | xargs kill
```

### Problem: Database connection error

**Cek:**
1. MySQL service running?
2. Database `task_monitoring` sudah dibuat?
3. Credentials di `.env` benar?
4. User MySQL punya akses ke database?

**Test koneksi:**
```bash
mysql -u root -p task_monitoring
```

### Problem: Composer install error

**Solusi:**
```bash
# Update composer
composer self-update

# Clear cache
composer clear-cache

# Install lagi
composer install --no-cache
```

### Problem: WebSocket tidak connect

**Cek:**
1. WebSocket server running?
2. Port WebSocket sama dengan yang di frontend?
3. Firewall tidak block port?
4. Browser console untuk error messages

**Test WebSocket:**
```javascript
// Buka browser console dan test:
const ws = new WebSocket('ws://localhost:8082');
ws.onopen = () => console.log('Connected');
ws.onerror = (e) => console.error('Error:', e);
```

### Problem: Permission denied (Linux/Mac)

**Solusi:**
```bash
chmod -R 777 backend-ci/writable/
chmod -R 777 backend-ci/public/
```

### Problem: Class not found

**Solusi:**
```bash
cd backend-ci
composer dump-autoload
```

## Running di Production

### Menggunakan Apache/Nginx

**Apache (.htaccess sudah ada di `backend-ci/public/`):**
```apache
<VirtualHost *:80>
    ServerName task-monitoring.local
    DocumentRoot "D:/xampp/htdocs/task_mon/backend-ci/public"
    
    <Directory "D:/xampp/htdocs/task_mon/backend-ci/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Nginx:**
```nginx
server {
    listen 80;
    server_name task-monitoring.local;
    root /path/to/backend-ci/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### WebSocket dengan Process Manager

**PM2 (Node.js):**
```bash
npm install -g pm2
pm2 start "php spark websocket:serve" --name websocket-server
pm2 save
pm2 startup
```

**Supervisor (Linux):**
```ini
[program:websocket-server]
command=php /path/to/backend-ci/spark websocket:serve
directory=/path/to/backend-ci
autostart=true
autorestart=true
user=www-data
```

## Quick Start Script

Buat file `start.bat` (Windows) atau `start.sh` (Linux/Mac):

**start.bat (Windows):**
```batch
@echo off
echo Starting Task Monitoring System...

echo.
echo [1/2] Starting CI4 Server...
start "CI4 Server" cmd /k "cd backend-ci && php spark serve"

timeout /t 2

echo.
echo [2/2] Starting WebSocket Server...
start "WebSocket Server" cmd /k "cd backend-ci && php spark websocket:serve"

echo.
echo Servers started!
echo CI4: http://localhost:8082
echo WebSocket: ws://localhost:8082
echo.
pause
```

**start.sh (Linux/Mac):**
```bash
#!/bin/bash
echo "Starting Task Monitoring System..."

# Start CI4 Server
cd backend-ci
php spark serve &
CI4_PID=$!

sleep 2

# Start WebSocket Server
php spark websocket:serve &
WS_PID=$!

echo "Servers started!"
echo "CI4: http://localhost:8082"
echo "WebSocket: ws://localhost:8082"
echo "PIDs: CI4=$CI4_PID, WS=$WS_PID"
echo "Press Ctrl+C to stop"

wait
```

## Checklist Running

- [ ] Database sudah dibuat dan diimport
- [ ] File `.env` sudah dikonfigurasi
- [ ] Dependencies sudah terinstall (`composer install`)
- [ ] CI4 server running (`php spark serve`)
- [ ] WebSocket server running (`php spark websocket:serve`)
- [ ] Browser bisa akses `http://localhost:8082`
- [ ] WebSocket status "Connected"
- [ ] Login berhasil
- [ ] Fitur-fitur berfungsi

## Support

Jika ada masalah, cek:
1. Logs di `backend-ci/writable/logs/`
2. Browser console untuk error JavaScript
3. WebSocket server console untuk error WebSocket
4. Dokumentasi di folder root

