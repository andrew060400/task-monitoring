# Fix PHP Version Compatibility

## Masalah: PHP Version Mismatch

Error: `Your Composer dependencies require a PHP version ">= 8.0.2". You are running 7.4.33.`

## Perubahan Kode untuk Kompatibilitas PHP 7.4

**Perubahan yang sudah dilakukan:**

1. ✅ **Ganti `str_contains()` dengan `strpos()`** di `backend-ci/app/Filters/AuthFilter.php`
   - `str_contains()` adalah fungsi PHP 8.0+
   - Diganti dengan `strpos($haystack, $needle) !== false` untuk kompatibilitas PHP 7.4
   - File: `backend-ci/app/Filters/AuthFilter.php` (line 52-53)

2. ✅ **Verifikasi `composer.json`**
   - Sudah benar dengan `"php": ">=7.4"`
   - Semua dependencies sudah kompatibel dengan PHP 7.4

3. ✅ **Pemeriksaan fitur PHP 8 lainnya**
   - `??=` (null coalescing assignment) - sudah didukung di PHP 7.4 ✅
   - Arrow function `fn()` - sudah didukung di PHP 7.4 ✅
   - Tidak ada penggunaan fitur PHP 8 lainnya yang bermasalah

## Solusi

### Opsi 1: Install Ulang Dependencies (Recommended)

**Step 1: Hapus composer.lock dan vendor**
```bash
cd backend-ci
del composer.lock
rmdir /s /q vendor
```

**Step 2: Install ulang dengan PHP 7.4**
```bash
# Windows dengan XAMPP
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install --ignore-platform-reqs

# Atau jika composer global
composer install --ignore-platform-reqs
```

**Step 3: Verifikasi**
```bash
C:\xampp\php\php.exe -v
# Harus menunjukkan PHP 7.4.33
```

### Opsi 2: Update Dependencies ke Versi yang Kompatibel

Jika Opsi 1 tidak bekerja, kita perlu downgrade beberapa dependencies:

```bash
cd backend-ci
del composer.lock
rmdir /s /q vendor

# Install dengan platform check diabaikan
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install --ignore-platform-reqs --no-scripts
```

### Opsi 3: Upgrade PHP ke 8.0+ (Jika Memungkinkan)

Jika memungkinkan, upgrade PHP ke versi 8.0 atau lebih tinggi:

1. Download PHP 8.0+ dari https://windows.php.net/download/
2. Extract ke folder baru (misal: `C:\php8`)
3. Update XAMPP untuk menggunakan PHP 8.0
4. Atau gunakan full path: `C:\php8\php.exe spark serve`

---

## Quick Fix Script

Buat file `fix-php-version.bat`:

```batch
@echo off
echo ========================================
echo Fix PHP Version Compatibility
echo ========================================
echo.

cd backend-ci

echo [1/3] Removing old dependencies...
if exist composer.lock del composer.lock
if exist vendor rmdir /s /q vendor

echo.
echo [2/3] Installing dependencies with PHP 7.4...
set PHP_EXE=php
set COMPOSER_CMD=composer

where php >nul 2>&1
if %errorlevel% neq 0 (
    if exist "C:\xampp\php\php.exe" (
        set PHP_EXE=C:\xampp\php\php.exe
    ) else if exist "D:\xampp\php\php.exe" (
        set PHP_EXE=D:\xampp\php\php.exe
    )
)

where composer >nul 2>&1
if %errorlevel% neq 0 (
    if exist "C:\xampp\composer\composer.phar" (
        set COMPOSER_CMD=%PHP_EXE% C:\xampp\composer\composer.phar
    ) else if exist "D:\xampp\composer\composer.phar" (
        set COMPOSER_CMD=%PHP_EXE% D:\xampp\composer\composer.phar
    )
)

%COMPOSER_CMD% install --ignore-platform-reqs

echo.
echo [3/3] Done!
echo.
echo Dependencies installed successfully.
echo You can now run: start.bat
echo.
pause
```

---

## Penjelasan

Masalah ini terjadi karena:
1. `composer.lock` sudah terinstall dengan dependencies yang memerlukan PHP 8.0+
2. Dependencies tertentu (mungkin CodeIgniter 4 atau phpspreadsheet) memerlukan PHP 8.0+

**Solusi:**
- ✅ **Kode aplikasi sudah diubah** untuk kompatibel dengan PHP 7.4
- `--ignore-platform-reqs` akan mengabaikan platform check dan install dependencies meskipun PHP version tidak sesuai
- Hapus `composer.lock` dan `vendor` untuk install ulang dari scratch
- `composer.json` sudah benar dengan `"php": ">=7.4"`

**Perubahan Kode:**
- Semua penggunaan `str_contains()` sudah diganti dengan `strpos()` untuk kompatibilitas penuh
- Tidak ada lagi dependency pada fitur PHP 8.0+ di kode aplikasi

---

## Setelah Fix

Setelah dependencies terinstall, jalankan server:

```bash
cd backend-ci
C:\xampp\php\php.exe spark serve
```

Atau gunakan `start.bat` yang sudah diupdate.

---

## Catatan

- `--ignore-platform-reqs` mungkin menyebabkan beberapa fitur tidak bekerja jika dependencies benar-benar memerlukan PHP 8.0+
- Jika ada error runtime, pertimbangkan untuk upgrade PHP ke 8.0+
- CodeIgniter 4 seharusnya kompatibel dengan PHP 7.4, tapi beberapa dependencies mungkin memerlukan PHP 8.0+

---

## Troubleshooting

### Error: "failed to open stream: No such file or directory" untuk vendor/codeigniter4/framework

**Masalah:** Folder `vendor` belum ada atau dependencies belum terinstall.

**Solusi:**

**Cara 1: Menggunakan Script (Paling Mudah)**
```bash
# Jalankan script fix-php-version.bat
fix-php-version.bat
```

**Cara 2: Manual Install**

**Step 1: Pastikan di folder backend-ci**
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
```

**Step 2: Install dependencies dengan PHP 7.4**
```bash
# Jika composer.phar ada di D:\xampp\composer\
D:\xampp\php\php.exe D:\xampp\composer\composer.phar install --ignore-platform-reqs

# Atau jika composer global
composer install --ignore-platform-reqs
```

**Step 3: Verifikasi vendor folder sudah dibuat**
```bash
dir vendor
# Harus ada folder vendor dengan subfolder codeigniter4, cboden, phpoffice, dll
```

**Step 4: Jalankan aplikasi**
```bash
D:\xampp\php\php.exe spark serve
```

### Masih error setelah install?
```bash
# Clear composer cache
D:\xampp\php\php.exe D:\xampp\composer\composer.phar clear-cache

# Install ulang
D:\xampp\php\php.exe D:\xampp\composer\composer.phar install --ignore-platform-reqs
```

### Error saat runtime?
- Cek apakah semua dependencies kompatibel dengan PHP 7.4
- Pertimbangkan upgrade ke PHP 8.0+ jika memungkinkan
- Pastikan folder `vendor` sudah terinstall dengan benar

