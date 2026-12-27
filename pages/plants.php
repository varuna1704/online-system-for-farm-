<?php
require __DIR__ . '/../includes/bootstrap.php';

$get = fn(string $k): string => is_string($_GET[$k] ?? null) ? mb_substr(trim(mb_scrub($_GET[$k], 'UTF-8')), 0, 60) : '';
$q = $get('q');
$kind = isset(KINDS[$get('kind')]) ? $get('kind') : '';
$state = isset(STATES[$get('state')]) ? $get('state') : '';
$climate = isset(CLIMATES[$get('climate')]) ? $get('climate') : '';
$month = (int) $get('month');
$month = $month >= 1 && $month <= 12 ? $month : 0;

$all = all_plants();
$found = array_filter($all, fn(array $p): bool => ($kind === '' || $p['c'] === $kind)
    && ($state === '' || grows_in($p, $state))
    && ($month === 0 || in_array($month, $p['m'] ?? [], true))
    && ($climate === '' || in_array($climate, $p['e']['z'] ?? [], true)));
$found = $q !== '' ? search_plants($q, $found) : sort_by_name($found);

$total = count($found);
$per = 48;
$pages = max(1, (int) ceil($total / $per));
$page = min(max(1, (int) $get('page')), $pages);
$shown = array_slice($found, ($page - 1) * $per, $per, true);
$link = fn(int $n): string => '?' . http_build_query(array_filter(['q' => $q, 'kind' => $kind, 'state' => $state, 'month' => $month, 'climate' => $climate, 'page' => $n > 1 ? $n : 0]));

$products = [];
if ($q !== '' && shop_ready()) {
    try {
        $products = rows('SELECT product_id, product_name, product_price FROM products WHERE active AND strpos(lower(product_name || \' \' || description), lower($1)) > 0 ORDER BY product_name LIMIT 5', [$q]);
    } catch (RuntimeException $e) {
        error_log((string) $e);
    }
}

$title = $q !== '' ? "Results for “{$q}”" : ($kind ? KINDS[$kind] : 'All plants');
if ($month && $q === '') {
    $title = ($kind ? KINDS[$kind] : 'Crops') . ' to plant in ' . MONTHS[$month];
}
page_start($title, 'plants.php', "$title: when to sow, where they grow, and the soil, rain and warmth they need.");
$select = function (string $name, string $label, string $any, array $options, string|int $now): string {
    $html = '<label><span>' . h($label) . '</span><select name="' . $name . '"><option value="">' . h($any) . '</option>';
    foreach ($options as $value => $text) {
        $html .= '<option value="' . h($value) . '"' . ((string) $value === (string) $now ? ' selected' : '') . '>' . h($text) . '</option>';
    }
    return $html . '</select></label>';
};
$states = STATES;
asort($states);
?>
<main class="wrap">
  <header class="page-head slim">
    <h1><?= h($title) ?></h1>
  </header>
  <form class="finder" role="search" data-auto>
    <label class="grow"><span>Name</span><input type="search" name="q" value="<?= h($q) ?>" placeholder="Bajra, okra, आम, Mangifera" autocomplete="off"></label>
    <?= $select('kind', 'Kind', 'Every kind', KINDS, $kind) ?>
    <?= $select('state', 'Indian state', 'Anywhere', $states, $state) ?>
    <?= $select('month', 'Planted in', 'Any month', MONTHS, $month ?: '') ?>
    <?= $select('climate', 'Climate', 'Any climate', CLIMATES, $climate) ?>
    <button class="button">Find plants</button>
  </form>
  <p class="count" role="status"><?= number_format($total) ?> <?= $total === 1 ? 'plant' : 'plants' ?><?php if ($q . $kind . $state . $climate !== '' || $month): ?>. <a href="<?= h(url('plants.php')) ?>">Clear all</a><?php endif; ?></p>
<?php if ($products): ?>
  <p class="shop-hits">In the shop: <?= implode(', ', array_map(fn($x) => '<a href="' . h(url('fertilizer.php')) . '#product-' . (int) $x['product_id'] . '">' . h($x['product_name']) . '</a>', $products)) ?></p>
<?php endif; ?>
<?php if (!$total): $near = $q !== '' ? nearest_name($q) : null; ?>
  <p class="lead">Nothing matches<?= $q !== '' ? ' “' . h($q) . '”' : ' those choices' ?>.<?php if ($near): ?> Did you mean <a href="?q=<?= h(rawurlencode($near)) ?>"><?= h($near) ?></a>?<?php else: ?> Remove a filter to see more.<?php endif; ?></p>
<?php else: ?>
  <ul class="cards">
<?php foreach ($shown as $slug => $p) { echo plant_card((string) $slug, $p), "\n"; } ?>
  </ul>
<?php endif; ?>
<?php if ($pages > 1): ?>
  <nav class="pager" aria-label="Pages">
    <?php if ($page > 1): ?><a class="button small" rel="prev" href="<?= h($link($page - 1)) ?>">Previous</a><?php endif; ?>
    <span>Page <?= $page ?> of <?= $pages ?></span>
    <?php if ($page < $pages): ?><a class="button small" rel="next" href="<?= h($link($page + 1)) ?>">Next</a><?php endif; ?>
  </nav>
<?php endif; ?>
</main>
<?php page_end();
