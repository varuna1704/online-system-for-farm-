<?php
require __DIR__ . '/../includes/bootstrap.php';

$slug = is_string($_GET['name'] ?? null) ? $_GET['name'] : '';
$all = all_plants();
if (!isset($all[$slug])) {
    http_response_code(404);
    page_start('Plant not found');
    echo '<main class="wrap narrow message-page"><h1>We don’t have that plant</h1><p>Search by its English, Hindi or scientific name.</p><p><a class="button" href="' . h(url('plants.php')) . '">Search all plants</a></p></main>';
    page_end();
    exit;
}
$p = $all[$slug];
$guide = PLANTS[$slug] ?? null;
$summary = $guide['summary'] ?? $p['o'] ?? '';
$conditions = array_diff_key(conditions($p), ['Temperature' => 1, 'Rain in a year' => 1, 'Soil pH' => 1]);
$scales = scales($p);
$regions = regions();
$everywhere = ($p['i'][0] ?? '') === 'ALL';
$has_year = !empty($p['m']) || !empty($p['v']);
$year = ['sow' => $p['m'] ?? [], 'harvest' => $p['v'] ?? []];
$all_year = count($year['harvest']) === 12;

// Neighbours: the same kind, sharing the most states or climates.
$near = [];
foreach ($all as $s => $x) {
    if ($s === $slug || $x['c'] !== $p['c'] || isset($x['x']) !== isset($p['x'])) {
        continue;
    }
    $near[$s] = count(array_intersect($p['i'] ?? [], $x['i'] ?? [])) * 2 + count(array_intersect($p['g'] ?? [], $x['g'] ?? [])) * 3
        + count(array_intersect($p['e']['z'] ?? [], $x['e']['z'] ?? [])) + (explode(' ', $p['s'])[0] === explode(' ', $x['s'])[0] ? 4 : 0);
}
arsort($near);
$near = array_slice($near, 0, 6, true);

page_start($p['n'], 'plants.php', $summary !== '' ? $p['n'] . ': ' . $summary : 'How and where ' . $p['n'] . ' grows: temperature, rain and soil.');
?>
<main class="plant">
  <div class="plant-photo"><?= plant_pic($slug, $p, 720, 960, true) ?><p class="credit" data-credit hidden></p></div>
  <article>
    <header>
      <h1<?= $p['n'] === $p['s'] ? ' class="sci"' : '' ?>><?= h($p['n']) ?></h1>
<?php if (isset($p['h'])): ?>      <p class="hindi" lang="hi"><?= h($p['h']) ?></p><?php endif; ?>

<?php if ($p['n'] !== $p['s']): ?>      <p class="sci"><?= h($p['s']) ?></p><?php endif; ?>

      <p class="lead"><?= h($summary) ?></p>
    </header>

<?php if ($has_year): ?>
    <div class="plant-year">
      <?= year_dial($year['sow'], $year['harvest']) ?>

      <dl>
<?php if ($year['sow']): ?>        <div><dt><i class="sow"></i><?= lib_sow_word($p) ?></dt><dd><?= count($year['sow']) === 12 ? 'Any month' : h(month_text($year['sow'])) ?><?php if (!empty($guide['sow_note'])): ?><small><?= h($guide['sow_note']) ?></small><?php endif; ?></dd></div><?php endif; ?>

<?php if ($year['harvest']): ?>        <div><dt><i class="harvest"></i><?= ($p['y'] ?? '') === 'w' ? 'Gather' : 'Harvest' ?></dt><dd><?= $all_year ? 'All year' : h(month_text($year['harvest'])) ?></dd></div><?php endif; ?>

      </dl>
    </div>
<?php endif; ?>
<?php if ($guide): ?>
    <dl class="facts">
<?php foreach ($guide['facts'] as $label => $value): ?>
      <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
<?php endforeach; ?>
    </dl>
