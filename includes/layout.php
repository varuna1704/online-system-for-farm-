<?php
declare(strict_types=1);

// Page frame, photos and the sowing calendar.

function page_start(string $title, string $current = '', string $description = ''): void
{
    ob_start();
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://images.unsplash.com https://thumb.wikimedia.org https://upload.wikimedia.org; connect-src 'self' https://en.wikipedia.org; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    if (!shop_ready() && http_response_code() === 200) {
        // Every visitor sees the same pages, so Vercel can keep copies close to them.
        header('Cache-Control: public, max-age=0, s-maxage=3600, stale-while-revalidate=86400');
    }

    $user = user();
    $in_cart = $user ? (int) row('SELECT COALESCE(SUM(quantity), 0) AS n FROM cart_items WHERE user_id = $1', [$user['user_id']])['n'] : 0;
    $flash = flash();
    $link = function (string $page, string $label) use ($current): string {
        return '<a href="' . h(url($page)) . '"' . ($page === $current ? ' aria-current="page"' : '') . '>' . h($label) . '</a>';
    };
    $description = $description ?: 'A free library of over 2,000 farm plants: when to sow, where they grow in India and the world, and the soil, rain and warmth they need.';
    ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title === 'Online Farm' ? $title : "$title | Online Farm") ?></title>
<meta name="description" content="<?= h($description) ?>">
<meta property="og:title" content="<?= h($title) ?>">
<meta property="og:description" content="<?= h($description) ?>">
<meta name="theme-color" content="#fbfcf8">
<link rel="icon" href="<?= h(asset('images/icon.svg')) ?>" type="image/svg+xml">
<link rel="preload" href="<?= h(asset('fonts/gupter-latin-400-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= h(asset('css/site.css')) ?>">
<script src="<?= h(asset('js/site.js')) ?>" defer></script>
</head>
<body>
<a class="skip" href="#content">Skip to content</a>
<header class="site-head">
  <div class="wrap site-head-row">
    <a class="brand" href="<?= h(url('homepage.php')) ?>"><img src="<?= h(asset('images/icon.svg')) ?>" alt="" width="28" height="28">Online Farm</a>
    <button class="menu-button" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <div class="menu" id="menu">
      <nav aria-label="Main">
        <?= $link('plants.php', 'All plants') ?>

        <?= $link('state.php', 'India by state') ?>

        <?= $link('world.php', 'World') ?>

        <?= shop_ready() ? $link('fertilizer.php', 'Fertilizer shop') : '' ?>

        <?= $link('contact_us.php', 'Contact') ?>

      </nav>
      <div class="menu-tools">
        <a class="search-open" href="<?= h(url('plants.php')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>Search</a>
<?php if (shop_ready()): ?>
        <?= $user
            ? $link('farmer_dashboard.php', 'My account') . "\n        " . $link('cart_fert.php', 'Cart' . ($in_cart ? " ($in_cart)" : ''))
            : $link('user_login.php', 'Sign in') ?>

<?php endif; ?>
      </div>
    </div>
  </div>
</header>
<?php if ($flash): ?>
<div class="flash" role="status"><div class="wrap"><?= h($flash) ?></div></div>
<?php endif; ?>
<div id="content" tabindex="-1"></div>
    <?php
}

function page_end(): void
{
    ?>
<dialog class="search-box" aria-label="Search plants">
  <form class="wrap" action="<?= h(url('plants.php')) ?>" data-suggest="<?= h(url('suggest.php')) ?>">
    <div><input type="search" name="q" aria-label="Plant name" placeholder="Name a plant" autocomplete="off"><button class="link" type="button" data-close>Close</button></div>
    <p class="search-note" role="status">In English, Hindi or Latin: bajra, bhindi, आम, Mangifera.</p>
    <ul class="search-list"></ul>
  </form>
</dialog>
<footer class="site-foot">
  <div class="wrap site-foot-row">
    <div>
      <p class="brand">Online Farm</p>
      <p>A free library of the plants people farm, in India and around the world.</p>
    </div>
    <nav aria-label="Footer">
      <a href="<?= h(url('about_us.php')) ?>">About us</a>
      <a href="<?= h(url('help.php')) ?>">Help</a>
      <a href="<?= h(url('contact_us.php')) ?>">Contact</a>
      <a href="<?= h(url('about_us.php')) ?>#photos">Sources and photos</a>
    </nav>
    <p class="note">Sowing months are general windows for India. Your local Krishi Vigyan Kendra can confirm dates and doses for your district.</p>
  </div>
</footer>
</body>
</html>
    <?php
    ob_end_flush();
}

