<?php
declare(strict_types=1);

// Shop helpers.

const ORDER_STATUSES = ['placed' => 'Placed', 'confirmed' => 'Confirmed', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];

function product_image(array $product): string
{
    if (($product['has_upload'] ?? 'f') === 't') {
        return url('product_image.php') . '?id=' . (int) $product['product_id'];
    }
    $file = basename((string) ($product['product_image'] ?? ''));
    return $file !== '' && is_file(dirname(__DIR__) . '/images/' . $file) ? asset('images/' . rawurlencode($file)) : '';
}

function product_figure(array $product): string
{
    $src = product_image($product);
    return $src ? '<img src="' . h($src) . '" alt="" loading="lazy">' : '<span class="no-photo">No photo yet</span>';
}

function cart(int $user_id): array
{
    return rows(
        'SELECT p.product_id, p.product_name, p.product_price, p.product_image, (p.image_data IS NOT NULL) AS has_upload, c.quantity,
                p.product_price * c.quantity AS line_total
         FROM cart_items c JOIN products p USING (product_id)
         WHERE c.user_id = $1 AND p.active ORDER BY p.product_name',
        [$user_id]
    );
}

function cart_total(array $lines): int
{
    return (int) array_sum(array_column($lines, 'line_total'));
}