<?php foreach ($guide['sections'] as $title => $paras): ?>
    <section class="guide">
      <h2><?= h($title) ?></h2>
      <div><?php if ($title === 'Varieties' && count($paras) > 1): ?><ul><?php foreach ($paras as $t) { echo '<li>' . h($t) . '</li>'; } ?></ul><?php else: foreach ($paras as $t) { echo '<p>' . h($t) . '</p>'; } endif; ?></div>
    </section>
<?php endforeach; ?>
<?php endif; ?>
<?php if ($conditions || $scales): ?>
    <section class="guide">
      <h2>What it needs to grow</h2>
      <?= $scales ?>

      <dl class="facts tight"><?php foreach ($conditions as $label => $text): ?><div><dt><?= h($label) ?></dt><dd><?= h($text) ?></dd></div><?php endforeach; ?></dl>
      <p class="source">Worldwide figures from FAO’s ECOCROP database.<?= $guide ? ' They can differ from the local advice above.' : '' ?></p>
    </section>
<?php endif; ?>
<?php if (!$guide && isset($p['y'])): [$how, $steps] = STARTS[$p['y']]; ?>
    <section class="guide">
      <h2><?= $p['y'] === 'w' ? 'Gathering it' : 'Starting it' ?></h2>
      <p><?= h($how) ?>.</p>
      <ol class="steps"><?php foreach ($steps as $t) { echo '<li>' . h($t) . '</li>'; } ?></ol>
    </section>
<?php endif; ?>
<?php if (isset($p['i'])): ?>
    <section class="guide">
      <h2>Where it grows in India</h2>
      <?= state_map('', $everywhere ? array_keys(STATES) : $p['i']) ?>

      <p class="places"><?php if ($everywhere): ?>Across India. <a href="<?= h(url('state.php')) ?>">Choose a state</a> to see what else grows there.<?php else: echo implode(' ', array_map(fn($c) => '<a href="' . h(state_url($c)) . '">' . h(STATES[$c]) . '</a>', $p['i'])); endif; ?></p>
    </section>
<?php endif; ?>
<?php if (!empty($p['g'])): ?>
    <section class="guide">
      <h2><?= isset($p['i']) ? 'Around the world' : 'Where it grows' ?></h2>
      <p class="places"><?= implode(' ', array_map(fn($g) => '<a href="' . h(region_url($g)) . '">' . h($regions[$g]['n']) . '</a>', $p['g'])) ?></p>
    </section>
<?php elseif (!empty($p['e']['z'])): ?>
    <section class="guide">
      <h2>Climates it suits</h2>
      <p class="places"><?= implode(' ', array_map(fn($z) => '<a href="' . h(url('plants.php')) . '?climate=' . $z . '">' . h(CLIMATES[$z]) . '</a>', $p['e']['z'])) ?></p>
    </section>
<?php endif; ?>
<?php if (!empty($p['w'])): ?>
    <section class="guide" data-wiki-text="<?= h($p['w']) ?>" hidden><h2>More about it</h2><p></p><p class="source"></p></section>
<?php endif; ?>
<?php if (!empty($p['a'])): ?>
    <section class="guide"><h2>Also called</h2><p><?= h(implode(', ', $p['a'])) ?></p></section>
<?php endif; ?>
    <p class="advice"><?= $p['c'] === 'he' ? 'We describe how plants grow, not how to treat illness. Ask a doctor before using any plant as medicine.' : ($guide ? 'Doses here are general. Test your soil first, and follow the product label for any seed treatment.' : 'Months are general for India. Ask your local Krishi Vigyan Kendra about varieties and dates for your district.') ?></p>
  </article>
</main>
<?php if ($near): ?>
<section class="wrap neighbours">
  <h2>More <?= h(mb_strtolower(KINDS[$p['c']])) ?></h2>
  <ul class="cards six"><?php foreach (array_keys($near) as $s) { echo plant_card((string) $s, $all[$s]); } ?></ul>
</section>
<?php endif; ?>
<?php page_end();
