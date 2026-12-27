<?php
header('Location: plants.php?' . http_build_query(['q' => is_string($_GET['q'] ?? null) ? $_GET['q'] : '']), true, 301);
