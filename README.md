# BelajarBI

<p align="center">
  <strong>LMS BelajarBI berbasis Moodle untuk kelas, guru, siswa, materi, kuis, tugas, kalender, dan aktivitas belajar Bahasa Indonesia.</strong>
</p>

<p align="center">
  <a href="https://github.com/el-pablos/belajarbi/actions/workflows/ci-validasi.yml">
    <img alt="CI Validasi" src="https://github.com/el-pablos/belajarbi/actions/workflows/ci-validasi.yml/badge.svg?branch=dev-tama">
  </a>
  <a href="https://github.com/el-pablos/belajarbi/releases">
    <img alt="Latest Release" src="https://img.shields.io/github/v/release/el-pablos/belajarbi?label=latest%20release">
  </a>
  <img alt="Branch" src="https://img.shields.io/badge/branch-dev--tama-1f6feb">
  <img alt="Stack" src="https://img.shields.io/badge/stack-Moodle%20%2B%20PHP%20%2B%20MySQL-0f6cbf">
  <img alt="License" src="https://img.shields.io/badge/license-GPLv3-blue">
</p>

BelajarBI adalah platform belajar berbasis Moodle yang saat ini berjalan di domain produksi `https://belajarbi.tams.codes/`. Repo ini dibuat sebagai snapshot operasional dari server agar perubahan berikutnya bisa dikelola dengan Git secara rapi: bisa di-clone dari lokal, diedit dari mesin mana pun, di-push ke GitHub, lalu ditarik ulang di VPS ketika perlu deploy. Fokus repo ini bukan mengganti Moodle menjadi framework baru, tapi membuat instalasi Moodle yang sudah hidup di server punya alur kerja modern: branch development yang jelas, validasi otomatis, dokumentasi satu pintu, screenshot referensi halaman, dan script operasi yang bisa diulang tanpa menebak-nebak.

Dokumentasi ini sengaja ditulis dalam bahasa Indonesia yang santai karena repo ini dipakai untuk kerja harian. Kalau ada orang baru masuk ke project, dia harus bisa paham tiga hal tanpa bongkar server dulu: BelajarBI itu apa, bagian teknisnya tersusun seperti apa, dan bagaimana cara melakukan perubahan dengan aman. Credential, token, password, file konfigurasi produksi, dan data runtime tidak disimpan di repo. Semua nilai sensitif harus tetap masuk lewat environment variable, secret manager, konfigurasi server, atau file lokal yang memang di-ignore Git.

## Ringkasan Produksi

| Area | Status |
| --- | --- |
| Domain produksi | `https://belajarbi.tams.codes/` |
| Platform | Moodle |
| Bahasa utama | PHP |
| Database | MySQL/MariaDB compatible |
| Web server produksi | Nginx + PHP-FPM |
| Branch kerja GitHub | `dev-tama` |
| Dokumentasi utama | `README.md` ini |
| Screenshot UI | `docs/screenshots/` |
| Script operasi | `ops/` |
| Konfigurasi sensitif | Tidak di-track, terutama `config.php`, `.env`, key, token, certificate private |

## Screenshot Halaman

Screenshot berikut diambil dari website live supaya dokumentasi tidak cuma teori. File gambarnya sengaja disimpan di repo agar tampilan BelajarBI punya baseline visual yang bisa dibandingkan saat ada update tema, plugin, atau konfigurasi.

### 1. Beranda

![Beranda BelajarBI](docs/screenshots/01-beranda.png)

Beranda adalah pintu masuk publik. Dari sini user bisa melihat identitas situs, akses login, dan navigasi dasar. Halaman ini penting untuk dicek setiap kali ada update tema karena perubahan kecil di CSS, cache Moodle, atau konfigurasi reverse proxy bisa langsung terasa di first impression user.

### 2. Login

![Halaman Login](docs/screenshots/02-login.png)

