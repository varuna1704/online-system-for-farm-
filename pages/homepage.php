<?php
require __DIR__ . '/../includes/bootstrap.php';

$now = (int) date('n');
$month = filter_input(INPUT_GET, 'month', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]) ?: $now;
$all = all_plants();
$indian = array_filter($all, fn($p) => isset($p['i']));

/** Well-known crops to picture first, when it is their month. */
const FAMILIAR = ['chickpea', 'mustard', 'onion', 'sugarcane', 'turmeric', 'cotton', 'rice', 'groundnut', 'marigold', 'watermelon', 'ginger', 'green-gram', 'papaya', 'cucumber', 'sesame', 'soybean', 'finger-millet', 'elephant-foot-yam', 'jute', 'coconut', 'green-chilli', 'pumpkin'];

/** One month: how many crops can be planted, and photos of up to six. */
function month_panel(int $m, bool $shown, array $indian): void
{
    $sow = array_filter($indian, fn($p) => in_array($m, $p['m'] ?? [], true));
    $harvest = array_filter($indian, fn($p) => in_array($m, $p['v'] ?? [], true));
    $first = array_merge(array_keys(PLANTS), FAMILIAR);
    $pick = array_slice(array_values(array_filter($first, fn($s) => isset($sow[$s]))), 0, 6);
    ?>
    <section class="month" data-month="<?= $m ?>"<?= $shown ? '' : ' hidden' ?>>
      <h1><?= MONTHS[$m] ?> has <?= count($sow) ?> crops to plant</h1>
      <ul class="plates" data-count="<?= count($pick) ?>">
<?php foreach ($pick as $slug): $p = $indian[$slug]; ?>
        <li><a href="<?= h(plant_url($slug)) ?>">
          <?= plant_pic($slug, $p, 700, 900, $shown) ?>

          <span class="plate-name"><?= h($p['n']) ?></span>
          <span class="hindi" lang="hi"><?= h($p['h'] ?? '') ?></span>
        </a></li>
<?php endforeach; ?>
      </ul>
      <p class="month-more"><a class="button" href="<?= h(url('plants.php')) ?>?month=<?= $m ?>">See all <?= count($sow) ?></a> <span><?= count($harvest) ?> are being harvested or gathered somewhere in India.</span></p>
    </section>
    <?php
}

page_start('Online Farm');
?>
<main>
  <div class="wrap">
    <form class="big-search" role="search" action="<?= h(url('plants.php')) ?>">
      <label for="q">Find any of <?= number_format(count($all)) ?> plants</label>
      <div><input id="q" type="search" name="q" placeholder="Bajra, okra, आम, saffron" autocomplete="off"><button class="button">Find</button></div>
    </form>
    <nav class="months" aria-label="Choose a month">
<?php foreach (MONTHS as $n => $name): ?>
      <a href="?month=<?= $n ?>" data-month="<?= $n ?>"<?= $n === $month ? ' aria-current="true"' : '' ?><?= $n === $now ? ' class="now"' : '' ?> aria-label="<?= $name . ($n === $now ? ', this month' : '') ?>"><span class="long"><?= substr($name, 0, 3) ?></span><span class="short" aria-hidden="true"><?= $name[0] ?></span></a>
<?php endforeach; ?>
    </nav>
    <div class="month-stage">
<?php foreach (array_keys(MONTHS) as $n) { month_panel($n, $n === $month, $indian); } ?>
    </div>
  </div>

  <section class="wrap home-map" aria-labelledby="map-title">
    <div>
      <h2 id="map-title">What does your state grow?</h2>
      <p class="lead">Choose it to see its staples, and the small local crops you won’t find in many other places.</p>
      <p class="local-names"><?php
        $local = ['raishan', 'browntop-millet', 'sohphlang', 'king-chilli', 'mateera-watermelon', 'fox-nut', 'kokum', 'hull-less-barley', 'spine-gourd', 'pokkali-rice', 'khasi-cherry', 'timur'];
        echo implode(', ', array_map(fn($s) => '<a href="' . h(plant_url($s)) . '">' . h($all[$s]['n']) . '</a>', $local));
      ?>.</p>
    </div>
    <?= state_map() ?>
  </section>

  <section class="wrap home-block" aria-labelledby="kinds-title">
    <h2 id="kinds-title">Look by kind</h2>
    <ul class="kinds">
<?php $counts = array_count_values(array_column($all, 'c')); foreach (KINDS as $k => $label): ?>
      <li><a href="<?= h(kind_url($k)) ?>"><?= h($label) ?> <span><?= $counts[$k] ?? 0 ?></span></a></li>
<?php endforeach; ?>
    </ul>
  </section>

  <section class="field-band">
    <?= photo('field', 'A wide green field under a clear sky, with a single tree', 1600) ?>

    <div class="wrap field-text">
      <h2>And beyond India</h2>
      <p>Andean tubers, African grains, Pacific breadfruit. See what farmers grow in <?= count(regions()) ?> parts of the world.</p>
      <p><a class="button" href="<?= h(url('world.php')) ?>">Look around the world</a></p>
    </div>
  </section>

  <section class="wrap year" aria-labelledby="year-title">
    <div class="year-head">
      <h2 id="year-title">Twelve crops through the year</h2>
      <p class="key"><span><i class="sow"></i>Sow or plant</span><span><i class="harvest"></i>Harvest</span></p>
    </div>
    <div class="year-grid">
      <div class="year-row year-scale" aria-hidden="true"><span></span><span class="scale"><?php foreach (MONTHS as $n => $name) { echo '<b' . ($n === $now ? ' class="now"' : '') . '><span class="long">' . substr($name, 0, 3) . '</span><span class="short">' . $name[0] . '</span></b>'; } ?></span></div>
<?php foreach (PLANTS as $slug => $p): ?>
      <a class="year-row" href="<?= h(plant_url($slug)) ?>">
        <span class="year-name"><?= h($p['name']) ?></span>
        <?= year_track($p) ?>

        <span class="sr"><?= sow_word($p) ?>: <?= h(month_text($p['sow'])) ?>. Harvest: <?= h(month_text($p['harvest'])) ?>.</span>
      </a>
<?php endforeach; ?>
    </div>
  </section>
</main>
<?php page_end();
