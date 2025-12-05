# Step-by-Step: Cara Menjalankan Aplikasi

## 📌 Persiapan

### 1. Pastikan Sudah Terinstall:
- ✅ XAMPP (atau MySQL standalone)
- ✅ PHP 7.4+ (sudah ada di XAMPP)
- ✅ Composer

### 2. Pastikan MySQL Running:
- Buka **XAMPP Control Panel**
- Klik **Start** pada **MySQL**
- Status harus **Running** (hijau)

---

## 🗄️ STEP 1: Setup Database

### Opsi A: Via phpMyAdmin (Paling Mudah)

1. Buka browser: `http://localhost/phpmyadmin`
2. Klik **"New"** di sidebar kiri
3. **Database name**: `task_monitoring`
4. **Collation**: `utf8_general_ci`
5. Klik **"Create"**
6. Pilih database `task_monitoring` yang baru dibuat
7. Klik tab **"Import"**
8. Klik **"Choose File"** → Pilih `database/schema.sql`
9. Scroll ke bawah, klik **"Go"**
10. ✅ Selesai! Database sudah terimport

### Opsi B: Via Command Line

```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE task_monitoring;
EXIT;

# Import schema
mysql -u root -p task_monitoring < database/schema.sql
```

---

## ⚙️ STEP 2: Konfigurasi Environment

### 2.1 Copy File .env

**Windows (PowerShell):**
```powershell
cd backend-ci
Copy-Item env .env
```

**Windows (CMD):**
```cmd
cd backend-ci
copy env .env
```

**Linux/Mac:**
```bash
cd backend-ci
cp env .env
```

### 2.2 Edit File .env

Buka file `backend-ci/.env` dengan text editor (Notepad++, VS Code, dll)

**Cari bagian ini (sekitar line 30-40):**
```env
#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------

# database.default.hostname = localhost
# database.default.database = ci4
# database.default.username = root
# database.default.password = root
# database.default.DBDriver = MySQLi
# database.default.port = 3306
```