Halaman login adalah jalur autentikasi utama untuk admin, guru, dan siswa. Validasi login tidak cukup hanya melihat form tampil; harus diuji sampai dashboard berhasil dibuka setelah sesi dibuat. Repo ini punya script `ops/verify_login_matrix.sh` untuk menguji semua user aktif non-guest dengan password yang diberikan lewat argumen runtime, tanpa menyimpan password di source code.

### 3. Dashboard Admin

![Dashboard Admin](docs/screenshots/03-dashboard-admin.png)

Dashboard admin memperlihatkan area setelah login berhasil. Ini dipakai sebagai bukti bahwa session Moodle benar-benar valid dan user tidak tertahan di form login. Untuk audit lanjutan, halaman admin juga menjadi titik awal memeriksa plugin, scheduled task, enrolment, role, dan konfigurasi situs.

### 4. Daftar Kursus

![Daftar Kursus](docs/screenshots/04-daftar-kursus.png)

Daftar kursus adalah area penting untuk pengalaman guru dan siswa. Setelah login normal, user harus bisa melihat kursus sesuai role dan enrolment. Jika halaman ini kosong padahal user seharusnya punya akses, biasanya sumber masalah ada di role assignment, enrolment method, visibility course, cohort, atau permission context.

### 5. Profil

![Profil User](docs/screenshots/05-profil.png)

Halaman profil dipakai untuk mengecek data user, preferensi, dan identitas akun. Ini juga membantu saat debugging akun tertentu: apakah user aktif, apakah email valid, apakah profil bisa dibuka, dan apakah ada pembatasan policy yang membuat user gagal melakukan aktivitas.

### 6. Kalender

![Kalender](docs/screenshots/06-kalender.png)

Kalender membantu memantau event course, deadline tugas, kuis, dan aktivitas terjadwal lain. Di Moodle, kalender sering terkait cron dan scheduled task. Kalau event tidak muncul atau terlambat, selain cek data course, pastikan cron Moodle berjalan rutin.

## Arsitektur Project

BelajarBI memakai arsitektur klasik Moodle. Kode aplikasi berada di web root, file runtime dan upload user berada di moodledata, database menyimpan struktur kursus serta aktivitas, dan web server meneruskan request PHP ke PHP-FPM. Repo ini menyimpan codebase aplikasi dan dokumentasi operasional, bukan data produksi.

```mermaid
flowchart LR
  User[Admin, Guru, Siswa] --> Browser[Browser]
  Browser --> HTTPS[HTTPS belajarbi.tams.codes]
  HTTPS --> Nginx[Nginx Reverse Proxy]
  Nginx --> PHPFPM[PHP-FPM]
  PHPFPM --> Moodle[Moodle Application]
  Moodle --> DB[(MySQL Database)]
  Moodle --> Data[(Moodledata Storage)]
  Moodle --> Cron[Moodle Cron]
  Cron --> DB
  Cron --> Data
  GitHub[GitHub Repo el-pablos/belajarbi] --> VPS[VPS Working Copy]
  VPS --> Nginx
```

Alur request normalnya begini: user membuka domain, Nginx menerima koneksi HTTPS, request PHP diteruskan ke PHP-FPM, Moodle memuat konfigurasi lokal dari `config.php`, lalu Moodle membaca database dan file storage sesuai kebutuhan halaman. Untuk file yang diunggah user, Moodle tidak menyimpannya di repo, tapi di moodledata. Ini memang desain yang benar karena data user tidak boleh tercampur dengan source code. Karena itu, clone repo saja tidak otomatis membawa database produksi atau file upload produksi.

Di sisi Git, branch `dev-tama` dipakai sebagai branch kerja untuk perubahan yang sedang dirapikan. Setiap perubahan code, script, CI, screenshot, atau README harus di-commit. Setelah push, GitHub Actions menjalankan validasi dasar. Workflow release otomatis membuat tag version dan release terbaru setiap ada push ke branch yang dipantau. Dengan pola ini, perubahan kecil tetap punya jejak, dan kalau ada update yang bermasalah, kita bisa melacak commit serta release mana yang memicu perubahan.

## ERD Ringkas Moodle

