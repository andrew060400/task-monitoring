# 🚀 Cara Menjalankan Aplikasi - Solusi "localhost refused to connect"

## ⚠️ Masalah: "localhost refused to connect"

Error ini berarti **server belum running**. Ikuti langkah-langkah berikut:

---

## ✅ Solusi Cepat (Windows dengan XAMPP)

### Step 1: Setup Awal (Hanya Sekali)

**1.1 Buat File .env**
```bash
# Buka Command Prompt di folder project
cd D:\xampp\htdocs\task_mon\backend-ci
copy env .env
```

**1.2 Edit File .env**
- Buka file `backend-ci\.env` dengan Notepad
- Cari bagian `#--------------------------------------------------------------------
# DATABASE`
- Hapus tanda `#` dan edit seperti ini:
```env
database.default.hostname = localhost
database.default.database = task_monitoring
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**1.3 Install Dependencies**

**Jika Error PHP Version:**
```bash
# Jalankan script fix terlebih dahulu
fix-php-version.bat
```

**Manual:**
```bash
# Jika composer ada di PATH
cd D:\xampp\htdocs\task_mon\backend-ci
composer install --ignore-platform-reqs

# Jika tidak, gunakan PHP dari XAMPP
cd D:\xampp\htdocs\task_mon\backend-ci
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install --ignore-platform-reqs
```

**Catatan:** Flag `--ignore-platform-reqs` diperlukan jika menggunakan PHP 7.4

### Step 2: Jalankan Server

**Cara 1: Menggunakan Script (Paling Mudah)**

1. **Double-click file `start.bat`** di folder project
2. Akan muncul 2 window terminal (JANGAN TUTUP!)
3. Buka browser: `http://localhost:8082`

**Cara 2: Manual (Jika Script Tidak Bekerja)**

**Buka Command Prompt dan jalankan:**

**Terminal 1:**
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
C:\xampp\php\php.exe spark serve
```

**Terminal 2 (Opsional - untuk WebSocket):**
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
C:\xampp\php\php.exe spark websocket:serve
```

**PENTING:** Jangan tutup terminal-terminal tersebut!

---

## 🔍 Troubleshooting

### Problem 1: PHP Tidak Ditemukan

**Error:** `'php' is not recognized`

**Solusi:**
Gunakan full path PHP dari XAMPP:
```bash
C:\xampp\php\php.exe spark serve
```

Atau tambahkan PHP ke PATH:
1. Buka System Properties → Environment Variables
2. Edit PATH
3. Tambahkan: `C:\xampp\php`
4. Restart Command Prompt

### Problem 2: File .env Tidak Ada

**Error:** Database connection error

**Solusi:**
```bash
cd backend-ci
copy env .env
# Edit .env dengan database credentials
```

### Problem 3: Dependencies Belum Terinstall

**Error:** Class not found

**Solusi:**
```bash
cd backend-ci
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install
```

### Problem 4: Port 8080 Sudah Digunakan

**Error:** Port already in use

**Solusi:**
```bash
# Gunakan port lain
C:\xampp\php\php.exe spark serve --port 8081
```

---

## 📋 Checklist Sebelum Running

- [ ] MySQL service running (XAMPP Control Panel → Start MySQL)
- [ ] Database `task_monitoring` sudah dibuat
- [ ] File `schema.sql` sudah diimport
- [ ] File `.env` sudah dikonfigurasi
- [ ] Dependencies sudah terinstall (`composer install`)
- [ ] Port 8080 tidak digunakan aplikasi lain

---

## 🎯 Step-by-Step Lengkap

### 1. Setup Database
```
1. Buka XAMPP Control Panel
2. Start MySQL
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Buat database: task_monitoring
5. Import: database/schema.sql
```

### 2. Setup Environment
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
copy env .env
# Edit .env dengan Notepad
```

### 3. Install Dependencies
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install
```

### 4. Start Server

**Cara Termudah:**
```bash
# Double-click start.bat
# Atau jalankan di Command Prompt:
cd D:\xampp\htdocs\task_mon
start.bat
```

**Cara Manual:**
```bash
# Terminal 1
cd D:\xampp\htdocs\task_mon\backend-ci
C:\xampp\php\php.exe spark serve

# Terminal 2 (Opsional)
cd D:\xampp\htdocs\task_mon\backend-ci
C:\xampp\php\php.exe spark websocket:serve
```

### 5. Akses Aplikasi
```
http://localhost:8082
```

---

## ✅ Verifikasi Server Running

Setelah menjalankan `php spark serve`, harus muncul:

```
CodeIgniter v4.x.x Development Server
http://localhost:8082
Press Ctrl+C to stop
```

**Jika muncul ini, server sudah running!**

Buka browser dan akses: `http://localhost:8082`

---

## ⚠️ PENTING!

1. **Jangan tutup terminal** - Server akan stop jika terminal ditutup
2. **Pastikan MySQL running** - XAMPP Control Panel → Start MySQL
3. **Gunakan full path PHP** jika PHP tidak di PATH
4. **Cek error di terminal** - Error biasanya muncul di terminal

---

## 🆘 Masih Tidak Bisa?

1. **Cek error message di terminal** - Copy error message
2. **Cek logs:** `backend-ci/writable/logs/`
3. **Cek apakah MySQL running** - XAMPP Control Panel
4. **Cek file .env** - Pastikan sudah dikonfigurasi

**Kirimkan error message yang muncul di terminal untuk bantuan lebih lanjut!**

---

**Selamat mencoba! 🎉**

