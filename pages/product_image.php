<?php
require __DIR__ . '/../includes/bootstrap.php';
require_shop();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2000000000]]);
$found = $id ? row("SELECT image_type, encode(image_data, 'base64') AS data FROM products WHERE product_id = \$1 AND image_data IS NOT NULL", [$id]) : null;
if (!$found) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $found['image_type']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=300');
echo base64_decode($found['data']);
