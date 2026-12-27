<?php
// Single entry point for Vercel and for PHP's built-in server.
// Only pages/, and files in the four public folders, can ever be opened.
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$root = dirname(__DIR__);

if ($path === '/' || $path === '/index.php' || $path === '/pages' || $path === '/pages/') {
    header('Location: /pages/homepage.php', true, 307);
    exit;
}
if ($path === '/sitemap.xml') {
    define('SITE_BASE', '');
    require "$root/pages/sitemap.php";
    exit;
}
if ($path === '/robots.txt') {
    header('Content-Type: text/plain');
    exit("User-agent: *\nDisallow: /pages/admin.php\nDisallow: /pages/checkout.php\nSitemap: https://" . preg_replace('/[^\w.:-]/', '', $_SERVER['HTTP_HOST'] ?? '') . "/sitemap.xml\n");
}
// Addresses from the old website, so existing links still work.
$moved = [
    'Crop.php' => 'plants.php?kind=ce',
    'Fruit.php' => 'plants.php?kind=fr',
    'agroinfo.php' => 'homepage.php',
    'c1.php' => 'plant.php?name=wheat',
    'c2.php' => 'plant.php?name=maize',
    'c3.php' => 'plant.php?name=millet',
    'contact.php' => 'contact_us.php',
    'crop_insights.php' => 'homepage.php',
    'f1.php' => 'plant.php?name=mango',
    'f2.php' => 'plant.php?name=guava',
    'f3.php' => 'plant.php?name=grape',
    'fertilizer_hub.php' => 'fertilizer.php',
    'index.php' => 'homepage.php',
    'products.php' => 'fertilizer.php',
    'regis.php' => 'user_reg.php',
    'select1.php' => 'homepage.php',
    'select_vcf.php' => 'homepage.php',
    'v1ladyfinger.php' => 'plant.php?name=ladyfinger',
    'v2potato.php' => 'plant.php?name=potato',
    'v3califlower.php' => 'plant.php?name=cauliflower',
    'vegetable.php' => 'plants.php?kind=ve',
    'welcome.php' => 'farmer_dashboard.php',
];
if (preg_match('~^/pages/(\w+\.php)$~', $path, $m) && isset($moved[$m[1]])) {
    header('Location: /pages/' . $moved[$m[1]], true, 301);
    exit;
}
if (preg_match('~^/pages/(\w+\.php)$~', $path, $m) && is_file("$root/pages/$m[1]")) {
    define('SITE_BASE', '');
    require "$root/pages/$m[1]";
    exit;
}
if (PHP_SAPI === 'cli-server' && preg_match('~^/(css|js|fonts|images)/(?!.*\.\.)[\w ./()-]+$~', $path) && is_file($root . $path)) {
    return false; // let the built-in server send the file
}
define('SITE_BASE', '');
require "$root/includes/bootstrap.php";
http_response_code(404);
page_start('Page not found');
echo '<main class="wrap narrow message-page"><h1>There’s nothing at this address</h1><p>Check the link, or start from the homepage.</p><p><a class="button" href="' . h(url('homepage.php')) . '">Go to the homepage</a></p></main>';
page_end();