**Ubah menjadi (hapus tanda # dan sesuaikan):**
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

**Catatan:**
- `database`: Sesuaikan dengan nama database yang dibuat (`task_monitoring`)
- `username`: Biasanya `root`
- `password`: Kosongkan jika tidak ada password, atau isi password MySQL Anda
- `port`: Biasanya `3306`

**Simpan file!**

---

## 📦 STEP 3: Install Dependencies

### 3.1 Buka Terminal/CMD di folder project

**Windows:**
- Tekan `Shift + Right Click` di folder `backend-ci`
- Pilih **"Open PowerShell window here"** atau **"Open command window here"**

### 3.2 Install dengan Composer

```bash
composer install
```

**Jika composer tidak ditemukan:**

**Windows dengan XAMPP:**
```bash
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install
```

**Atau install Composer:**
1. Download: https://getcomposer.org/download/
2. Install sesuai instruksi
3. Jalankan `composer install` lagi

**Tunggu sampai selesai** (bisa beberapa menit)

---

## 🚀 STEP 4: Start Servers

### Opsi A: Menggunakan Script (Paling Mudah) ⭐

**Windows:**
```bash
# Double-click file start.bat
# Atau jalankan di terminal:
start.bat
```

**Linux/Mac:**
```bash
chmod +x start.sh
./start.sh
```

Script akan otomatis:
- ✅ Cek .env file
- ✅ Cek dependencies
- ✅ Start CI4 server
- ✅ Start WebSocket server

### Opsi B: Manual (2 Terminal Terpisah)

**Terminal 1 - CI4 Server:**
```bash
cd backend-ci
php spark serve
```

**Output yang diharapkan:**
```
CodeIgniter v4.x.x Development Server
http://localhost:8082
Press Ctrl+C to stop
```

**Terminal 2 - WebSocket Server:**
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
Press Ctrl+C to stop
```

---

## 🌐 STEP 5: Akses Aplikasi

### 5.1 Buka Browser

```
http://localhost:8082
```

### 5.2 Login

**Jika sudah ada user di database:**
- Email: Sesuai data di database
- Password: Sesuai data di database

**Jika belum ada user, buat di database:**

**Via phpMyAdmin:**
1. Buka: `http://localhost/phpmyadmin`
2. Pilih database `task_monitoring`
3. Klik tab **"SQL"**
4. Paste query berikut:
```sql
INSERT INTO users (email, password, role, name, is_active) 
VALUES ('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin', 1);
```
5. Klik **"Go"**

**Password default:** `password`

**Via Command Line:**
```bash
mysql -u root -p task_monitoring
```
```sql
INSERT INTO users (email, password, role, name, is_active) 
VALUES ('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin', 1);
EXIT;
```

### 5.3 Verifikasi

Setelah login, cek:
- ✅ Dashboard muncul
- ✅ WebSocket status "Connected" (di bottom-right)
- ✅ Tidak ada error di browser console (F12)

---

## 🔍 Troubleshooting

### ❌ Port 8080 sudah digunakan

**Solusi:**
```bash
# Gunakan port lain
php spark serve --port 8081
php spark websocket:serve 8081
```

**Update WebSocket URL di frontend:**
Edit `backend-ci/app/Views/dashboard/index.php`:
```javascript
const WS_URL = 'ws://localhost:8081';
```

### ❌ Database connection error

**Cek:**
1. MySQL service running? (XAMPP Control Panel)
2. Database `task_monitoring` sudah dibuat?
3. File `.env` sudah dikonfigurasi dengan benar?
4. Credentials benar?

**Test koneksi:**
```bash
mysql -u root -p task_monitoring
```

### ❌ Composer tidak ditemukan

**Install Composer:**
1. Download: https://getcomposer.org/download/
2. Install sesuai OS
3. Atau gunakan PHP dari XAMPP (lihat Step 3)

### ❌ WebSocket tidak connect

**Cek:**
1. WebSocket server running? (Terminal 2)
2. Port WebSocket sama dengan di frontend?
3. Browser console (F12) untuk error?
4. Firewall tidak block port?

**Test WebSocket:**
Buka browser console (F12) dan test:
```javascript
const ws = new WebSocket('ws://localhost:8082');
ws.onopen = () => console.log('✅ Connected');
ws.onerror = (e) => console.error('❌ Error:', e);
```

---

## 📋 Checklist Running

Sebelum running, pastikan:
- [ ] MySQL service running (XAMPP)
- [ ] Database `task_monitoring` sudah dibuat
- [ ] File `schema.sql` sudah diimport
- [ ] File `.env` sudah dikonfigurasi
- [ ] `composer install` sudah dijalankan
- [ ] Port 8080 tidak digunakan aplikasi lain

Setelah running, cek:
- [ ] CI4 server running (Terminal 1)
- [ ] WebSocket server running (Terminal 2)
- [ ] Browser bisa akses `http://localhost:8082`
- [ ] Login berhasil
- [ ] WebSocket status "Connected"
- [ ] Fitur-fitur berfungsi

---

## 🎯 Quick Reference

```bash
# 1. Setup Database
mysql -u root -p task_monitoring < database/schema.sql

# 2. Setup Environment
cd backend-ci
copy env .env
# Edit .env dengan database credentials

# 3. Install Dependencies
composer install

# 4. Start Servers
# Windows:
start.bat

# Linux/Mac:
./start.sh

# 5. Akses
# http://localhost:8082
```

---

## 📞 Butuh Bantuan?

1. Cek `RUNNING_GUIDE.md` untuk dokumentasi lengkap
2. Cek `QUICK_START.md` untuk quick reference
3. Cek logs di `backend-ci/writable/logs/`
4. Cek browser console (F12) untuk error JavaScript
5. Cek WebSocket server console untuk error WebSocket

---

**Selamat! Aplikasi siap digunakan! 🎉**

