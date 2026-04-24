<?php
// Preview Color Palette Selector untuk BelajarBI
// Halaman ini menampilkan 5 opsi warna background biru muda

$palettes = [
    1 => [
        'name'     => 'Soft Sky Blue',
        'bodyBg'   => '#e8f4fd',
        'drawerBg' => '#d4eaf8',
        'navBg'    => '#ffffff',
        'cardBg'   => '#ffffff',
        'primary'  => '#0f6cbf',
        'desc'     => 'Biru langit lembut — warna default yang sudah diterapkan. Cukup terang, nyaman di mata, cocok untuk belajar lama.',
    ],
    2 => [
        'name'     => 'Ice Whisper',
        'bodyBg'   => '#f0f7ff',
        'drawerBg' => '#e0edf8',
        'navBg'    => '#ffffff',
        'cardBg'   => '#ffffff',
        'primary'  => '#0f6cbf',
        'desc'     => 'Biru sangat tipis, hampir putih. Perubahan halus dari putih polos tapi tetap terasa bersih dan modern.',
    ],
    3 => [
        'name'     => 'Ocean Mist',
        'bodyBg'   => '#e3eef8',
        'drawerBg' => '#d0e1f0',
        'navBg'    => '#ffffff',
        'cardBg'   => '#ffffff',
        'primary'  => '#1a73b5',
        'desc'     => 'Biru laut berkabut — sedikit lebih tegas dari Sky Blue tapi masih lembut. Memberikan kesan profesional.',
    ],
    4 => [
        'name'     => 'Aqua Soft',
        'bodyBg'   => '#e6f4f1',
        'drawerBg' => '#d3e9e5',
        'navBg'    => '#ffffff',
        'cardBg'   => '#ffffff',
        'primary'  => '#0d8a72',
        'desc'     => 'Biru kehijauan (teal) yang menenangkan. Beda dari biru biasa, cocok untuk nuansa segar dan natural.',
    ],
    5 => [
        'name'     => 'Lavender Breeze',
        'bodyBg'   => '#eef0f9',
        'drawerBg' => '#e0e3f2',
        'navBg'    => '#ffffff',
        'cardBg'   => '#ffffff',
        'primary'  => '#5b5fc7',
        'desc'     => 'Biru keunguan lembut (lavender). Terasa elegan, cocok untuk platform edukasi modern.',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Preview Warna Background — BelajarBI</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: #f4f6f9; color: #1d2125; }
    .header { background: #0f6cbf; color: #fff; padding: 2rem 1.5rem; text-align: center; }
    .header h1 { font-size: 1.75rem; font-weight: 700; margin-bottom: .5rem; }
    .header p { font-size: 1rem; opacity: .9; max-width: 700px; margin: 0 auto; }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.5rem; padding: 2rem 1.5rem; max-width: 1200px; margin: 0 auto; }
    .palette-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.08); transition: transform .2s, box-shadow .2s; }
    .palette-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
    .palette-preview { height: 200px; position: relative; display: flex; }
    .preview-sidebar { width: 70px; display: flex; flex-direction: column; padding: 12px 8px; gap: 8px; }
    .preview-sidebar .dot { width: 100%; height: 10px; border-radius: 4px; opacity: .4; }
    .preview-main { flex: 1; padding: 16px; display: flex; flex-direction: column; gap: 10px; }
    .preview-nav { height: 36px; border-radius: 6px; display: flex; align-items: center; padding: 0 12px; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
    .preview-nav .logo { width: 20px; height: 20px; border-radius: 4px; }
    .preview-nav .text { height: 8px; border-radius: 3px; background: #dee2e6; flex: 1; max-width: 80px; }
    .preview-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; flex: 1; }
    .preview-card-item { border-radius: 6px; padding: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
    .preview-card-item .line { height: 6px; border-radius: 3px; margin-bottom: 5px; }
    .preview-card-item .line:last-child { margin-bottom: 0; width: 60%; }
    .palette-info { padding: 1.25rem; }
    .palette-name { font-size: 1.1rem; font-weight: 700; margin-bottom: .25rem; display: flex; align-items: center; gap: .5rem; }
    .palette-num { background: #0f6cbf; color: #fff; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; }
    .palette-desc { font-size: .875rem; color: #6a737b; margin-bottom: 1rem; line-height: 1.5; }
    .color-swatches { display: flex; gap: 8px; margin-bottom: 1rem; }
    .swatch { width: 36px; height: 36px; border-radius: 8px; border: 2px solid rgba(0,0,0,.08); position: relative; }
    .swatch-label { font-size: .65rem; color: #6a737b; text-align: center; margin-top: 2px; }
    .swatch-group { display: flex; flex-direction: column; align-items: center; }
    .btn-preview { display: block; width: 100%; padding: .75rem; border: none; border-radius: 8px; font-size: .95rem; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; transition: opacity .2s; }
    .btn-preview:hover { opacity: .85; }
    .footer-note { text-align: center; padding: 2rem 1rem; color: #8f959e; font-size: .85rem; }
    .footer-note a { color: #0f6cbf; text-decoration: none; }
    .current-badge { background: #28a745; color: #fff; font-size: .65rem; padding: 2px 8px; border-radius: 10px; font-weight: 600; }
</style>
</head>
<body>
<div class="header">
    <h1>Preview Warna Background BelajarBI</h1>
    <p>Pilih salah satu palette biru muda di bawah ini. Klik tombol "Lihat Preview" untuk melihat simulasi tampilan website dengan warna tersebut.</p>
</div>
<div class="grid">
<?php foreach ($palettes as $num => $p): ?>
    <div class="palette-card">
        <div class="palette-preview" style="background: <?= $p['bodyBg'] ?>">
            <div class="preview-sidebar" style="background: <?= $p['drawerBg'] ?>">
                <?php for ($i = 0; $i < 6; $i++): ?>
                <div class="dot" style="background: <?= $p['primary'] ?>"></div>
                <?php endfor; ?>
            </div>
            <div class="preview-main">
                <div class="preview-nav" style="background: <?= $p['navBg'] ?>">
                    <div class="logo" style="background: <?= $p['primary'] ?>"></div>
                    <div class="text"></div>
                </div>
                <div class="preview-cards">
                    <?php for ($c = 0; $c < 4; $c++): ?>
                    <div class="preview-card-item" style="background: <?= $p['cardBg'] ?>">
                        <div class="line" style="background: <?= $p['primary'] ?>; width: 50%; opacity:.3"></div>
                        <div class="line" style="background: #dee2e6"></div>
                        <div class="line" style="background: #dee2e6"></div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <div class="palette-info">
            <div class="palette-name">
                <span class="palette-num"><?= $num ?></span>
                <?= htmlspecialchars($p['name']) ?>
                <?php if ($num === 1): ?>
                <span class="current-badge">AKTIF</span>
                <?php endif; ?>
            </div>
            <div class="palette-desc"><?= htmlspecialchars($p['desc']) ?></div>
            <div class="color-swatches">
                <div class="swatch-group">
                    <div class="swatch" style="background: <?= $p['bodyBg'] ?>"></div>
                    <span class="swatch-label">Body</span>
                </div>
                <div class="swatch-group">
                    <div class="swatch" style="background: <?= $p['drawerBg'] ?>"></div>
                    <span class="swatch-label">Sidebar</span>
                </div>
                <div class="swatch-group">
                    <div class="swatch" style="background: <?= $p['cardBg'] ?>"></div>
                    <span class="swatch-label">Card</span>
                </div>
                <div class="swatch-group">
                    <div class="swatch" style="background: <?= $p['primary'] ?>"></div>
                    <span class="swatch-label">Aksen</span>
                </div>
            </div>
            <a href="preview<?= $num ?>.php" class="btn-preview" style="background: <?= $p['primary'] ?>; color: #fff;">
                Lihat Preview &rarr;
            </a>
        </div>
    </div>
<?php endforeach; ?>
</div>
<div class="footer-note">
    Klik tombol di atas untuk melihat simulasi lengkap tiap palette.<br>
    Setelah memilih, sampaikan nomor palette favorit kamu.<br><br>
    <a href="/">&larr; Kembali ke BelajarBI</a>
</div>
</body>
</html>
