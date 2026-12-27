<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/shop.php';
require_shop();

$user = require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2000000000]]);
// Shoppers see only their own orders. Managers can open any.
$order = $id ? row('SELECT * FROM orders WHERE order_id = $1 AND (user_id = $2 OR $3::boolean)', [$id, $user['user_id'], is_admin() ? 't' : 'f']) : null;
if (!$order) {
    http_response_code(404);
    page_start('Order not found');
    echo '<main class="wrap narrow message-page"><h1>We can’t find that order</h1><p><a class="button" href="' . h(url('farmer_dashboard.php')) . '">See your orders</a></p></main>';
    page_end();
    exit;
}
$items = rows('SELECT product_name, price, quantity FROM order_items WHERE order_id = $1 ORDER BY product_name', [$id]);
page_start('Order ' . $id, 'farmer_dashboard.php');
?>
<main class="wrap narrow">
  <header class="page-head">
    <h1>Order <?= (int) $id ?></h1>
    <p class="lead"><?= h(ORDER_STATUSES[$order['status']] ?? $order['status']) ?>, <?= h(date('j F Y', strtotime($order['created_at']))) ?></p>
  </header>
  <div class="summary plain">
    <ul><?php foreach ($items as $x): ?><li><span><?= h($x['product_name']) ?> × <?= (int) $x['quantity'] ?></span><span><?= rupees($x['price'] * $x['quantity']) ?></span></li><?php endforeach; ?></ul>
    <p class="total-line"><span>Total to pay in cash</span><strong><?= rupees($order['total_amount']) ?></strong></p>
  </div>
  <h2>Delivering to</h2>
  <p><?= h($order['full_name']) ?><br><?= h($order['address']) ?><br><?= h($order['city'] . ', ' . $order['state'] . ' ' . $order['pincode']) ?><br><?= h($order['phone']) ?></p>
  <p><a class="button" href="<?= h(url('fertilizer.php')) ?>">Back to the shop</a></p>
</main>
<?php page_end();
