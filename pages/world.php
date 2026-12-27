<?php
require __DIR__ . '/../includes/bootstrap.php';

$slug = is_string($_GET['region'] ?? null) ? $_GET['region'] : '';
$regions = regions();
$all = all_plants();
if (!isset($regions[$slug])) {
    page_start('Around the world', 'world.php', 'What farmers grow in each part of the world, from Andean tubers to Pacific breadfruit.');
    ?>
<main class="wrap">
  <header class="page-head"><h1>What the world grows</h1><p class="lead">Choose a region for its staple and special crops, or search all <?= number_format(count($all)) ?> plants.</p></header>
  <ul class="region-list">
<?php foreach ($regions as $r): ?>
    <li><a href="<?= h(region_url($r['slug'])) ?>"><div><h2><?= h($r['n']) ?></h2><p><?= h(ucfirst(word_list(array_map(fn($s) => mb_strtolower($all[$s]['n']), array_slice($r['p'], 0, 5))))) ?></p></div><div class="region-pics"><?php foreach (array_slice($r['p'], 0, 4) as $s) { echo plant_pic($s, $all[$s], 300, 380); } ?></div></a></li>
<?php endforeach; ?>
  </ul>
  <h2 class="spaced">By climate</h2>
  <ul class="flow"><?php foreach (CLIMATES as $key => $label): ?><li><a href="<?= h(url('plants.php')) ?>?climate=<?= $key ?>"><?= h($label) ?></a><span><?= number_format(count(array_filter($all, fn($p) => in_array($key, $p['e']['z'] ?? [], true)))) ?></span></li><?php endforeach; ?></ul>
</main>
    <?php
    page_end();
    exit;
}
$r = $regions[$slug];
page_start($r['n'], 'world.php', 'Staple and special crops of ' . $r['n'] . '.');
?>
<main class="wrap">
  <header class="page-head"><h1><?= h($r['n']) ?></h1><p class="lead">Staples and specialities of the region.</p></header>
  <ul class="cards"><?php foreach ($r['p'] as $s) { echo plant_card($s, $all[$s]); } ?></ul>
  <p class="next">Other regions: <?= implode(', ', array_map(fn($x) => '<a href="' . h(region_url($x['slug'])) . '">' . h($x['n']) . '</a>', array_filter($regions, fn($x) => $x['slug'] !== $slug))) ?></p>
</main>
<?php page_end();
