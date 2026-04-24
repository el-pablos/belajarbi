<?php
// Template preview page - included by preview1-5.php
// Variables expected: $palette (array with bodyBg, drawerBg, navBg, cardBg, primary, name, desc, num)

if (!isset($palette)) { die('Direct access not allowed'); }

$p = $palette;
$darkenPrimary = $p['primary']; // used for hover states
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Preview <?= $p['num'] ?>: <?= htmlspecialchars($p['name']) ?> — BelajarBI</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: .9375rem;
        line-height: 1.5;
        color: #1d2125;
        background-color: <?= $p['bodyBg'] ?>;
    }

    /* === FLOATING INFO BAR === */
    .preview-bar {
        position: fixed; top: 0; left: 0; right: 0; z-index: 9999;
        background: linear-gradient(135deg, <?= $p['primary'] ?> 0%, <?= $p['primary'] ?>dd 100%);
        color: #fff; padding: 10px 20px;
        display: flex; align-items: center; justify-content: space-between;
        font-size: .85rem; box-shadow: 0 2px 12px rgba(0,0,0,.15);
    }
    .preview-bar strong { font-size: 1rem; }
    .preview-bar .swatches { display: flex; gap: 6px; align-items: center; }
    .preview-bar .sw { width: 24px; height: 24px; border-radius: 6px; border: 2px solid rgba(255,255,255,.5); }
    .preview-bar a { color: #fff; text-decoration: none; background: rgba(255,255,255,.2); padding: 6px 16px; border-radius: 6px; font-weight: 600; }
    .preview-bar a:hover { background: rgba(255,255,255,.3); }

    /* === NAVBAR === */
    .navbar {
        position: fixed; top: 42px; left: 0; right: 0; z-index: 1000;
        height: 60px;
        background: <?= $p['navBg'] ?>;
        border-bottom: 1px solid #dee2e6;
        display: flex; align-items: center; padding: 0 1rem;
        box-shadow: none;
    }
    .navbar .brand { display: flex; align-items: center; gap: .5rem; font-weight: 700; font-size: 1.1rem; color: <?= $p['primary'] ?>; text-decoration: none; }
    .navbar .brand-icon { width: 32px; height: 32px; background: <?= $p['primary'] ?>; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: .85rem; }
    .navbar .nav-items { display: flex; gap: 1.5rem; margin-left: auto; align-items: center; }
    .navbar .nav-item { color: #495057; text-decoration: none; font-size: .875rem; }
    .navbar .nav-item:hover { color: <?= $p['primary'] ?>; }
    .navbar .avatar { width: 32px; height: 32px; border-radius: 50%; background: <?= $p['primary'] ?>22; display: flex; align-items: center; justify-content: center; color: <?= $p['primary'] ?>; font-weight: 700; font-size: .8rem; }

    /* === DRAWER / SIDEBAR === */
    .drawer {
        position: fixed; top: 102px; left: 0; bottom: 0;
        width: 285px;
        background: <?= $p['drawerBg'] ?>;
        border-right: 1px solid rgba(0,0,0,.06);
        padding: 1rem 0;
        overflow-y: auto;
    }
    .drawer-item { display: flex; align-items: center; gap: .75rem; padding: .6rem 1.25rem; color: #495057; text-decoration: none; font-size: .875rem; transition: background .15s; }
    .drawer-item:hover { background: rgba(0,0,0,.04); }
    .drawer-item.active { color: <?= $p['primary'] ?>; font-weight: 600; background: <?= $p['primary'] ?>12; border-left: 3px solid <?= $p['primary'] ?>; }
    .drawer-item .icon { width: 20px; text-align: center; opacity: .6; }
    .drawer-section { padding: .5rem 1.25rem; font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; color: #8f959e; font-weight: 600; margin-top: .75rem; }

    /* === PAGE CONTENT === */
    #page-content {
        margin-left: 285px;
        margin-top: 102px;
        padding: 1.5rem;
        min-height: calc(100vh - 102px);
    }
    .main-inner { max-width: 900px; }

    /* === CARDS === */
    .card {
        background: <?= $p['cardBg'] ?>;
        border: 1px solid #dee2e6;
        border-radius: .5rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,.04);
    }
    .card-header {
        padding: .75rem 1.25rem;
        background: rgba(0,0,0,.02);
        border-bottom: 1px solid #dee2e6;
        font-weight: 600;
        font-size: .95rem;
        display: flex; align-items: center; gap: .5rem;
    }
    .card-body { padding: 1.25rem; }
    .card-body p { color: #6a737b; font-size: .875rem; line-height: 1.6; }

    /* === BREADCRUMB === */
    .breadcrumb {
        display: flex; gap: .25rem; list-style: none; padding: 0; margin-bottom: 1rem;
        font-size: .8rem; color: #8f959e;
    }
    .breadcrumb a { color: <?= $p['primary'] ?>; text-decoration: none; }
    .breadcrumb .sep { margin: 0 .25rem; }

    /* === BUTTONS === */
    .btn { display: inline-block; padding: .5rem 1rem; border-radius: .375rem; font-size: .875rem; font-weight: 500; text-decoration: none; border: none; cursor: pointer; }
    .btn-primary { background: <?= $p['primary'] ?>; color: #fff; }
    .btn-outline { background: transparent; border: 1px solid #dee2e6; color: #495057; }

    /* === COURSE LIST === */
    .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; margin-top: 1rem; }
    .course-card { background: <?= $p['cardBg'] ?>; border: 1px solid #dee2e6; border-radius: .5rem; overflow: hidden; transition: box-shadow .2s; }
    .course-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.08); }
    .course-img { height: 120px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 1.1rem; }
    .course-info { padding: 1rem; }
    .course-info h4 { font-size: .95rem; margin-bottom: .25rem; }
    .course-info p { font-size: .8rem; color: #8f959e; }
    .course-progress { height: 4px; background: #e9ecef; border-radius: 2px; margin-top: .75rem; overflow: hidden; }
    .course-progress-bar { height: 100%; border-radius: 2px; }

    /* === FOOTER === */
    .page-footer {
        margin-left: 285px;
        padding: 1.5rem;
        text-align: center;
        font-size: .8rem;
        color: #8f959e;
        border-top: 1px solid #dee2e6;
        background: <?= $p['cardBg'] ?>;
    }
    .page-footer a { color: <?= $p['primary'] ?>; text-decoration: none; }

    /* === CALENDAR WIDGET === */
    .calendar-mini { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; font-size: .75rem; text-align: center; }
    .calendar-mini .day-header { font-weight: 600; color: #8f959e; padding: 4px; }
    .calendar-mini .day { padding: 6px 4px; border-radius: 4px; }
    .calendar-mini .day.today { background: <?= $p['primary'] ?>; color: #fff; font-weight: 700; }
    .calendar-mini .day.has-event { background: <?= $p['primary'] ?>15; color: <?= $p['primary'] ?>; font-weight: 600; }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .drawer { display: none; }
        #page-content, .page-footer { margin-left: 0; }
    }
</style>
</head>
<body>

<!-- Preview Info Bar -->
<div class="preview-bar">
    <div>
        <strong>Preview #<?= $p['num'] ?>: <?= htmlspecialchars($p['name']) ?></strong>
        &nbsp;&mdash;&nbsp; <?= htmlspecialchars($p['desc']) ?>
    </div>
    <div class="swatches">
        <div class="sw" style="background:<?= $p['bodyBg'] ?>" title="Body: <?= $p['bodyBg'] ?>"></div>
        <div class="sw" style="background:<?= $p['drawerBg'] ?>" title="Sidebar: <?= $p['drawerBg'] ?>"></div>
        <div class="sw" style="background:<?= $p['primary'] ?>" title="Aksen: <?= $p['primary'] ?>"></div>
        <a href="index.php">&larr; Semua Opsi</a>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar">
    <a href="#" class="brand">
        <div class="brand-icon">BI</div>
        BelajarBI
    </a>
    <div class="nav-items">
        <a href="#" class="nav-item">Beranda</a>
        <a href="#" class="nav-item">Kursus Saya</a>
        <a href="#" class="nav-item">Kalender</a>
        <span class="nav-item">|</span>
        <div class="avatar">AS</div>
    </div>
</nav>

<!-- Sidebar / Drawer -->
<div class="drawer">
    <div class="drawer-section">Navigasi</div>
    <a href="#" class="drawer-item active"><span class="icon">&#9776;</span> Beranda</a>
    <a href="#" class="drawer-item"><span class="icon">&#128218;</span> Dashboard</a>
    <a href="#" class="drawer-item"><span class="icon">&#128197;</span> Kalender</a>
    <a href="#" class="drawer-item"><span class="icon">&#128196;</span> File Pribadi</a>
    <div class="drawer-section">Kursus Saya</div>
    <a href="#" class="drawer-item"><span class="icon">&#9679;</span> Bahasa Indonesia Kelas X</a>
    <a href="#" class="drawer-item"><span class="icon">&#9679;</span> Bahasa Indonesia Kelas XI</a>
    <a href="#" class="drawer-item"><span class="icon">&#9679;</span> Bahasa Indonesia Kelas XII</a>
    <a href="#" class="drawer-item"><span class="icon">&#9679;</span> Sastra Indonesia</a>
    <div class="drawer-section">Administrasi</div>
    <a href="#" class="drawer-item"><span class="icon">&#9881;</span> Admin Situs</a>
    <a href="#" class="drawer-item"><span class="icon">&#128101;</span> Kelola Pengguna</a>
</div>

<!-- Main Content -->
<div id="page-content">
    <div class="main-inner">

        <ul class="breadcrumb">
            <li><a href="#">Beranda</a></li>
            <li class="sep">/</li>
            <li>Dashboard</li>
        </ul>

        <!-- Ringkasan Kursus -->
        <div class="card">
            <div class="card-header">&#128218; Ringkasan Kursus</div>
            <div class="card-body">
                <p>Selamat datang di BelajarBI! Platform pembelajaran Bahasa Indonesia ini membantu guru dan siswa mengelola kelas, materi, tugas, dan kuis secara online.</p>
                <div class="course-grid">
                    <div class="course-card">
                        <div class="course-img" style="background: linear-gradient(135deg, <?= $p['primary'] ?>, <?= $p['primary'] ?>aa)">Bahasa Indonesia X</div>
                        <div class="course-info">
                            <h4>Bahasa Indonesia Kelas X</h4>
                            <p>Guru: Ibu Sari &bull; 12 Topik</p>
                            <div class="course-progress"><div class="course-progress-bar" style="width:72%; background:<?= $p['primary'] ?>"></div></div>
                        </div>
                    </div>
                    <div class="course-card">
                        <div class="course-img" style="background: linear-gradient(135deg, #e67e22, #f39c12)">Bahasa Indonesia XI</div>
                        <div class="course-info">
                            <h4>Bahasa Indonesia Kelas XI</h4>
                            <p>Guru: Pak Budi &bull; 10 Topik</p>
                            <div class="course-progress"><div class="course-progress-bar" style="width:45%; background:#e67e22"></div></div>
                        </div>
                    </div>
                    <div class="course-card">
                        <div class="course-img" style="background: linear-gradient(135deg, #27ae60, #2ecc71)">Sastra Indonesia</div>
                        <div class="course-info">
                            <h4>Sastra Indonesia</h4>
                            <p>Guru: Ibu Rina &bull; 8 Topik</p>
                            <div class="course-progress"><div class="course-progress-bar" style="width:20%; background:#27ae60"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline & Kalender -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="card">
                <div class="card-header">&#128197; Kalender — April 2026</div>
                <div class="card-body">
                    <div class="calendar-mini">
                        <div class="day-header">Min</div><div class="day-header">Sen</div><div class="day-header">Sel</div><div class="day-header">Rab</div><div class="day-header">Kam</div><div class="day-header">Jum</div><div class="day-header">Sab</div>
                        <?php
                        for ($d = 1; $d <= 30; $d++) {
                            $cls = 'day';
                            if ($d == 24) $cls .= ' today';
                            if (in_array($d, [5, 12, 18, 28])) $cls .= ' has-event';
                            echo "<div class=\"$cls\">$d</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">&#128221; Aktivitas Terakhir</div>
                <div class="card-body">
                    <p style="margin-bottom:.75rem"><strong>siswa01</strong> mengumpulkan tugas <em>"Analisis Puisi"</em><br><small style="color:#8f959e">2 jam lalu</small></p>
                    <p style="margin-bottom:.75rem"><strong>guru02</strong> menambahkan materi baru di <em>Kelas XI</em><br><small style="color:#8f959e">5 jam lalu</small></p>
                    <p><strong>admin</strong> memperbarui pengaturan kursus<br><small style="color:#8f959e">1 hari lalu</small></p>
                </div>
            </div>
        </div>

        <!-- Tugas Mendatang -->
        <div class="card" style="margin-top:1rem">
            <div class="card-header">&#128203; Tugas Mendatang</div>
            <div class="card-body">
                <table style="width:100%; font-size:.875rem; border-collapse:collapse;">
                    <thead>
                        <tr style="border-bottom:2px solid #dee2e6; text-align:left;">
                            <th style="padding:.5rem">Tugas</th>
                            <th style="padding:.5rem">Kursus</th>
                            <th style="padding:.5rem">Deadline</th>
                            <th style="padding:.5rem">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom:1px solid #f0f0f0">
                            <td style="padding:.5rem">Menulis Esai Argumentasi</td>
                            <td style="padding:.5rem">Bahasa Indonesia X</td>
                            <td style="padding:.5rem">28 Apr 2026</td>
                            <td style="padding:.5rem"><span style="background:#ffeaa7;padding:2px 8px;border-radius:4px;font-size:.75rem">Belum</span></td>
                        </tr>
                        <tr style="border-bottom:1px solid #f0f0f0">
                            <td style="padding:.5rem">Kuis Tata Bahasa Bab 5</td>
                            <td style="padding:.5rem">Bahasa Indonesia XI</td>
                            <td style="padding:.5rem">30 Apr 2026</td>
                            <td style="padding:.5rem"><span style="background:#ffeaa7;padding:2px 8px;border-radius:4px;font-size:.75rem">Belum</span></td>
                        </tr>
                        <tr>
                            <td style="padding:.5rem">Review Cerpen Pilihan</td>
                            <td style="padding:.5rem">Sastra Indonesia</td>
                            <td style="padding:.5rem">25 Apr 2026</td>
                            <td style="padding:.5rem"><span style="background:#55efc4;padding:2px 8px;border-radius:4px;font-size:.75rem">Selesai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<div class="page-footer">
    <p>BelajarBI &copy; 2026 &mdash; Platform Belajar Bahasa Indonesia berbasis Moodle</p>
    <p style="margin-top:.25rem"><a href="index.php">&larr; Kembali ke Semua Opsi Warna</a> &nbsp;|&nbsp; <a href="/">Ke Website Asli</a></p>
</div>

</body>
</html>