/* ---------- photos ---------- */

/**
 * Uses images/photos/<slug>.jpg once it has been downloaded
 * (php scripts/download_photos.php), otherwise loads the photo from Unsplash.
 */
function photo_src(string $slug, int $width, ?int $height = null): string
{
    if (is_file(dirname(__DIR__) . "/images/photos/$slug.jpg")) {
        return asset("images/photos/$slug.jpg");
    }
    return 'https://images.unsplash.com/' . PHOTOS[$slug]['id'] . "?auto=format&q=72&w=$width" . ($height ? "&h=$height&fit=crop" : '');
}

function photo(string $slug, string $alt, int $width = 800, ?int $height = null, bool $eager = false): string
{
    $src = photo_src($slug, $width, $height);
    $big = photo_src($slug, $width * 2, $height ? $height * 2 : null);
    $srcset = $src === $big ? '' : ' srcset="' . h($src) . ' 1x, ' . h($big) . ' 2x"';
    return '<img src="' . h($src) . '"' . $srcset . ' alt="' . h($alt) . '"' . ($eager ? '' : ' loading="lazy"') . ' decoding="async">';
}

function plant_url(string $slug): string
{
    return url('plant.php') . '?name=' . $slug;
}

/* ---------- calendar ---------- */

const MONTHS = [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

/** Consecutive runs of months. With $wrap, December joins on to January. */
function month_runs(array $months, bool $wrap = false): array
{
    sort($months);
    $runs = [];
    foreach ($months as $m) {
        $last = count($runs) - 1;
        if ($last >= 0 && $runs[$last][1] === $m - 1) {
            $runs[$last][1] = $m;
        } else {
            $runs[] = [$m, $m];
        }
    }
    if ($wrap && count($runs) > 1 && $runs[0][0] === 1 && $runs[count($runs) - 1][1] === 12) {
        $tail = array_pop($runs);
        $runs[0][0] = $tail[0];
    }
    return $runs;
}

/** [11, 12, 1] becomes "November to January". */
function month_text(array $months): string
{
    $parts = [];
    foreach (month_runs($months, true) as [$from, $to]) {
        $parts[] = $from === $to ? MONTHS[$from] : MONTHS[$from] . ' to ' . MONTHS[$to];
    }
    return implode(', ', $parts);
}

/** Sow and harvest bars on a 12-column track. */
function year_track(array $plant): string
{
    $html = '';
    foreach (['sow', 'harvest'] as $kind) {
        foreach (month_runs($plant[$kind]) as [$from, $to]) {
            $html .= '<i class="' . $kind . '" style="grid-column:' . $from . '/' . ($to + 1) . '"></i>';
        }
    }
    return '<span class="track" aria-hidden="true">' . $html . '</span>';
}

function plants_for(int $month, string $kind): array
{
    return array_filter(PLANTS, fn(array $p): bool => in_array($month, $p[$kind], true));
}

function word_list(array $words): string
{
    $words = array_values($words);
    $last = array_pop($words);
    return $words ? implode(', ', $words) . ' and ' . $last : (string) $last;
}

/** Fruit is planted, everything else is sown. */
function sow_word(array $plant): string
{
    return $plant['group'] === 'fruit' || $plant['name'] === 'Potato' ? 'Plant' : 'Sow';
}
