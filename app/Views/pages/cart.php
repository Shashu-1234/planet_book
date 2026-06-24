<?php use App\Core\Security; $total = 0; ?>
<section class="container py-5">
    <h1>Cart</h1>
    <?php if (!$items): ?>
        <div class="empty-state">Your cart is empty.</div>
    <?php endif; ?>
    <?php foreach ($items as $item): $line = (float) $item['price'] * (int) $item['quantity']; $total += $line; ?>
        <div class="cart-row">
            <strong><?= Security::e($item['title']) ?></strong>
            <span>Rs. <?= number_format($line, 2) ?></span>
            <form method="post" action="<?= url('/cart/update/' . $item['book_id']) ?>">
                <?= csrf_field() ?>
                <input class="form-control" type="number" min="1" name="quantity" value="<?= (int) $item['quantity'] ?>">
                <button class="btn btn-outline-primary">Update</button>
            </form>
            <form method="post" action="<?= url('/cart/remove/' . $item['book_id']) ?>">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger">Remove</button>
            </form>
        </div>
    <?php endforeach; ?>
    <div class="checkout-total">
        <strong>Total: Rs. <?= number_format($total, 2) ?></strong>
        <a class="btn btn-primary" href="<?= url('/checkout') ?>">Checkout</a>
    </div>
</section>
