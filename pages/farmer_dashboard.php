<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/shop.php';
require_shop();
$user = require_login();
$orders = rows('SELECT order_id, status, total_amount, created_at FROM orders WHERE user_id = $1 ORDER BY order_id DESC', [$user['user_id']]);
$month = (int) date('n');
$sow = plants_for($month, 'sow');
page_start('My account', 'farmer_dashboard.php');
?>
<main class="wrap narrow">
  <header class="page-head">
    <h1>Namaste, <?= h($user['full_name'] ?: $user['user_name']) ?></h1>
<?php if ($sow): ?>
    <p class="lead">This month you can still plant <?= word_list(array_map(fn($s) => '<a href="' . h(plant_url($s)) . '">' . h(mb_strtolower(PLANTS[$s]['name'])) . '</a>', array_keys($sow))) ?>.</p>
<?php endif; ?>
  </header>
  <h2>Your orders</h2>
<?php if (!$orders): ?>
  <p>You haven’t ordered yet. <a href="<?= h(url('fertilizer.php')) ?>">Visit the fertilizer shop</a>.</p>
<?php else: ?>
  <ul class="results">
<?php foreach ($orders as $o): ?>
    <li class="order-line"><a href="<?= h(url('order.php')) ?>?id=<?= (int) $o['order_id'] ?>"><strong>Order <?= (int) $o['order_id'] ?></strong></a><span><?= h(date('j F Y', strtotime($o['created_at']))) ?></span><span><?= h(ORDER_STATUSES[$o['status']] ?? $o['status']) ?></span><span><?= rupees($o['total_amount']) ?></span></li>
<?php endforeach; ?>
  </ul>
<?php endif; ?>
  <h2>Your details</h2>
  <dl class="facts">
<?php foreach (['Username' => $user['user_name'], 'Email' => $user['user_email'], 'Mobile' => $user['contact_no'], 'Place' => $user['user_add'], 'Farm area' => $user['user_farmarea'], 'Soil type' => $user['u_s_type']] as $label => $value): if ($value): ?>
    <div><dt><?= $label ?></dt><dd><?= h($value) ?></dd></div>
<?php endif; endforeach; ?>
  </dl>
<?php if (is_admin()): ?>
  <p><a class="button" href="<?= h(url('admin.php')) ?>">Manage the shop</a></p>
<?php endif; ?>
  <form method="post" action="<?= h(url('logout.php')) ?>"><?= csrf_field() ?><button class="link">Sign out</button></form>
</main>
<?php page_end();
