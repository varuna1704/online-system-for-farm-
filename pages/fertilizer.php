<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/shop.php';
require_shop();

if (posted()) {
    $user = require_login();
    $added = q(
        'INSERT INTO cart_items (user_id, product_id, quantity)
         SELECT $1, product_id, 1 FROM products WHERE product_id = $2 AND active
         ON CONFLICT (user_id, product_id) DO UPDATE SET quantity = LEAST(cart_items.quantity + 1, 99)',
        [$user['user_id'], int_field('product_id')]
    );
    flash(pg_affected_rows($added) ? 'Added to your cart.' : 'That product is no longer sold.');
    redirect('fertilizer.php');
}
$products = rows('SELECT product_id, product_name, product_price, product_image, description, (image_data IS NOT NULL) AS has_upload FROM products WHERE active ORDER BY product_name');
page_start('Fertilizer shop', 'fertilizer.php', 'Fertilizers and plant food, paid in cash on delivery.');
?>
<main class="wrap">
  <header class="page-head">
    <h1>Fertilizer shop</h1>
    <p class="lead">Order here and pay in cash when it arrives.</p>
  </header>
<?php if (!$products): ?>
  <p class="empty">The shop has no products right now.<?php if (is_admin()): ?> <a href="<?= h(url('admin.php')) ?>">Add the first one</a>.<?php endif; ?></p>
<?php else: ?>
  <ul class="products">
<?php foreach ($products as $x): ?>
    <li id="product-<?= (int) $x['product_id'] ?>">
      <div class="product-photo"><?= product_figure($x) ?></div>
      <div class="product-text">
        <h2><?= h($x['product_name']) ?></h2>
        <p><?= h($x['description']) ?></p>
        <p class="price"><?= rupees($x['product_price']) ?></p>
<?php if (user()): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $x['product_id'] ?>"><button class="button">Add to cart</button></form>
<?php else: ?>
        <p><a class="button" href="<?= h(url('user_login.php')) ?>">Sign in to order</a></p>
<?php endif; ?>
      </div>
    </li>
<?php endforeach; ?>
  </ul>
<?php endif; ?>
</main>
<?php page_end();
