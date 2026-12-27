<?php
declare(strict_types=1);

// The plant library: 2,300 plants from data/plants.json, and how to look things up in it.

const KINDS = [
    'ce' => 'Cereals', 'mi' => 'Millets and ancient grains', 'pu' => 'Pulses and beans', 'oi' => 'Oil crops',
    've' => 'Vegetables', 'go' => 'Gourds and melons', 'le' => 'Leafy greens', 'ro' => 'Roots and tubers',
    'fr' => 'Fruits and berries', 'nu' => 'Nuts', 'sp' => 'Spices', 'he' => 'Herbs and medicinal plants',
    'fl' => 'Flowers', 'su' => 'Sugar crops', 'fi' => 'Fibre crops', 'pl' => 'Tea, coffee and plantation crops',
    'fo' => 'Fodder and green manure', 'tr' => 'Trees and timber',
];

const STATES = [
    'AN' => 'Andaman and Nicobar', 'AP' => 'Andhra Pradesh', 'AR' => 'Arunachal Pradesh', 'AS' => 'Assam', 'BR' => 'Bihar',
    'CH' => 'Chandigarh', 'CG' => 'Chhattisgarh', 'DD' => 'Dadra, Nagar Haveli, Daman and Diu', 'DL' => 'Delhi', 'GA' => 'Goa',
    'GJ' => 'Gujarat', 'HR' => 'Haryana', 'HP' => 'Himachal Pradesh', 'JK' => 'Jammu and Kashmir', 'JH' => 'Jharkhand',
    'KA' => 'Karnataka', 'KL' => 'Kerala', 'LA' => 'Ladakh', 'LD' => 'Lakshadweep', 'MP' => 'Madhya Pradesh', 'MH' => 'Maharashtra',
    'MN' => 'Manipur', 'ML' => 'Meghalaya', 'MZ' => 'Mizoram', 'NL' => 'Nagaland', 'OD' => 'Odisha', 'PY' => 'Puducherry',
    'PB' => 'Punjab', 'RJ' => 'Rajasthan', 'SK' => 'Sikkim', 'TN' => 'Tamil Nadu', 'TS' => 'Telangana', 'TR' => 'Tripura',
    'UP' => 'Uttar Pradesh', 'UK' => 'Uttarakhand', 'WB' => 'West Bengal',
];

/** States too small to point at easily: circles as [x, y, radius, shown]. They are drawn last, on top of their neighbours. */
const SMALL_STATES = [
    'AN' => [[652, 622, 26, false], [660, 740, 30, false]], 'GA' => [[152, 567, 12, false]], 'DL' => [[233, 220, 10, false]], 'SK' => [[530, 247, 15, false]],
    'CH' => [[224, 165, 5, true]], 'DD' => [[67, 423, 5, true], [129, 442, 6, true]], 'LD' => [[132, 710, 26, false]], 'PY' => [[304, 659, 5, true], [303, 684, 5, true]],
];

const CLIMATES = ['tropical' => 'Hot and wet', 'dry' => 'Dry and desert', 'subtropical' => 'Warm with mild winters', 'temperate' => 'Cool with cold winters', 'cold' => 'Very cold'];

/** How a crop is started, as a title and general steps. */
const STARTS = [
    's' => ['From seed, in the field', ['Loosen the soil and break the clods. Mix in well-rotted manure.', 'Sow into moist soil, two to three times as deep as the seed is thick.', 'Thin crowded seedlings, and keep weeds down for the first month.']],
    'n' => ['From seed, in a nursery first', ['Sow into a raised nursery bed and keep it moist and lightly shaded.', 'Move sturdy seedlings to the field, in the evening or on a cloudy day.', 'Water straight after planting and replace any that fail within ten days.']],
    'c' => ['From cuttings', ['Cut healthy, disease-free pieces with several buds or joints.', 'Set them in moist, loose soil with at least one or two buds buried.', 'Keep the soil damp until new leaves appear.']],
    't' => ['From tubers, bulbs or rhizomes', ['Choose firm, healthy planting pieces with live buds.', 'Plant into loose ridges or raised beds so water drains away.', 'Mulch, and earth up the soil as the plants grow.']],
    'g' => ['From saplings or grafts', ['Dig the pit a month early. Refill it with topsoil and rotted manure.', 'Plant a healthy sapling at the same depth as in its bag. Keep any graft join above the soil.', 'Stake it, water it well and protect it from grazing for the first two years.']],
    'k' => ['From suckers, slips or divisions', ['Separate strong young shoots with some root from a healthy plant.', 'Trim them, and plant into moist soil enriched with manure.', 'Water until they root, then thin out extra shoots.']],
    'w' => ['Gathered from the wild', ['Take only part of what you find, and leave plants to seed.', 'Go with someone who knows the plant well, because look-alikes can be harmful.', 'Check forest rules before you collect.']],
];

