# Troubleshooting - "localhost refused to connect"

## Masalah: localhost refused to connect

Error ini berarti **server belum running** atau ada masalah dengan konfigurasi.

---

## ✅ Solusi Step-by-Step

### Step 1: Pastikan Server Running

**Cara 1: Menggunakan Script (Paling Mudah)**

1. Buka **Command Prompt** atau **PowerShell** di folder project
2. Jalankan:
   ```bash
   start.bat
   ```
3. Akan muncul 2 window terminal:
   - Window 1: CI4 Server
   - Window 2: WebSocket Server
4. **JANGAN TUTUP** kedua window tersebut
5. Buka browser: `http://localhost:8082`

**Cara 2: Manual (2 Terminal Terpisah)**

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

**Terminal 2 - WebSocket Server (Opsional, untuk real-time):**
```bash
cd backend-ci
php spark websocket:serve
```

**JANGAN TUTUP terminal-terminal tersebut!**

---

## 🔍 Checklist Troubleshooting

### 1. Cek PHP Terinstall

```bash
php -v
```

**Harus muncul:**
```
PHP 7.4.x atau lebih tinggi
```

**Jika tidak ada:**
- Pastikan XAMPP sudah terinstall
- Atau install PHP standalone
- Pastikan PHP ada di PATH

**Windows dengan XAMPP:**
```bash
C:\xampp\php\php.exe -v
```

### 2. Cek File .env

```bash
# Pastikan file .env ada
cd backend-ci
dir .env
```

**Jika tidak ada:**
```bash
copy env .env
# Edit .env dengan database credentials
```

### 3. Cek Dependencies Terinstall

```bash
cd backend-ci
dir vendor
```

**Jika folder vendor tidak ada atau kosong:**
```bash
composer install
```

**Jika composer tidak ditemukan:**
- Download: https://getcomposer.org/download/
- Atau gunakan PHP dari XAMPP:
  ```bash
  C:\xampp\php\php.exe C:\xampp\composer\composer.phar install
  ```

### 4. Cek Port 8080 Tidak Digunakan

```bash
# Windows
netstat -ano | findstr :8080

# Jika ada output, berarti port sudah digunakan
```

**Jika port sudah digunakan:**

**Opsi A: Gunakan port lain**
```bash
php spark serve --port 8081
```

**Opsi B: Stop aplikasi yang menggunakan port 8080**
```bash
# Cari PID dari netstat output
taskkill /PID <PID> /F
```

### 5. Cek Error di Terminal

Saat menjalankan `php spark serve`, cek apakah ada error message.

**Error umum:**

**a) "Class not found"**
```bash
cd backend-ci
composer dump-autoload
```

**b) "Database connection error"**
- Cek MySQL service running (XAMPP Control Panel)
- Cek file `.env` sudah dikonfigurasi
- Cek database sudah dibuat

**c) "Permission denied" (Linux/Mac)**
```bash
chmod -R 777 backend-ci/writable/
```

---

## 🚀 Cara Menjalankan yang Benar

### Windows (Paling Mudah)

1. **Buka Command Prompt atau PowerShell**
2. **Navigate ke folder project:**
   ```bash
   cd D:\xampp\htdocs\task_mon
   ```
3. **Jalankan script:**
   ```bash
   start.bat
   ```
4. **Tunggu sampai muncul 2 window terminal**
5. **Buka browser:** `http://localhost:8082`

### Manual (Jika Script Tidak Bekerja)

**Terminal 1:**
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
php spark serve
```

**Terminal 2 (Opsional - untuk WebSocket):**
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
php spark websocket:serve
```

**JANGAN TUTUP terminal-terminal tersebut!**

---

## ⚠️ Kesalahan Umum

### ❌ Menutup Terminal
**Masalah:** Setelah menjalankan `php spark serve`, terminal ditutup
**Solusi:** Terminal HARUS tetap terbuka selama server running

### ❌ Tidak di Folder yang Benar
**Masalah:** Menjalankan command di folder yang salah
**Solusi:** Pastikan di folder `backend-ci`:
```bash
cd backend-ci
php spark serve
```

### ❌ Port Sudah Digunakan
**Masalah:** Port 8080 sudah digunakan aplikasi lain
**Solusi:** Gunakan port lain atau stop aplikasi yang menggunakan port 8080

### ❌ PHP Tidak di PATH
**Masalah:** Command `php` tidak ditemukan
**Solusi:** 
- Gunakan full path: `C:\xampp\php\php.exe spark serve`
- Atau tambahkan PHP ke PATH

---

## 🔧 Quick Fix

Jika masih tidak bisa, coba urutan ini:

```bash
# 1. Pastikan di folder project
cd D:\xampp\htdocs\task_mon

# 2. Cek PHP
php -v

# 3. Masuk ke backend-ci
cd backend-ci

# 4. Cek .env
dir .env

# 5. Jika tidak ada, copy
copy env .env

# 6. Cek vendor
dir vendor

# 7. Jika tidak ada, install
composer install

# 8. Start server
php spark serve
```

---

## 📞 Masih Tidak Bisa?

1. **Cek error message di terminal** - Copy error message
2. **Cek logs:** `backend-ci/writable/logs/`
3. **Cek browser console (F12)** - Lihat error JavaScript
4. **Cek apakah MySQL running** - XAMPP Control Panel

**Error yang mungkin muncul:**
- Database connection error → Cek `.env` dan MySQL
- Class not found → Jalankan `composer dump-autoload`
- Port already in use → Gunakan port lain
- Permission denied → Cek file permissions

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

## 🎯 Tips

1. **Gunakan 2 terminal terpisah** - Satu untuk CI4, satu untuk WebSocket
2. **Jangan tutup terminal** - Server akan stop jika terminal ditutup
3. **Cek output terminal** - Error biasanya muncul di terminal
4. **Gunakan script start.bat** - Lebih mudah dan otomatis

---

**Jika masih ada masalah, kirimkan error message yang muncul di terminal!**

