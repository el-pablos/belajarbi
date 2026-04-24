# Kustomisasi Tema BelajarBI

## Background Biru Muda

Warna background website diubah dari putih (#fff) ke biru muda (#e8f4fd) sesuai request user.

### Cara penerapan

Perubahan dilakukan melalui Moodle Admin → Appearance → Boost → "Raw initial SCSS" (`scsspre`):

```scss
$body-bg: #e8f4fd;
```

Variabel `$body-bg` adalah variabel Bootstrap yang mengontrol warna background body di seluruh halaman. Dengan mengatur ini di `scsspre`, warna diterapkan saat SCSS di-compile oleh Moodle.

### Catatan penting

- Perubahan ini **tersimpan di database** (`mdl_config_plugins` → `theme_boost` → `scsspre`), bukan di file
- Setelah mengubah `scsspre`, cache tema harus di-purge agar CSS ter-compile ulang
- Warna `#e8f4fd` dipilih karena biru muda lembut, tidak pekat/ngejreng
- Jika perlu rollback, kosongkan field `scsspre` di admin panel atau jalankan:
  ```sql
  UPDATE mdl_config_plugins SET value = '' WHERE plugin = 'theme_boost' AND name = 'scsspre';
  ```
  Lalu purge cache tema dari Admin → Development → Purge all caches

### Purge cache via CLI

```bash
sudo -u www-data php admin/cli/purge_caches.php
```
