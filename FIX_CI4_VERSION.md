# Fix CodeIgniter 4 Version Compatibility dengan PHP 7.4

## Masalah

Error yang terjadi:
```
PHP Parse error: syntax error, unexpected ')', expecting '|' or variable (T_VARIABLE) 
in D:\xampp\htdocs\task_mon\backend-ci\vendor\codeigniter4\framework\system\Common.php on line 99
```

**Penyebab:**
- CodeIgniter 4.6.3 terinstall (membutuhkan PHP 8.0+)
- PHP 7.4.33 digunakan
- CodeIgniter 4.6.3 menggunakan fitur PHP 8.0+:
  - Union types: `catch (ErrorException|ValueError)`
  - Match expressions: `match (true) { ... }`

## Solusi: Downgrade CodeIgniter 4 ke Versi 4.4.x

CodeIgniter 4.4.x adalah versi terakhir yang mendukung PHP 7.4.

### Langkah 1: Update composer.json

File `composer.json` sudah diupdate untuk lock versi CodeIgniter 4 ke `~4.4.0`.

### Langkah 2: Hapus composer.lock dan vendor

```bash
cd backend-ci
del composer.lock
rmdir /s /q vendor
```

### Langkah 3: Install ulang dependencies

**Menggunakan script (Paling Mudah):**
```bash
fix-php-version.bat
```

**Manual:**
```bash
cd backend-ci

# Jika menggunakan XAMPP di D:\
D:\xampp\php\php.exe D:\xampp\composer\composer.phar install --ignore-platform-reqs

# Atau jika composer global
composer install --ignore-platform-reqs
```

### Langkah 4: Verifikasi

Setelah install, cek versi CodeIgniter 4:
```bash
cd backend-ci
D:\xampp\php\php.exe vendor/bin/codeigniter --version
```

Harus menunjukkan versi 4.4.x (bukan 4.6.x).

## Alternatif: Upgrade PHP ke 8.0+

Jika memungkinkan, upgrade PHP ke 8.0+ adalah solusi yang lebih baik:

1. Download PHP 8.0+ dari https://windows.php.net/download/
2. Extract ke folder baru (misal: `D:\php8`)
3. Update XAMPP untuk menggunakan PHP 8.0
4. Atau gunakan full path: `D:\php8\php.exe spark serve`

**Keuntungan:**
- Dapat menggunakan CodeIgniter 4 versi terbaru
- Mendapat fitur-fitur PHP 8.0+
- Performance lebih baik

## Setelah Fix

Jalankan aplikasi:
```bash
cd backend-ci
D:\xampp\php\php.exe spark serve
```

## Catatan

- CodeIgniter 4.4.x masih mendapat security updates
- Untuk production, disarankan upgrade ke PHP 8.0+ dan CodeIgniter 4.6.x
- PHP 7.4 sudah end of life sejak November 2022

