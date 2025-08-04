<?php
$baseUrl = 'https://드림빌드성수.com';
$dir = __DIR__; // 루트 폴더
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$urls = [];

foreach ($files as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    $ext = pathinfo($path, PATHINFO_EXTENSION);
    if (in_array($ext, ['html', 'php'])) {
        $relPath = str_replace($dir, '', $path);
        $relPath = str_replace('\\', '/', $relPath);
        if (strpos($relPath, '/index.php') !== false) continue; // index 제외
        $url = $baseUrl . $relPath;
        $urls[] = $url;
    }
}

// XML 출력
header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

echo '<url><loc>' . $baseUrl . '/</loc><changefreq>daily</changefreq><priority>1.0</priority></url>' . "\n";

foreach ($urls as $url) {
    echo '<url><loc>' . htmlspecialchars($url) . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>' . "\n";
}

echo '</urlset>';
?>
