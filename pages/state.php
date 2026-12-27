<?php
require __DIR__ . '/../includes/bootstrap.php';

$code = is_string($_GET['code'] ?? null) ? $_GET['code'] : '';
$all = all_plants();
if (!isset(STATES[$code])) {
    page_start('India by state', 'state.php', 'Choose a state to see what its farms and villages grow, with local crops found in few other places.');
    $indian = array_filter($all, fn($p) => isset($p['i']));
    ?>
<main class="night map-page">
  <div class="wrap map-row">
    <div>
      <h1>What does your state grow?</h1>
      <p class="lead"><?= count($indian) ?> crops across 28 states and 8 union territories, from national staples to plants known in a handful of villages.</p>
      <ul class="state-names"><?php foreach (STATES as $c => $name): ?><li><a href="<?= h(state_url($c)) ?>" data-state="<?= $c ?>"><?= h($name) ?></a></li><?php endforeach; ?></ul>
    </div>
    <?= state_map() ?>
  </div>
</main>
    <?php
    page_end();
    exit;
}

$here = array_filter($all, fn($p) => grows_in($p, $code));
$local = sort_by_name(array_filter($here, 'is_local'));
uasort($local, fn($a, $b) => count($a['i']) <=> count($b['i']));
$month = (int) date('n');
$now = array_filter($here, fn($p) => in_array($month, $p['m'] ?? [], true));
$name = STATES[$code];
page_start($name, 'state.php', "What farms and villages in $name grow, and when they sow it.");
?>
<main class="wrap">
  <header class="page-head state-head">
    <div>
      <h1><?= h($name) ?></h1>
      <p class="lead"><?= count($here) ?> crops in our library grow here. <?php if ($now): ?><a href="<?= h(url('plants.php')) ?>?state=<?= $code ?>&amp;month=<?= $month ?>"><?= count($now) ?> can be planted in <?= MONTHS[$month] ?></a>.<?php endif; ?></p>
    </div>
    <?= state_map($code) ?>
  </header>
<?php if ($local): ?>
  <section>
    <h2>Found in few other places</h2>
    <p class="under">Local and village crops, grown or gathered in four states or fewer.</p>
    <ul class="cards"><?php foreach ($local as $slug => $p) { echo plant_card((string) $slug, $p); } ?></ul>
  </section>
<?php endif; ?>
  <section class="by-kind">
    <h2>Everything else, by kind</h2>
<?php foreach (KINDS as $k => $label): $group = sort_by_name(array_filter($here, fn($p) => $p['c'] === $k && !is_local($p))); if (!$group) { continue; } ?>
    <div class="kind-row"><h3><a href="<?= h(url('plants.php')) ?>?kind=<?= $k ?>&amp;state=<?= $code ?>"><?= h($label) ?></a></h3>
      <ul><?php foreach ($group as $slug => $p): ?><li><a href="<?= h(plant_url((string) $slug)) ?>"><?= h($p['n']) ?></a></li><?php endforeach; ?></ul></div>
<?php endforeach; ?>
  </section>
  <p class="advice">These are the main known growing areas. A crop missing here may still be grown in some villages.</p>
</main>
<?php page_end();
