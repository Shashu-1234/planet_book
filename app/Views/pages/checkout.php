<?php use App\Core\Security; $total = array_reduce($items, fn ($s, $i) => $s + ((float) $i['price'] * (int) $i['quantity']), 0); ?>
<section class="container py-5">
    <h1>Checkout</h1>
    <?php if (!$items): ?>
        <div class="empty-state">Your cart is empty. Add a book before checkout.</div>
        <a class="btn btn-primary mt-3" href="<?= url('/shop') ?>">Browse Books</a>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <form class="narrow-form" method="post">
                <?= csrf_field() ?>
                <input class="form-control" name="shipping_name" placeholder="Full name" required>
                <textarea class="form-control" name="shipping_address" rows="4" placeholder="Shipping address" required></textarea>
                <button class="btn btn-primary">Place Order</button>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="summary-box">
                <h2>Invoice Preview</h2>
                <?php foreach ($items as $item): ?>
                    <p><?= Security::e($item['title']) ?> x <?= (int) $item['quantity'] ?></p>
                <?php endforeach; ?>
                <strong>Rs. <?= number_format($total, 2) ?></strong>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>
