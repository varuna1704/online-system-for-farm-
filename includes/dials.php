<?php
declare(strict_types=1);

// The farm year drawn as a wheel, and growing conditions drawn as scales.

/** The crop pictured in the middle of the homepage wheel in each month: one being planted or harvested then. */
const MONTH_LEADS = [1 => 'potato', 'spinach', 'wheat', 'grape', 'tomato', 'mango', 'ladyfinger', 'brinjal', 'millet', 'maize', 'guava', 'cauliflower'];

/** An arc of a circle around 0,0. Angles are in degrees, clockwise from the right. */
function arc(float $r, float $from, float $to): string
{
    $at = fn(float $a): string => round($r * cos(deg2rad($a)), 1) . ' ' . round($r * sin(deg2rad($a)), 1);
    if ($to - $from >= 360) {
        return 'M' . $at(0) . "A$r $r 0 1 1 " . $at(180) . "A$r $r 0 1 1 " . $at(360);
    }
    return 'M' . $at($from) . "A$r $r 0 " . ($to - $from > 180 ? 1 : 0) . ' 1 ' . $at($to);
}

/** "Harvest October to February", for the month being shown. */
function dial_caption(array $plant, int $month): string
{
    $kind = in_array($month, $plant['sow'], true) ? 'sow' : 'harvest';
    return ($kind === 'sow' ? sow_word($plant) : 'Harvest') . ' ' . month_text($plant[$kind]);
}

/** Twelve crops as twelve rings, months around the edge. The chosen month is turned to the left. */
function year_wheel(int $month): string
{
    $turn = -30 * ($month - 1);
    $html = '<svg viewBox="-500 -500 1000 1000" role="group" aria-label="The farm year. Each ring is one crop.">'
        . '<path class="window" d="M' . round(222 * cos(deg2rad(165)), 1) . ' ' . round(222 * sin(deg2rad(165)), 1) . 'L' . round(498 * cos(deg2rad(165)), 1) . ' ' . round(498 * sin(deg2rad(165)), 1)
        . 'A498 498 0 0 1 ' . round(498 * cos(deg2rad(195)), 1) . ' ' . round(498 * sin(deg2rad(195)), 1) . 'L' . round(222 * cos(deg2rad(195)), 1) . ' ' . round(222 * sin(deg2rad(195)), 1) . 'A222 222 0 0 0 ' . round(222 * cos(deg2rad(165)), 1) . ' ' . round(222 * sin(deg2rad(165)), 1) . 'Z"/>'
        . '<g class="turn" style="transform:rotate(' . $turn . 'deg)">';
    for ($i = 0; $i < 12; $i++) {
        $html .= '<line class="spoke" x1="224" x2="440" transform="rotate(' . (195 + 30 * $i) . ')"/>';
    }
    $r = 236;
    foreach (PLANTS as $slug => $p) {
        $about = $p['name'] . '. ' . sow_word($p) . ' ' . month_text($p['sow']) . '. Harvest ' . month_text($p['harvest']) . '.';
        $html .= '<a class="ring" href="' . h(plant_url($slug)) . '" aria-label="' . h($about) . '" data-slug="' . $slug . '" data-name="' . h($p['name']) . '" data-hindi="' . h($p['hindi']) . '"'
            . ' data-sow="' . implode(',', $p['sow']) . '" data-harvest="' . implode(',', $p['harvest']) . '" data-word="' . sow_word($p) . '" data-photo="' . h(photo_src($slug, 900, 900)) . '">'
            . '<circle class="reach" r="' . ($r + 3) . '"/>';
        foreach (['sow' => $r, 'harvest' => $r + 6] as $kind => $radius) {
            foreach (month_runs($p[$kind], true) as [$from, $to]) {
                $length = ($to - $from + 12) % 12 + 1;
                $a = 165 + 30 * ($from - 1);
                $months = array_map(fn($k) => ($from - 1 + $k) % 12 + 1, range(0, $length - 1));
                $html .= '<path class="' . $kind . (in_array($month, $months, true) ? ' on' : '') . '" data-months="' . implode(',', $months) . '" d="' . arc($radius, $a + 1.2, $a + 30 * $length - 1.2) . '"/>';
            }
        }
        $html .= '</a>';
        $r += 17;
    }
    foreach (MONTHS as $n => $name) {
        $html .= '<a class="wheel-month" href="?month=' . $n . '" data-month="' . $n . '"' . ($n === $month ? ' aria-current="true"' : '') . ' aria-label="' . $name . '"><g transform="rotate(' . (180 + 30 * ($n - 1)) . ') translate(470 0) rotate(180)">'
            . '<rect x="-28" y="-60" width="58" height="120"/><text text-anchor="middle" dy=".35em">' . substr($name, 0, 3) . '</text></g></a>';
    }
    $lead = PLANTS[MONTH_LEADS[$month]];
    return '<div class="wheel" data-leads="' . h(json_encode(MONTH_LEADS)) . '">' . $html . '</g></svg>'
        . '<div class="wheel-photo">' . photo(MONTH_LEADS[$month], '', 900, 900, true) . '<p aria-hidden="true"><strong>' . h($lead['name']) . '</strong><span class="hindi">' . h($lead['hindi']) . '</span><span>' . h(dial_caption($lead, $month)) . '</span></p></div></div>';
}

