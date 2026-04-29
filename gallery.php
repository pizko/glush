<?php
declare(strict_types=1);

$dir = __DIR__ . '/photo';
$webDir = 'photo/';
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$images = [];

if (is_dir($dir)) {
    foreach (scandir($dir) ?: [] as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (is_file($dir . '/' . $file) && in_array($ext, $allowed, true)) {
            $images[] = ['src' => $webDir . rawurlencode($file), 'mtime' => filemtime($dir . '/' . $file) ?: 0];
        }
    }
}
usort($images, static fn($a, $b) => $b['mtime'] <=> $a['mtime']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Галерея работ | Ремонт глушителей в Москве</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header"><nav class="navbar navbar-expand-lg navbar-dark container py-3"><a class="navbar-brand d-flex align-items-center gap-2" href="./"><span class="brand-mark">GR</span><span>Glush Repair</span></a><div class="ms-auto"><a class="btn btn-accent btn-sm" href="./#contacts">Записаться</a></div></nav></header>
  <main><section><div class="container"><div class="section-kicker">Галерея</div><h1 class="display-5 fw-bold mb-5">Фото работ по выхлопным системам</h1><div class="gallery-grid">
  <?php foreach ($images as $image): ?>
    <a href="<?= htmlspecialchars($image['src'], ENT_QUOTES) ?>" target="_blank"><img src="<?= htmlspecialchars($image['src'], ENT_QUOTES) ?>" alt="Ремонт выхлопной системы" loading="lazy"></a>
  <?php endforeach; ?>
  </div></div></section></main>
  <footer><div class="container"><div class="footer-grid"><div><div class="footer-title">Glush Repair</div><p>© 2026. Ремонт глушителей в Москве.</p></div><div><div class="footer-title">Адрес</div><p>Москва, Мосрентген, Институтский пр., 6, стр. 1</p></div><div><div class="footer-title">Телефон</div><p><a href="tel:+79671888890">+7 (967) 188-88-90</a></p></div></div></div></footer>
</body>
</html>
