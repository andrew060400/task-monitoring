# Fix: Class 'Locale' not found - Aktifkan Ekstensi intl

## Masalah

Error: `Class 'Locale' not found` di `TimeTrait.php:74`

**Penyebab:** Ekstensi PHP `intl` tidak diaktifkan. CodeIgniter 4 memerlukan ekstensi `intl` untuk internationalization (i18n).

## Solusi: Aktifkan Ekstensi intl di XAMPP

### Langkah 1: Cek File Extension

Pastikan file `php_intl.dll` ada di folder `D:\xampp\php\ext\`

### Langkah 2: Edit php.ini

1. Buka file `D:\xampp\php\php.ini` dengan text editor (Notepad++, VS Code, dll)

2. Cari baris yang berisi:
   ```ini
   ;extension=intl
   ```

3. Hapus tanda `;` (semicolon) di depan `extension=intl` sehingga menjadi:
   ```ini
   extension=intl
   ```

4. **PENTING:** Pastikan juga ekstensi berikut tidak dikomentari (tidak ada `;` di depannya):
   ```ini
   extension=mbstring
   extension=curl
   extension=openssl
   ```

5. Simpan file `php.ini`

### Langkah 3: Restart Apache

1. Buka **XAMPP Control Panel**
2. Stop Apache (klik **Stop**)
3. Start Apache lagi (klik **Start**)

### Langkah 4: Verifikasi

Jalankan perintah berikut untuk memastikan ekstensi intl sudah aktif:

```bash
D:\xampp\php\php.exe -m | findstr intl
```

Jika output menunjukkan `intl`, berarti ekstensi sudah aktif.

Atau cek dengan:
```bash
D:\xampp\php\php.exe -i | findstr "intl"
```

### Langkah 5: Test Aplikasi

Setelah ekstensi aktif, coba jalankan aplikasi lagi:

```bash
cd D:\xampp\htdocs\task_mon\backend-ci
D:\xampp\php\php.exe spark serve
```

## Troubleshooting

### Jika file php_intl.dll tidak ada

1. Download PHP 7.4 Thread Safe (TS) dari https://windows.php.net/download/
2. Extract file `php_intl.dll` dari folder `ext` di archive
3. Copy ke `D:\xampp\php\ext\`
4. Restart Apache

### Jika masih error setelah aktifkan intl

1. Pastikan menggunakan **Thread Safe (TS)** version, bukan Non-Thread Safe (NTS)
2. Cek apakah ada dependency DLL yang missing:
   ```bash
   D:\xampp\php\php.exe -i | findstr "intl"
   ```
3. Pastikan file `icudt*.dll` dan `icuuc*.dll` ada di folder `D:\xampp\php\`

### Jika menggunakan php.ini yang berbeda

XAMPP mungkin menggunakan `php.ini` yang berbeda untuk CLI. Cek dengan:

```bash
D:\xampp\php\php.exe --ini
```

Edit file yang ditunjukkan di output tersebut.

## Catatan

- Ekstensi `intl` diperlukan untuk:
  - Internationalization (i18n)
  - Locale handling
  - Date/time formatting
  - Number formatting

- Setelah mengaktifkan intl, restart Apache **WAJIB** dilakukan agar perubahan berlaku.