Moodle punya skema database besar, jadi diagram ini bukan seluruh tabel. Diagram ini menyorot relasi inti yang paling sering relevan untuk BelajarBI: user, role, course, enrolment, activity, grade, dan file. Untuk audit mendalam, tabel lain seperti log, task, quiz attempt, assignment submission, dan forum post juga perlu dibaca sesuai kasusnya.

```mermaid
erDiagram
  mdl_user ||--o{ mdl_role_assignments : assigned
  mdl_role ||--o{ mdl_role_assignments : grants
  mdl_context ||--o{ mdl_role_assignments : scopes
  mdl_course ||--o{ mdl_context : has
  mdl_course ||--o{ mdl_enrol : offers
  mdl_enrol ||--o{ mdl_user_enrolments : enrolls
  mdl_user ||--o{ mdl_user_enrolments : joins
  mdl_course ||--o{ mdl_course_modules : contains
  mdl_modules ||--o{ mdl_course_modules : defines
  mdl_course ||--o{ mdl_grade_items : grades
  mdl_user ||--o{ mdl_grade_grades : receives
  mdl_grade_items ||--o{ mdl_grade_grades : records
  mdl_user ||--o{ mdl_files : owns
```

## Struktur Folder Penting

| Path | Fungsi |
| --- | --- |
| `admin/` | Area administrasi Moodle, termasuk CLI tools seperti reset password dan cron |
| `course/` | Fitur course, kategori, dan tampilan daftar kursus |
| `user/` | Profil user, preferences, dan halaman peserta |
| `mod/` | Modul aktivitas Moodle seperti assignment, quiz, forum, resource, dan lainnya |
| `theme/` | Tema dan asset tampilan |
| `lib/` | Library inti Moodle |
| `ops/` | Script operasional tambahan untuk BelajarBI |
| `.github/workflows/` | CI dan auto release GitHub Actions |
| `docs/screenshots/` | Screenshot dokumentasi halaman produksi |
| `config.php` | Konfigurasi lokal produksi, sengaja di-ignore dan tidak boleh masuk Git |

Folder `ops/` adalah tambahan praktis untuk pekerjaan server. Script di dalamnya tidak menyimpan password. Password dan kredensial database harus diberikan saat runtime lewat argumen atau environment variable. Dengan begitu, repo tetap aman walaupun di-clone di mesin lain.

## Alur Login dan Reset Password

Masalah login sebelumnya muncul karena beberapa akun tidak bisa masuk memakai password operasional yang diminta. Perbaikan dilakukan lewat CLI resmi Moodle, bukan dengan menulis hash manual ke database. Pendekatan ini lebih aman karena Moodle sendiri yang menangani format hash, validasi user, dan mekanisme internalnya.

Script reset:

```bash
MOODLE_DB_PASS='<isi-dari-secret-manager>' ./ops/reset_all_passwords.sh '<password-baru>'
```

Script verifikasi login:

```bash
MOODLE_DB_PASS='<isi-dari-secret-manager>' ./ops/verify_login_matrix.sh '<password-user>' 'https://belajarbi.tams.codes'
```

Script verifikasi mengambil daftar user aktif non-guest dari database, membuka halaman login, membaca `logintoken`, melakukan POST login, lalu membuka `/my/`. User dianggap berhasil hanya kalau halaman dashboard bisa diakses dan tidak kembali ke form login. Ini mengurangi false positive karena sekadar HTTP 200 dari halaman login bukan bukti login berhasil.

## Workflow Development

Alur kerja yang disarankan:

1. Clone branch development.

```bash
git clone -b dev-tama https://github.com/el-pablos/belajarbi.git
```

2. Buat perubahan lokal sesuai kebutuhan.

3. Jalankan validasi yang relevan sebelum commit.

```bash
bash -n ops/reset_all_passwords.sh
bash -n ops/verify_login_matrix.sh
```

4. Commit dengan format satu baris.

```bash
git add <file-yang-berubah>
git commit -m "update: jelasin perubahan singkat"
```

5. Push ke branch `dev-tama`.

```bash
git push origin dev-tama
```

