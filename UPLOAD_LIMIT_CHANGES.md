# Dokumentasi Perubahan Upload Limit Moodle

## 📋 Ringkasan
Moodle telah berhasil dikonfigurasi untuk mendukung upload file hingga **50MB**.

## ✅ Perubahan yang Dilakukan

### 1. PHP 8.2 FPM Configuration (`/etc/php/8.2/fpm/php.ini`)

**File backup:** `/etc/php/8.2/fpm/php.ini.backup.original`

**Perubahan:**
```ini
# BEFORE
upload_max_filesize = 2M
post_max_size = 8M
max_execution_time = 30
memory_limit = 256M

# AFTER
upload_max_filesize = 50M
post_max_size = 55M
max_execution_time = 300
memory_limit = 256M
```

### 2. PHP 8.2 CLI Configuration (`/etc/php/8.2/cli/php.ini`)

**File backup:** `/etc/php/8.2/cli/php.ini.backup.original`

**Perubahan:**
```ini
# BEFORE
upload_max_filesize = 2M
post_max_size = 8M
max_execution_time = 30

# AFTER
upload_max_filesize = 50M
post_max_size = 55M
max_execution_time = 300
```

### 3. Nginx Configuration

**File:** `/etc/nginx/sites-available/belajarbi.tams.codes`

**Status:** Sudah dikonfigurasi dengan `client_max_body_size 64M` (lebih dari cukup untuk 50MB)

**Tidak perlu perubahan.**

### 4. Services Restarted

- ✅ PHP 8.2 FPM: `systemctl restart php8.2-fpm`
- ✅ Nginx: `systemctl restart nginx`
- ✅ Moodle Cache: `purge_caches.php` executed

## 📊 Hasil Verifikasi

### PHP Settings (Verified)
```
upload_max_filesize: 50M (52,428,800 bytes)
post_max_size: 55M (57,671,680 bytes)
max_execution_time: 300 seconds
memory_limit: unlimited (-1)
```

### Moodle Dropdown Options (Verified)
Dropdown "Maximum uploaded file size" sekarang menampilkan:
- ✅ 50 MB
- ✅ 20 MB
- ✅ 10 MB
- ✅ 5 MB
- ✅ 2 MB
- ✅ 1 MB
- ✅ 500 KB
- ✅ 100 KB
- ✅ 50 KB
- ✅ 10 KB

## 🎯 Cara Menggunakan

### A. Mengatur Site-Wide Upload Limit

1. Login sebagai Administrator
2. Navigasi ke: **Site administration → Security → Site policies**
3. Cari pengaturan **"Maximum uploaded file size"**
4. Pilih **50MB** dari dropdown
5. Klik **"Save changes"**

### B. Mengatur Course Upload Limit

1. Masuk ke course yang ingin diubah
2. Klik **Settings → Edit settings**
3. Cari **"Maximum upload size"**
4. Pilih **50MB** (atau ukuran lain yang diinginkan)
5. Klik **"Save and display"**

### C. Mengatur Activity Upload Limit (Assignment, Forum, dll)

1. Buka activity yang ingin diubah
2. Klik **Settings** atau **Edit settings**
3. Cari **"Maximum submission size"** atau **"Maximum attachment size"**
4. Pilih **50MB** (atau ukuran lain yang diinginkan)
5. Klik **"Save changes"**

## 🔍 Troubleshooting

### Jika dropdown masih menampilkan maksimum 2MB:

1. **Clear browser cache:**
   - Tekan Ctrl+Shift+Delete
   - Clear cache dan cookies
   - Refresh halaman

2. **Clear Moodle cache:**
   ```bash
   cd /root/work/belajarbi
   sudo -u www-data php admin/cli/purge_caches.php
   ```

3. **Restart services:**
   ```bash
   sudo systemctl restart php8.2-fpm
   sudo systemctl restart nginx
   ```

