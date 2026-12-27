<?php
// Search suggestions for the box in the header: the eight best matches, as JSON.
require __DIR__ . '/../includes/bootstrap.php';

$q = is_string($_GET['q'] ?? null) ? mb_substr(trim(mb_scrub($_GET['q'], 'UTF-8')), 0, 60) : '';
$found = $q === '' ? [] : search_plants($q, all_plants());
$list = [];
foreach (array_slice($found, 0, 8, true) as $slug => $p) {
    $list[] = ['url' => plant_url((string) $slug), 'name' => $p['n'], 'hindi' => $p['h'] ?? '', 'kind' => KINDS[$p['c']]];
}
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=300, s-maxage=86400');
echo json_encode(['total' => count($found), 'plants' => $list], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
