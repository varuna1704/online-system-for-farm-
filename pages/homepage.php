<?php
require __DIR__ . '/../includes/bootstrap.php';

$now = (int) date('n');
$month = filter_input(INPUT_GET, 'month', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]) ?: $now;
$all = all_plants();
$indian = array_filter($all, fn($p) => isset($p['i']));

/** Well-known crops to picture first, when it is their month. */
const FAMILIAR = ['chickpea', 'mustard', 'onion', 'sugarcane', 'turmeric', 'cotton', 'rice', 'groundnut', 'marigold', 'watermelon', 'ginger', 'green-gram', 'papaya', 'cucumber', 'sesame', 'soybean', 'finger-millet', 'elephant-foot-yam', 'jute', 'coconut', 'green-chilli', 'pumpkin'];

/** Up to six crops to picture for a month. */
function month_pick(array $sow): array
{
    $first = array_merge(array_keys(PLANTS), FAMILIAR);
    return array_slice(array_values(array_filter($first, fn($s) => isset($sow[$s]))), 0, 6);
}

$sowing = $reaping = [];
foreach (array_keys(MONTHS) as $m) {
    $sowing[$m] = array_filter($indian, fn($p) => in_array($m, $p['m'] ?? [], true));
    $reaping[$m] = count(array_filter($indian, fn($p) => in_array($m, $p['v'] ?? [], true)));
}

page_start('Online Farm');
?>
<main class="home">
  <section class="hero">
    <div class="wrap hero-text">
<?php foreach (MONTHS as $m => $name): ?>
      <div data-panel="<?= $m ?>"<?= $m === $month ? '' : ' hidden' ?>>
        <h1><?= $name ?></h1>
        <p class="lead"><?= count($sowing[$m]) ?> crops to plant in India, and <?= $reaping[$m] ?> to harvest or gather.</p>
        <p class="hero-turn"><a class="round" href="?month=<?= $m === 1 ? 12 : $m - 1 ?>" data-month="<?= $m === 1 ? 12 : $m - 1 ?>" aria-label="Previous month: <?= MONTHS[$m === 1 ? 12 : $m - 1] ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></a>
          <a class="round" href="?month=<?= $m % 12 + 1 ?>" data-month="<?= $m % 12 + 1 ?>" aria-label="Next month: <?= MONTHS[$m % 12 + 1] ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></a>
          <a class="button" href="<?= h(url('plants.php')) ?>?month=<?= $m ?>">See what to plant</a></p>
      </div>
<?php endforeach; ?>
      <form class="hero-search" role="search" action="<?= h(url('plants.php')) ?>">
        <label for="q">Or find any of <?= number_format(count($all)) ?> plants</label>
        <div><input id="q" type="search" name="q" placeholder="Bajra, okra, आम, saffron" autocomplete="off"><button aria-label="Find"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></button></div>
      </form>
      <p class="key"><span><i class="sow"></i>Plant</span><span><i class="harvest"></i>Harvest</span></p>
    </div>
    <?= year_wheel($month) ?>

  </section>

  <section class="now" aria-label="Crops to plant">
<?php foreach (MONTHS as $m => $name): $pick = month_pick($sowing[$m]); ?>
    <div data-panel="<?= $m ?>"<?= $m === $month ? '' : ' hidden' ?>>
      <h2 class="wrap">Plant these in <?= $name ?></h2>
      <ul class="plates" data-count="<?= count($pick) ?>">
<?php foreach ($pick as $slug): $p = $indian[$slug]; ?>
        <li><a href="<?= h(plant_url($slug)) ?>">
          <?= plant_pic($slug, $p, 700, 1000) ?>

          <span class="plate-name"><?= h($p['n']) ?></span>
          <span class="hindi" lang="hi"><?= h($p['h'] ?? '') ?></span>
        </a></li>
<?php endforeach; ?>
      </ul>
    </div>
<?php endforeach; ?>
  </section>

  <section class="night" aria-labelledby="map-title">
    <div class="wrap home-map">
      <div>
        <h2 id="map-title">What does your state grow?</h2>
        <p class="lead">Choose it to see its staples, and the small local crops you won’t find in many other places.</p>
        <p class="local-names"><?php
          $local = ['raishan', 'browntop-millet', 'sohphlang', 'king-chilli', 'mateera-watermelon', 'fox-nut', 'kokum', 'hull-less-barley', 'spine-gourd', 'pokkali-rice', 'khasi-cherry', 'timur'];
          echo implode(', ', array_map(fn($s) => '<a href="' . h(plant_url($s)) . '">' . h($all[$s]['n']) . '</a>', $local));
        ?>.</p>
      </div>
      <?= state_map() ?>
    </div>
  </section>

  <section class="wrap home-kinds" aria-labelledby="kinds-title">
    <h2 id="kinds-title">Everything that grows from soil</h2>
    <ul class="flow">
<?php $counts = array_count_values(array_column($all, 'c')); foreach (KINDS as $k => $label): ?>
      <li><a href="<?= h(kind_url($k)) ?>"><?= h($label) ?></a><span><?= $counts[$k] ?? 0 ?></span></li>
<?php endforeach; ?>
    </ul>
  </section>

  <section class="field-band">
    <?= photo('field', 'A wide green field under a clear sky, with a single tree', 1800) ?>

    <div class="wrap field-text">
      <h2>And beyond India</h2>
      <p>Andean tubers, African grains, Pacific breadfruit. See what farmers grow in <?= count(regions()) ?> parts of the world.</p>
      <p><a class="button pale" href="<?= h(url('world.php')) ?>">Look around the world</a></p>
    </div>
  </section>
</main>
<?php page_end();
