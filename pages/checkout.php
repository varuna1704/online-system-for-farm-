<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/shop.php';
require __DIR__ . '/../includes/form.php';
require_shop();

$user = require_login();
$errors = [];
$values = ['name' => $user['full_name'], 'phone' => $user['contact_no'], 'address' => '', 'city' => '', 'state' => '', 'pincode' => ''];

if (posted()) {
    foreach (['name' => 100, 'phone' => 20, 'address' => 300, 'city' => 100, 'state' => 60, 'pincode' => 10] as $key => $max) {
        $values[$key] = field($key, $max);
    }
    foreach (['name' => 'Enter the name for the delivery.', 'address' => 'Enter the house, street or village.', 'city' => 'Enter the city or district.', 'state' => 'Enter the state.'] as $key => $message) {
        if ($values[$key] === '') {
            $errors[$key] = $message;
        }
    }
    if (!valid_phone($values['phone'])) {
        $errors['phone'] = 'Enter a 10-digit mobile number.';
    }
    if (!preg_match('/^[1-9]\d{5}$/', $values['pincode'])) {
        $errors['pincode'] = 'Enter a 6-digit PIN code.';
    }
    if (!$errors) {
        // Everything is saved together, or not at all. The lock stops a double click placing two orders.
        q('BEGIN');
        try {
            q('SELECT user_id FROM users WHERE user_id = $1 FOR UPDATE', [$user['user_id']]);
            $lines = cart((int) $user['user_id']);
            if (!$lines) {
                q('ROLLBACK');
                flash('Your cart is empty.');
                redirect('cart_fert.php');
            }
            // If a price or the cart changed since the page was shown, let the buyer see the new total first.
            if (cart_total($lines) !== int_field('total')) {
                q('ROLLBACK');
                $errors['total'] = 'Your total has changed. Check it below, then place the order.';
            } else {
                $order = row(
                    'INSERT INTO orders (user_id, full_name, phone, address, city, state, pincode, total_amount)
                     VALUES ($1, $2, $3, $4, $5, $6, $7, $8) RETURNING order_id',
                    [$user['user_id'], $values['name'], $values['phone'], $values['address'], $values['city'], $values['state'], $values['pincode'], cart_total($lines)]
                );
                foreach ($lines as $x) {
                    q('INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES ($1, $2, $3, $4, $5)',
                        [$order['order_id'], $x['product_id'], $x['product_name'], $x['product_price'], $x['quantity']]);
                }
                q('DELETE FROM cart_items WHERE user_id = $1', [$user['user_id']]);
                q('COMMIT');
                flash('Your order is placed.');
                header('Location: ' . url('order.php') . '?id=' . $order['order_id'], true, 303);
                exit;
            }
        } catch (RuntimeException $e) {
            @pg_query(db(), 'ROLLBACK');
            throw $e;
        }
    }
}
$lines = cart((int) $user['user_id']);
if (!$lines) {
    redirect('cart_fert.php');
}
page_start('Checkout', 'cart_fert.php');
?>
<main class="wrap checkout">
  <div>
    <header class="page-head"><h1>Checkout</h1></header>
<?php if ($errors): ?><p class="form-error" role="alert"><?= h($errors['total'] ?? 'Please fix the marked fields.') ?></p><?php endif; ?>
    <form method="post" id="checkout" class="form-grid"><?= csrf_field() ?>
      <input type="hidden" name="total" value="<?= cart_total($lines) ?>">
      <?= input('name', 'Full name', $values, $errors, ['autocomplete' => 'name', 'maxlength' => 100]) ?>
      <?= input('phone', 'Mobile number', $values, $errors, ['type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 20]) ?>
      <div class="full"><?= input('address', 'House, street or village', $values, $errors, ['autocomplete' => 'street-address', 'maxlength' => 300]) ?></div>
      <?= input('city', 'City or district', $values, $errors, ['autocomplete' => 'address-level2', 'maxlength' => 100]) ?>
      <?= input('state', 'State', $values, $errors, ['autocomplete' => 'address-level1', 'maxlength' => 60]) ?>
      <?= input('pincode', 'PIN code', $values, $errors, ['inputmode' => 'numeric', 'autocomplete' => 'postal-code', 'maxlength' => 6]) ?>
    </form>
  </div>
  <aside class="summary">
    <h2>Your order</h2>
    <ul><?php foreach ($lines as $x): ?><li><span><?= h($x['product_name']) ?> × <?= (int) $x['quantity'] ?></span><span><?= rupees($x['line_total']) ?></span></li><?php endforeach; ?></ul>
    <p class="total-line"><span>Total</span><strong><?= rupees(cart_total($lines)) ?></strong></p>
    <p>Pay in cash when your order arrives.</p>
    <button class="button wide" form="checkout">Place order</button>
  </aside>
</main>
<?php page_end();
