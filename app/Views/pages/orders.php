<?php use App\Core\Security; ?>
<section class="container py-5">
    <h1>Order History</h1>
    <?php if (!$orders): ?><div class="empty-state">No orders yet.</div><?php endif; ?>
    <?php foreach ($orders as $order): ?>
        <div class="list-tile"><strong><?= Security::e($order['invoice_number']) ?> - Rs. <?= number_format((float) $order['total_amount'], 2) ?></strong><span><?= Security::e($order['order_status']) ?> - <?= date('d M Y', strtotime($order['created_at'])) ?></span></div>
    <?php endforeach; ?>
</section>
