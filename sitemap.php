<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=UTF-8');
$base = 'https://glush-repair.ru/';
$urls = ['' => 'daily', 'gallery' => 'weekly'];

foreach (glob(__DIR__ . '/*.html') ?: [] as $file) {
    $name = basename($file, '.html');
    if ($name !== 'index' && $name !== 'gallery') {
        $urls[$name] = 'monthly';
    }
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $path => $freq) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($base . $path, ENT_XML1) . "</loc>\n";
    echo "    <changefreq>{$freq}</changefreq>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