function library(): array
{
    static $data = null;
    if ($data === null) {
        $file = dirname(__DIR__) . '/data/plants.json';
        // A direct upload to Vercel carries the same file compressed, in parts.
        $json = is_file($file) ? file_get_contents($file) : gzdecode(implode('', array_map('file_get_contents', glob("$file.gz.*"))));
        $data = json_decode((string) $json, true, 32, JSON_THROW_ON_ERROR);
        // The full guides in content.php are the last word on their own months.
        foreach (PLANTS as $slug => $guide) {
            $data['plants'][$slug]['m'] = $guide['sow'];
            $data['plants'][$slug]['v'] = $guide['harvest'];
            $data['plants'][$slug]['h'] = $guide['hindi'];
        }
    }
    return $data;
}

function all_plants(): array
{
    return library()['plants'];
}

function regions(): array
{
    return array_column(library()['regions'], null, 'slug');
}

function grows_in(array $p, string $state): bool
{
    return isset($p['i']) && ($p['i'][0] === 'ALL' || in_array($state, $p['i'], true));
}

/** Crops that belong to a few states only: the small, local ones. */
function is_local(array $p): bool
{
    return isset($p['i']) && $p['i'][0] !== 'ALL' && count($p['i']) <= 4;
}

/** Spelling-tolerant form, so gehu, gehun and gehoon all meet. */
function sound_key(string $text): string
{
    $text = strtr(mb_strtolower($text), ['aa' => 'a', 'ee' => 'i', 'oo' => 'u', 'w' => 'v', 'ph' => 'f', 'z' => 'j', 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ç' => 'c', 'ñ' => 'n', '’' => '', "'" => '', '-' => ' ']);
    return trim((string) preg_replace(['/(.)\1+/u', '/n\b/', '/ks/', '/h\b/'], ['$1', '', 'x', ''], $text));
}

/** Plants matching a search, best first. */
function search_plants(string $term, array $plants): array
{
    $term = mb_strtolower(trim($term));
    $key = sound_key($term);
    $bones = str_replace('a', '', $key);
    $scores = [];
    foreach ($plants as $slug => $p) {
        $name = mb_strtolower($p['n']);
        $score = 0;
        if ($name === $term || ($p['h'] ?? '') === $term) {
            $score = 100;
        } elseif (isset($p['k']) && $key !== '' && str_contains(' ' . sound_key($p['k']) . ' ', " $key ")) {
            $score = 90;
        } elseif (str_starts_with($name, $term)) {
            $score = 80;
        } elseif (str_contains(" $name", " $term") || ($key !== '' && str_starts_with(sound_key($name), $key))) {
            $score = 70;
        } elseif (isset($p['k']) && str_contains(' ' . sound_key($p['k']), " $key") && $key !== '') {
            $score = 68;
        } elseif ($key !== '' && isset($p['r']) && str_contains(' ' . sound_key($p['r']), " $key")) {
            $score = 65;
        } elseif (isset($p['h']) && str_contains($p['h'], $term)) {
            $score = 65;
        } elseif (isset($p['a']) && $key !== '' && str_contains(' ' . sound_key(implode(' , ', $p['a'])) . ' ', " $key")) {
            $score = 50;
        } elseif (strlen($bones) > 2 && isset($p['r']) && str_starts_with(str_replace('a', '', sound_key($p['r'])), $bones)) {
            $score = 45; // imli and imali, mungfali and mungaphali
        } elseif (mb_strlen($term) > 2 && str_contains(mb_strtolower($p['s']), $term)) {
            $score = 40;
        } elseif (mb_strlen($term) > 3 && str_contains(mb_strtolower($p['o'] ?? ''), $term)) {
            $score = 30;
        } elseif (mb_strlen($term) > 3 && str_contains($name, $term)) {
            $score = 25;
        }
        if ($score) {
            $scores[$slug] = $score + (isset($p['i']) ? 6 : 0) + (isset(PLANTS[$slug]) ? 3 : 0) - (isset($p['x']) ? 4 : 0);
        }
    }
    arsort($scores);
    return array_intersect_key(array_replace($scores, $plants), $scores);
}

/** The closest plant name when a search finds nothing. */
function nearest_name(string $term): ?string
{
    $term = sound_key($term);
    $best = null;
    $least = max(2, intdiv(strlen($term), 3)) + 1;
    foreach (all_plants() as $p) {
        if (isset($p['x'])) {
            continue;
        }
        foreach (array_filter([$p['n'], $p['r'] ?? '']) as $name) {
            $far = levenshtein($term, substr(sound_key($name), 0, 60));
            if ($far < $least) {
                [$least, $best] = [$far, $name];
            }
        }
    }
    return $best;
}

/** A photo, or a plate with the plant's name while there is none. site.js fills in Wikipedia photos. */
function plant_pic(string $slug, array $p, int $width = 500, ?int $height = null, bool $eager = false): string
{
    if (isset(PHOTOS[$slug])) {
        return '<span class="pic">' . photo($slug, '', $width, $height, $eager) . '</span>';
    }
    $word = $p['h'] ?? '';
    $lang = $word !== '' ? ' lang="hi"' : '';
    $wiki = !empty($p['w']) ? ' data-wiki="' . h($p['w']) . '"' : '';
    return '<span class="pic plate"' . $wiki . ' aria-hidden="true"><span' . $lang . '>' . h($word !== '' ? $word : $p['n']) . '</span></span>';
}

function plant_card(string $slug, array $p): string
{
    $sub = isset($p['h']) ? '<span class="hindi" lang="hi">' . h($p['h']) . '</span>' : ($p['n'] !== $p['s'] ? '<i class="sci">' . h($p['s']) . '</i>' : '');
    $when = !empty($p['m']) ? '<span class="when-small">' . h(lib_sow_word($p) . ' ' . month_text($p['m'])) . '</span>' : '';
    return '<li><a href="' . h(plant_url($slug)) . '">' . plant_pic($slug, $p, 400, 400)
        . '<strong' . ($p['n'] === $p['s'] ? ' class="sci"' : '') . '>' . h($p['n']) . '</strong>' . $sub . $when . '</a></li>';
}

function lib_sow_word(array $p): string
{
    return in_array($p['y'] ?? 's', ['s', 'n'], true) && !in_array($p['c'], ['fr', 'nu', 'tr'], true) ? 'Sow' : 'Plant';
}

function sort_by_name(array $plants): array
{
    // Plants with a common name come first, then those known only by their scientific name.
    uasort($plants, fn($a, $b) => [$a['n'] === $a['s'], isset($a['x']), $a['n']] <=> [$b['n'] === $b['s'], isset($b['x']), $b['n']]);
    return $plants;
}

/** Growing conditions as label => sentence, from FAO's ECOCROP data. */
function conditions(array $p): array
{
    $e = $p['e'] ?? [];
    $out = [];
    $span = fn(array $r, string $unit): string => $r[0] === $r[1] ? "$r[0]$unit" : "$r[0] to $r[1]$unit";
    foreach ([['t', 'T', 'Temperature', ' °C'], ['r', 'R', 'Rain in a year', ' mm'], ['p', 'P', 'Soil pH', '']] as [$best, $can, $label, $unit]) {
        $text = [];
        if (isset($e[$best])) {
            $text[] = 'Best at ' . $span($e[$best], $unit) . '.';
        }
        if (isset($e[$can]) && ($e[$can] ?? null) !== ($e[$best] ?? null)) {
            $text[] = (isset($e[$best]) ? 'Copes with ' : 'Grows in ') . $span($e[$can], $unit) . '.';
        }
        if ($text) {
            $out[$label] = implode(' ', $text);
        }
    }
    if (isset($e['k'])) {
        $out['Frost'] = $e['k'] >= 0 ? ($e['k'] == 0 ? 'Young plants are killed by frost.' : 'Young plants die below about ' . $e['k'] . ' °C.') : 'Young plants survive down to about ' . str_replace('-', '−', (string) $e['k']) . ' °C.';
    }
    if (!empty($e['x'])) {
        $names = ['heavy' => 'heavy clay', 'medium' => 'loam', 'light' => 'light sandy soil', 'organic' => 'soil rich in organic matter'];
        $out['Soil'] = ucfirst(word_list(array_map(fn($x) => $names[$x], $e['x']))) . '.';
    }
    if (!empty($e['e'])) {
        $out['Soil depth'] = str_replace('-', ' to ', ucfirst($e['e'])) . '.';
    }
    if (!empty($e['d'])) {
        $out['Drainage'] = ['well' => 'Needs well-drained land.', 'both' => 'Well-drained land is best, but it accepts wet spells.', 'wet' => 'Grows in wet or flooded land.', 'dry' => 'Likes very dry, fast-draining land.'][$e['d']];
    }
    if (!empty($e['l'])) {
        $out['Light'] = ['sun' => 'Full sun.', 'part' => 'Accepts light shade.', 'shade' => 'Grows in shade.'][$e['l']];
    }
    if (isset($e['g']) && !in_array($p['c'], ['fr', 'nu', 'tr'], true) && $e['g'][0] < 300) {
        $out['Growing time'] = $span($e['g'], ' days') . '.';
    }
    if (isset($e['a'])) {
        $out['Height above sea'] = 'Up to ' . number_format($e['a']) . ' m.';
    }
    return $out;
}

function state_url(string $code): string
{
    return url('state.php') . '?code=' . $code;
}

function region_url(string $slug): string
{
    return url('world.php') . '?region=' . $slug;
}

function kind_url(string $kind): string
{
    return url('plants.php') . '?kind=' . $kind;
}

/** A map of India in which every state is a link. js/site.js fills the note beside it. */
function state_map(string $current = '', array $grown = []): string
{
    $shapes = require __DIR__ . '/india_map.php';
    $crops = array_filter(all_plants(), fn($p) => isset($p['i']));
    $local = array_filter($crops, 'is_local');
    uasort($local, fn($a, $b) => count($a['i']) <=> count($b['i']));
    $order = array_diff_key(STATES, SMALL_STATES) + array_intersect_key(STATES, SMALL_STATES);
    $html = '<div class="india' . ($current !== '' ? ' small' : '') . ($grown ? ' where" data-rest="' . (count($grown) === 1 ? h(STATES[$grown[0]]) : count($grown) . ' states and territories') : '') . '"><svg viewBox="-4 -4 774 802" role="group" aria-label="Map of India. Choose a state.">';
    foreach ($order as $code => $name) {
        $count = count(array_filter($crops, fn($p) => grows_in($p, $code)));
        $few = array_slice(array_column(array_filter($local, fn($p) => grows_in($p, $code)), 'n'), 0, 3);
        $html .= '<a' . (in_array($code, $grown, true) ? ' class="grown"' : '') . ' href="' . h(state_url($code)) . '" data-state="' . $code . '" data-name="' . h($name) . '" data-count="' . $count . '" data-few="' . h(implode(', ', $few)) . '"'
            . ' aria-label="' . h("$name, $count crops") . '"' . ($code === $current ? ' aria-current="page"' : '') . '><path d="' . $shapes[$code] . '"/>';
        foreach (SMALL_STATES[$code] ?? [] as [$x, $y, $r, $shown]) {
            $html .= '<circle cx="' . $x . '" cy="' . $y . '" r="' . $r . '"' . ($shown ? '' : ' class="reach"') . '/>';
        }
        $html .= '</a>';
    }
    return $html . '</svg><p class="india-note" aria-hidden="true"></p></div>';
}