6. Di server, pull perubahan setelah yakin CI hijau.

```bash
git pull origin dev-tama
```

Untuk server produksi, jangan commit file runtime. `config.php`, `.env`, private key, token, certificate private, cache lokal, virtual environment, dan dependency download lokal sudah masuk daftar ignore. Kalau ada file sensitif baru, tambahkan ke `.gitignore` sebelum pernah di-stage.

## CI/CD dan Release

Repo ini punya dua workflow utama:

| Workflow | File | Fungsi |
| --- | --- | --- |
| CI Validasi Dasar | `.github/workflows/ci-validasi.yml` | Mengecek sintaks script operasi, validitas YAML workflow, dan validasi dasar repo |
| Auto Release Tag | `.github/workflows/auto-release-tag.yml` | Membuat tag version dan GitHub Release otomatis setiap ada push ke branch yang dipantau |

Auto release memakai timestamp UTC, nomor run, dan short SHA agar tag unik. Release notes dibuat otomatis dari GitHub. Ini memenuhi kebutuhan version tagging tanpa harus membuat tag manual setiap commit. Kalau nanti butuh rilis yang lebih semantik, pola tag bisa diganti menjadi `vMAJOR.MINOR.PATCH`, tapi untuk snapshot operasional yang sering berubah, tag otomatis berbasis waktu lebih praktis dan menghindari benturan versi.

## Testing dan Verifikasi

BelajarBI adalah instalasi Moodle besar, jadi ada beberapa lapis verifikasi:

| Lapisan | Tujuan | Command |
| --- | --- | --- |
| Shell syntax | Pastikan script `ops/` tidak punya syntax error | `bash -n ops/reset_all_passwords.sh ops/verify_login_matrix.sh` |
| Login matrix | Pastikan semua user aktif non-guest bisa login | `MOODLE_DB_PASS='<secret>' ./ops/verify_login_matrix.sh '<password>' 'https://belajarbi.tams.codes'` |
| Git hygiene | Pastikan tidak ada file kotor atau untracked yang lupa | `git status --short --untracked-files=all` |
| Secret scan ringan | Cari pola token/secret yang tidak sengaja tertulis | Gunakan scanner internal atau `grep` dengan pola credential yang disimpan di luar repo |
| CI GitHub | Validasi otomatis saat push/PR | Lihat tab Actions di GitHub |

Untuk PHPUnit Moodle penuh, dibutuhkan environment test yang benar: database test terpisah, `phpunit.xml`, dependency lengkap, dan konfigurasi Moodle test environment. Jangan menjalankan test penuh langsung ke database produksi. Kalau nanti mau menambah test suite penuh, siapkan database terpisah dan jalankan bootstrap Moodle sesuai dokumentasi resmi.

## Security Baseline

Repo ini tidak boleh menyimpan credential. Beberapa prinsip yang wajib dipertahankan:

- `config.php` tidak di-track.
- `.env`, `.env.*`, token, key, certificate private, dan secret directory di-ignore.
- Password tidak ditulis di README, workflow, script, commit message, atau issue.
- Operasi yang butuh credential harus memakai environment variable atau secret GitHub Actions.
- User database produksi sebaiknya bukan `root`, tapi user khusus Moodle dengan privilege minimal.
- Port publik di VPS harus dibatasi hanya yang dibutuhkan.
- Web admin tambahan seperti dashboard, torrent UI, database UI, atau service internal sebaiknya tidak terbuka langsung ke internet.
- Header security Nginx perlu dievaluasi berkala, terutama HSTS, CSP, X-Content-Type-Options, Referrer-Policy, dan Permissions-Policy.
- Backup database dan moodledata harus diuji restore-nya, bukan hanya dibuat.

Security bukan satu kali pekerjaan. Setiap kali ada plugin baru, update Moodle, perubahan reverse proxy, atau pembukaan port baru, lakukan review ulang. Untuk LMS, risiko tidak hanya di code, tapi juga data siswa, file upload, session, role permission, dan konfigurasi enrolment.

## Deployment di VPS

Pola deploy yang disarankan:

