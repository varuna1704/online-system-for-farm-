<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/shop.php';
require __DIR__ . '/../includes/form.php';
require_shop();

require_admin();
$errors = [];
$edit = null;
$edit_id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2000000000]]);

/** Checks an uploaded photo by its contents, not its name. Returns [base64, type], null for none, or an error. */
function read_upload(): array|string|null
{
    $file = $_FILES['photo'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2_000_000) {
        return 'Use a photo under 2 MB.';
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return 'Use a JPG, PNG or WebP photo.';
    }
    return [base64_encode((string) file_get_contents($file['tmp_name'])), $info['mime']];
}

if (posted()) {
    $action = field('action');
    if ($action === 'status' && isset(ORDER_STATUSES[field('status')])) {
        q('UPDATE orders SET status = $2 WHERE order_id = $1', [int_field('order_id'), field('status')]);
        flash('Order updated.');
        redirect('admin.php');
    }
    if ($action === 'remove') {
        // Kept in the database so past orders still make sense.
        q('UPDATE products SET active = FALSE WHERE product_id = $1', [int_field('product_id')]);
        flash('Product removed from the shop.');
        redirect('admin.php');
    }
    if ($action === 'save') {
        $edit_id = int_field('product_id');
        $edit = ['product_id' => $edit_id, 'product_name' => field('product_name', 120), 'product_price' => field('product_price', 10), 'description' => field('description', 500)];
        $price = int_field('product_price');
        $upload = read_upload();
        if ($edit['product_name'] === '') {
            $errors['product_name'] = 'Enter a product name.';
        }
        if ($price < 1 || $price > 1000000) {
            $errors['product_price'] = 'Enter a price in whole rupees.';
        }
        if (is_string($upload)) {
            $errors['photo'] = $upload;
        }
        if (!$errors) {
            if ($edit_id) {
                q('UPDATE products SET product_name = $2, product_price = $3, description = $4 WHERE product_id = $1', [$edit_id, $edit['product_name'], $price, $edit['description']]);
            } else {
                $edit_id = (int) row('INSERT INTO products (product_name, product_price, description) VALUES ($1, $2, $3) RETURNING product_id', [$edit['product_name'], $price, $edit['description']])['product_id'];
            }
            if ($upload) {
                q("UPDATE products SET image_data = decode(\$2, 'base64'), image_type = \$3 WHERE product_id = \$1", [$edit_id, $upload[0], $upload[1]]);
            }
            flash('Product saved.');
            redirect('admin.php');
        }
    }
} elseif ($edit_id) {
    $edit = row('SELECT product_id, product_name, product_price, description FROM products WHERE product_id = $1 AND active', [$edit_id]);
}
$products = rows('SELECT product_id, product_name, product_price, product_image, (image_data IS NOT NULL) AS has_upload FROM products WHERE active ORDER BY product_name');
$orders = rows("SELECT o.order_id, o.full_name, o.phone, o.city, o.status, o.total_amount, o.created_at,
        (SELECT string_agg(i.product_name || ' × ' || i.quantity, ', ' ORDER BY i.product_name) FROM order_items i WHERE i.order_id = o.order_id) AS items
    FROM orders o ORDER BY o.order_id DESC LIMIT 100");
page_start('Manage the shop', 'farmer_dashboard.php');
?>
<main class="wrap">
  <header class="page-head"><h1>Manage the shop</h1></header>

  <section class="manage">
    <h2>Orders</h2>
<?php if (!$orders): ?><p>No orders yet. New ones appear here.</p><?php else: ?>
    <ul class="results">
<?php foreach ($orders as $o): ?>
      <li class="admin-order">
        <div><a href="<?= h(url('order.php')) ?>?id=<?= (int) $o['order_id'] ?>"><strong>Order <?= (int) $o['order_id'] ?></strong></a><p><?= h($o['items']) ?></p></div>
        <p><?= h($o['full_name']) ?>, <?= h($o['city']) ?><br><a href="tel:<?= h($o['phone']) ?>"><?= h($o['phone']) ?></a></p>
        <p><?= rupees($o['total_amount']) ?><br><?= h(date('j M Y', strtotime($o['created_at']))) ?></p>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="order_id" value="<?= (int) $o['order_id'] ?>">
          <label class="sr" for="s<?= (int) $o['order_id'] ?>">Status of order <?= (int) $o['order_id'] ?></label>
          <select id="s<?= (int) $o['order_id'] ?>" name="status"><?php foreach (ORDER_STATUSES as $key => $label): ?><option value="<?= $key ?>"<?= $key === $o['status'] ? ' selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select>
          <button class="button small">Update</button></form>
      </li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
  </section>

  <div class="manage-grid">
    <section>
      <h2>Products</h2>
      <ul class="results">
<?php foreach ($products as $x): ?>
        <li class="admin-product">
          <div class="product-photo"><?= product_figure($x) ?></div>
          <div><strong><?= h($x['product_name']) ?></strong><p><?= rupees($x['product_price']) ?></p></div>
          <a href="?edit=<?= (int) $x['product_id'] ?>#edit">Edit</a>
          <form method="post" data-confirm="Remove this product from the shop?"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int) $x['product_id'] ?>"><button class="link">Remove</button></form>
        </li>
<?php endforeach; ?>
      </ul>
    </section>
    <section id="edit">
      <h2><?= !empty($edit['product_id']) ? 'Edit product' : 'Add a product' ?></h2>
      <form method="post" enctype="multipart/form-data" action="<?= h(url('admin.php')) ?>#edit"><?= csrf_field() ?>
        <input type="hidden" name="action" value="save"><input type="hidden" name="product_id" value="<?= (int) ($edit['product_id'] ?? 0) ?>">
        <?= input('product_name', 'Name', $edit ?? [], $errors, ['maxlength' => 120]) ?>
        <?= input('product_price', 'Price in rupees', $edit ?? [], $errors, ['type' => 'number', 'min' => 1, 'max' => 1000000]) ?>
        <?= input('description', 'Description', $edit ?? [], $errors, ['type' => 'textarea', 'optional' => 1, 'maxlength' => 500]) ?>
        <?= input('photo', 'Photo', [], $errors, ['type' => 'file', 'optional' => 1, 'accept' => 'image/jpeg,image/png,image/webp', 'hint' => 'JPG, PNG or WebP, under 2 MB.']) ?>
        <button class="button">Save product</button>
<?php if (!empty($edit['product_id'])): ?>        <a href="<?= h(url('admin.php')) ?>">Cancel</a>
<?php endif; ?>
      </form>
    </section>
  </div>
</main>
<?php page_end();
