<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><h1>Recent Orders</h1><a class="btn btn-outline-primary" href="<?= url('/orders') ?>">View All Orders</a></div>
    <?php if (!$orders): ?><div class="empty-state">No recent orders yet.</div><?php endif; ?>
    <?php foreach ($orders as $order): ?>
        <div class="list-tile">
            <strong><?= Security::e($order['invoice_number']) ?> - Rs. <?= number_format((float) $order['total_amount'], 2) ?></strong>
            <span><?= Security::e($order['payment_status']) ?> / <?= Security::e($order['order_status']) ?> - <?= date('d M Y', strtotime($order['created_at'])) ?></span>
        </div>
    <?php endforeach; ?>
</section>