```mermaid
flowchart TD
  Dev[Local Development] --> Commit[Commit satu baris]
  Commit --> Push[Push branch dev-tama]
  Push --> CI[GitHub Actions CI]
  CI --> Release[Auto Tag dan Release]
  CI --> Review[Review hasil CI]
  Review --> Pull[VPS git pull]
  Pull --> MoodleCache[Purge cache Moodle jika perlu]
  MoodleCache --> Smoke[Smoke test login dan halaman utama]
```

Untuk update code yang menyentuh Moodle core atau plugin, jangan langsung pull saat jam ramai. Ambil backup database dan moodledata dulu, cek changelog, lalu siapkan rollback. Setelah pull, jalankan smoke test minimal: beranda, login admin, dashboard, daftar kursus, profil, kalender, dan satu halaman course. Kalau ada cache issue, purge cache dari admin UI atau CLI resmi Moodle.

## Operasional Harian

Checklist pendek sebelum dan sesudah perubahan:

- Cek branch aktif dengan `git branch --show-current`.
- Cek status dengan `git status --short --untracked-files=all`.
- Pastikan tidak ada secret di diff dengan `git diff --cached`.
- Jalankan validasi script dan login matrix kalau perubahan menyentuh akun atau auth.
- Commit setiap perubahan dengan format satu baris.
- Push ke `dev-tama`.
- Tunggu CI selesai.
- Baru pull ke VPS produksi jika perubahan memang siap.

Kalau ada file baru yang muncul setelah menjalankan tooling lokal, jangan langsung commit. Cek dulu apakah file itu artefak sementara atau asset dokumentasi yang memang dibutuhkan. Contoh: `.venv-tools/` adalah artefak lokal dan sudah di-ignore; `docs/screenshots/*.png` adalah asset dokumentasi dan memang harus di-track.

## Statistik Repo

| Metrik | Keterangan |
| --- | --- |
| Branch kerja | `dev-tama` |
| Release | Dibuat otomatis lewat workflow `Auto Release Tag` |
| Dokumentasi visual | 6 screenshot halaman produksi |
| Script operasi khusus | Reset password massal dan verifikasi login matrix |
| Basis upstream | Moodle |
| License upstream | GPLv3 |

Statistik yang paling penting untuk project ini bukan jumlah bintang atau fork, tapi audit trail: commit yang jelas, branch yang rapi, CI yang jalan, release yang terbentuk, dan tidak ada credential yang bocor. Dengan begitu, BelajarBI tetap fleksibel untuk dikerjakan dari lokal, server, atau mesin lain.

## Kontributor

| Nama | Peran |
| --- | --- |
| el-pablos | Owner project, operator server, pengarah kebutuhan produk |
| Tama / BelajarBI maintainer | Pengelolaan deployment, dokumentasi, CI/CD, dan operasional repo |
| Moodle Community | Pengembang platform LMS open source yang menjadi fondasi BelajarBI |

## Roadmap Improvement

Beberapa improvement berikut layak jadi prioritas lanjutan:

1. Buat user database khusus Moodle dan hentikan penggunaan root untuk aplikasi.
2. Kunci firewall VPS agar hanya port penting yang publik.
3. Aktifkan dan uji backup database plus moodledata dengan skenario restore.
4. Tambahkan test environment Moodle terpisah untuk PHPUnit penuh.
5. Dokumentasikan prosedur rollback update Moodle/plugin.
6. Perketat header security Nginx.
7. Tambahkan monitoring uptime dan alert untuk HTTP, PHP-FPM, MySQL, disk, dan cron.
8. Rapikan strategi branch: `dev-tama` untuk kerja aktif, `main` untuk state stabil.

BelajarBI sudah punya fondasi yang kuat karena memakai Moodle, tapi fondasi yang bagus tetap butuh proses operasional yang disiplin. Repo ini adalah langkah ke arah itu: semua perubahan punya jejak, semua update bisa diverifikasi, semua dokumentasi penting terkumpul di satu README, dan semua asset visual utama tersedia untuk review cepat.
