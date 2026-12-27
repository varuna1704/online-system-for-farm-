<?php
require __DIR__ . '/../includes/bootstrap.php';
$host = preg_match('/^[\w.:-]+$/', $_SERVER['HTTP_HOST'] ?? '') ? $_SERVER['HTTP_HOST'] : 'localhost';
$root = (is_https() ? 'https://' : 'http://') . $host;
$links = array_merge(
    [url('homepage.php'), url('plants.php'), url('state.php'), url('world.php'), url('about_us.php'), url('contact_us.php')],
    array_map('state_url', array_keys(STATES)), array_map('region_url', array_keys(regions())), array_map('kind_url', array_keys(KINDS)),
    array_map(fn($s) => plant_url((string) $s), array_keys(all_plants()))
);
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($links as $l) {
    echo '<url><loc>', h($root . $l), '</loc></url>';
}
echo '</urlset>';
