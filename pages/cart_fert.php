<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/shop.php';
require_shop();

$user = require_login();
if (posted()) {
    $id = int_field('product_id');
    $quantity = min(int_field('quantity'), 99);
    if (isset($_POST['remove']) || $quantity < 1) {
        q('DELETE FROM cart_items WHERE user_id = $1 AND product_id = $2', [$user['user_id'], $id]);
        flash('Removed from your cart.');
    } else {
        q('UPDATE cart_items SET quantity = $3 WHERE user_id = $1 AND product_id = $2', [$user['user_id'], $id, $quantity]);
        flash('Quantity updated.');
    }
    redirect('cart_fert.php');
}
$lines = cart((int) $user['user_id']);
page_start('Your cart', 'cart_fert.php');
?>
<main class="wrap narrow">
  <header class="page-head"><h1>Your cart</h1></header>
<?php if (!$lines): ?>
  <p class="lead">Your cart is empty.</p>
  <p><a class="button" href="<?= h(url('fertilizer.php')) ?>">Visit the fertilizer shop</a></p>
<?php else: ?>
  <ul class="cart">
<?php foreach ($lines as $x): ?>
    <li>
      <div class="product-photo"><?= product_figure($x) ?></div>
      <div>
        <h2><?= h($x['product_name']) ?></h2>
        <p><?= rupees($x['product_price']) ?> each</p>
        <form method="post"><?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= (int) $x['product_id'] ?>">
          <label>Quantity <input type="number" name="quantity" min="1" max="99" value="<?= (int) $x['quantity'] ?>" required></label>
          <button class="button small">Update</button>
          <button class="link" name="remove" value="1">Remove</button>
        </form>
      </div>
      <p class="price"><?= rupees($x['line_total']) ?></p>
    </li>
<?php endforeach; ?>
  </ul>
  <div class="total"><p>Total <strong><?= rupees(cart_total($lines)) ?></strong></p><a class="button" href="<?= h(url('checkout.php')) ?>">Go to checkout</a></div>
<?php endif; ?>
</main>
<?php page_end();