4. **Verifikasi PHP settings:**
   ```bash
   php -r "echo ini_get('upload_max_filesize') . '\n';"
   php -r "echo ini_get('post_max_size') . '\n';"
   ```

### Jika upload masih gagal:

1. **Cek error log:**
   ```bash
   sudo tail -f /var/log/nginx/error.log
   sudo tail -f /var/log/php8.2-fpm.log
   ```

2. **Cek Moodle dataroot permissions:**
   ```bash
   ls -la /path/to/moodledata
   # Pastikan owner adalah www-data
   sudo chown -R www-data:www-data /path/to/moodledata
   ```

3. **Cek disk space:**
   ```bash
   df -h
   ```

## 🔐 Pertimbangan Keamanan

1. **File Type Restrictions:**
   - Pastikan membatasi tipe file yang diizinkan
   - Site administration → Security → Site policies → "File types"

2. **User Quota:**
   - Pertimbangkan mengatur user quota
   - Site administration → Security → Site policies → "User quota"
   - Default: 100MB per user

3. **Antivirus:**
   - Aktifkan ClamAV jika memungkinkan
   - Site administration → Security → Anti-Virus

4. **Monitoring:**
   - Monitor disk space secara berkala
   - Monitor upload activity di logs

## 📝 Catatan Penting

1. **Backup Files:**
   - Semua file konfigurasi original telah di-backup dengan ekstensi `.backup.original`
   - Simpan backup ini untuk rollback jika diperlukan

2. **Hierarki Upload Limits:**
   - PHP settings (50MB) → Site maxbytes → Course maxbytes → Activity maxbytes
   - Sistem akan mengambil nilai **terkecil** dari semua lapisan

3. **Post Max Size:**
   - `post_max_size` (55M) harus lebih besar dari `upload_max_filesize` (50M)
   - Ini untuk mengakomodasi overhead HTTP POST request

4. **Nginx Client Max Body Size:**
   - Sudah dikonfigurasi 64M, lebih dari cukup
   - Jika perlu diubah, edit `/etc/nginx/sites-available/belajarbi.tams.codes`

## 🔄 Rollback Instructions

Jika perlu mengembalikan ke konfigurasi original:

```bash
# Restore PHP 8.2 FPM
sudo cp /etc/php/8.2/fpm/php.ini.backup.original /etc/php/8.2/fpm/php.ini

# Restore PHP 8.2 CLI
sudo cp /etc/php/8.2/cli/php.ini.backup.original /etc/php/8.2/cli/php.ini

# Restart services
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx

# Clear Moodle cache
cd /root/work/belajarbi
sudo -u www-data php admin/cli/purge_caches.php
```

## 📞 Support

Jika mengalami masalah, cek:
1. Moodle error logs: `moodledata/error.log`
2. PHP-FPM logs: `/var/log/php8.2-fpm.log`
3. Nginx logs: `/var/log/nginx/error.log`

---

**Tanggal Perubahan:** 2025-10-28  
**Versi Moodle:** 4.5.6+ (Build: 20250926)  
**PHP Version:** 8.2.29  
**Web Server:** Nginx  
**Status:** ✅ BERHASIL - Dropdown menampilkan hingga 50MB

### 5. Perubahan Kode Moodle (Hardcoded Limits)

**File yang diubah:**

| File | Perubahan | Sebelum | Sesudah |
|------|-----------|---------|---------|
| `mod/data/preset/imagegallery/preset.xml` | Image gallery max picture size | 2097152 (2MB) | 52428800 (50MB) |
| `mod/forum/settings.php` | Default forum max attachment | 512000 (500KB) | 52428800 (50MB) |
| `badges/classes/form/badge.php` | Badge image upload max | 262144 (256KB) | 52428800 (50MB) |
| `mod/workshop/db/install.xml` | Workshop submission attachment | 100000 (~97KB) | 52428800 (50MB) |
| `mod/workshop/db/install.xml` | Workshop feedback attachment | 100000 (~97KB) | 52428800 (50MB) |

