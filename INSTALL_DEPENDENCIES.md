# Instalasi Dependencies untuk PHP 7.4

## ⚠️ Error yang Terjadi

```
PHP Warning: require(D:\xampp\htdocs\task_mon\backend-ci\app\Config/../../vendor/codeigniter4/framework/system\bootstrap.php): 
failed to open stream: No such file or directory
```

**Penyebab:** Folder `vendor` belum ada karena dependencies belum terinstall.

---

## 🚀 Solusi Cepat

### Opsi 1: Menggunakan Script (Recommended)

Jalankan script yang sudah disediakan:

```bash
fix-php-version.bat
```

Script ini akan:
1. ✅ Menghapus `composer.lock` dan `vendor` (jika ada)
2. ✅ Auto-detect PHP dan Composer dari XAMPP
3. ✅ Install dependencies dengan `--ignore-platform-reqs`
4. ✅ Memberikan feedback jika ada error

---

### Opsi 2: Manual Install

**Step 1: Buka Command Prompt atau PowerShell**

**Step 2: Masuk ke folder backend-ci**
```bash
cd D:\xampp\htdocs\task_mon\backend-ci
```

**Step 3: Install dependencies**

**Jika Composer ada di D:\xampp\composer\:**
```bash
D:\xampp\php\php.exe D:\xampp\composer\composer.phar install --ignore-platform-reqs
```

**Jika Composer global (di PATH):**
```bash
composer install --ignore-platform-reqs
```

**Jika Composer tidak ada, install dulu:**
```bash
# Download Composer installer
D:\xampp\php\php.exe -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

# Install Composer
D:\xampp\php\php.exe composer-setup.php

# Install dependencies
D:\xampp\php\php.exe composer.phar install --ignore-platform-reqs

# Hapus installer
del composer-setup.php
```

**Step 4: Verifikasi**

Cek apakah folder `vendor` sudah dibuat:
```bash
dir vendor
```

Harus ada folder seperti:
- `vendor/codeigniter4/`
- `vendor/cboden/`
- `vendor/phpoffice/`
- dll

**Step 5: Jalankan aplikasi**
```bash
D:\xampp\php\php.exe spark serve
```

---

## 🔍 Troubleshooting

### Error: "composer.phar not found"

**Solusi:**
1. Download Composer dari https://getcomposer.org/download/
2. Simpan `composer.phar` di `D:\xampp\composer\`
3. Atau install Composer global

### Error: "PHP version mismatch"

**Solusi:**
- Pastikan menggunakan flag `--ignore-platform-reqs`
- Pastikan menggunakan PHP 7.4 dari XAMPP: `D:\xampp\php\php.exe`

### Error: "Memory limit exhausted"

**Solusi:**
```bash
# Increase memory limit
D:\xampp\php\php.exe -d memory_limit=512M D:\xampp\composer\composer.phar install --ignore-platform-reqs
```

### Error: "SSL certificate problem"

**Solusi:**
```bash
# Disable SSL verification (temporary)
D:\xampp\php\php.exe D:\xampp\composer\composer.phar install --ignore-platform-reqs --no-interaction --prefer-dist
```

---

## ✅ Checklist Setelah Install

- [ ] Folder `vendor` sudah ada
- [ ] Folder `vendor/codeigniter4/framework` sudah ada
- [ ] Tidak ada error saat menjalankan `php spark serve`
- [ ] Aplikasi bisa diakses di `http://localhost:8082`

---

## 📝 Catatan Penting

1. **Flag `--ignore-platform-reqs` WAJIB** digunakan karena beberapa dependencies mungkin memerlukan PHP 8.0+, tapi akan tetap bekerja di PHP 7.4

2. **Jangan hapus folder `vendor`** setelah terinstall, kecuali ingin install ulang

3. **File `composer.lock`** akan dibuat otomatis setelah install - ini file penting untuk menjaga versi dependencies

4. **Jika ada error runtime** setelah install, kemungkinan ada dependency yang benar-benar memerlukan PHP 8.0+. Pertimbangkan upgrade PHP jika memungkinkan.

---

## 🆘 Masih Bermasalah?

1. Cek log error di `backend-ci/writable/logs/`
2. Cek versi PHP: `D:\xampp\php\php.exe -v` (harus 7.4.x)
3. Cek apakah Composer terinstall: `D:\xampp\php\php.exe D:\xampp\composer\composer.phar --version`
4. Clear cache Composer: `D:\xampp\php\php.exe D:\xampp\composer\composer.phar clear-cache`

