<?php
// Optional: saves the Unsplash photos into images/photos so the site hosts them itself.
//   php scripts/download_photos.php
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../includes/content.php';
$folder = dirname(__DIR__) . '/images/photos';
is_dir($folder) || mkdir($folder, 0755, true);
foreach (PHOTOS as $slug => $photo) {
    $data = @file_get_contents('https://images.unsplash.com/' . $photo['id'] . '?fm=jpg&q=78&w=1600');
    if ($data === false || @getimagesizefromstring($data) === false) {
        echo "$slug: could not download, the site will keep loading it from Unsplash\n";
        continue;
    }
    file_put_contents("$folder/$slug.jpg", $data);
    echo "$slug: saved\n";
}