/** One plant's year: planting on the outer ring, harvest on the inner. January is at the top. */
function year_dial(array $sow, array $harvest): string
{
    $html = '<svg class="dial" viewBox="-150 -150 300 300" aria-hidden="true"><circle class="base" r="112"/><circle class="base" r="88"/>';
    foreach (['sow' => [112, $sow], 'harvest' => [88, $harvest]] as $kind => [$r, $months]) {
        foreach ($months ? month_runs($months, true) : [] as [$from, $to]) {
            $length = ($to - $from + 12) % 12 + 1;
            $a = -105 + 30 * ($from - 1);
            $html .= '<path class="' . $kind . '" d="' . arc($r, $a + ($length === 12 ? 0 : 1.5), $a + 30 * $length - ($length === 12 ? 0 : 1.5)) . '"/>';
        }
    }
    foreach (MONTHS as $n => $name) {
        $a = deg2rad(-90 + 30 * ($n - 1));
        $html .= '<text x="' . round(137 * cos($a), 1) . '" y="' . round(137 * sin($a), 1) . '" dy=".35em" text-anchor="middle"' . ($n === (int) date('n') ? ' class="now"' : '') . '>' . $name[0] . '</text>';
    }
    return $html . '</svg>';
}

/** Temperature, rain and soil pH as scales: the pale bar is what the plant copes with, the green one suits it best. */
function scales(array $p): string
{
    $e = $p['e'] ?? [];
    $html = '';
    foreach ([['t', 'T', 'Temperature', '°C', 0, 50], ['r', 'R', 'Rain in a year', 'mm', 0, 4000], ['p', 'P', 'Soil pH', '', 3, 10]] as [$best, $can, $label, $unit, $low, $high]) {
        $main = $e[$best] ?? $e[$can] ?? null;
        if (!$main) {
            continue;
        }
        $wide = $e[$can] ?? $main;
        $text = fn(array $x): string => $x[0] === $x[1] ? number_format($x[0], is_float($x[0] + 0) && floor($x[0]) != $x[0] ? 1 : 0) : implode(' to ', array_map(fn($v) => floor($v) == $v ? number_format($v) : (string) $v, $x));
        $bar = function (array $x, string $class) use ($low, $high): string {
            $from = max(0, min(98, ($x[0] - $low) / ($high - $low) * 100));
            $to = max($from + 2, min(100, ($x[1] - $low) / ($high - $low) * 100));
            return '<i class="' . $class . '" style="left:' . round($from, 1) . '%;width:' . round($to - $from, 1) . '%"></i>';
        };
        $note = !isset($e[$best]) ? 'The range it grows in' : ($wide !== $main ? 'Copes with ' . $text($wide) : 'Its usual range');
        $html .= '<div class="gauge"><dt>' . $label . '</dt><dd><strong>' . $text($main) . ($unit ? " <small>$unit</small>" : '') . '</strong><span class="bar" aria-hidden="true">' . $bar($wide, 'can') . (isset($e[$best]) ? $bar($main, 'best') : '') . '</span><span>' . $note . '</span></dd></div>';
    }
    return $html === '' ? '' : '<dl class="gauges">' . $html . '</dl>';
}
