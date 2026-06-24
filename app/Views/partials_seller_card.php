<?php use App\Core\Security; ?>
<article class="book-card seller-card">
    <div class="cover">
        <?php if (!empty($listing['image'])): ?>
            <img src="<?= uploaded_asset($listing['image']) ?>" alt="<?= Security::e($listing['title']) ?>">
        <?php else: ?>
            <div class="generated-cover tone-2"><span><?= Security::e($listing['book_condition']) ?></span><strong><?= Security::e($listing['title']) ?></strong><small>Second-hand</small></div>
        <?php endif; ?>
    </div>
    <div class="book-meta">
        <span><?= Security::e($listing['category_name'] ?? 'Second-Hand') ?> / <?= Security::e($listing['book_condition']) ?></span>
        <h3><?= Security::e($listing['title']) ?></h3>
        <p><?= Security::e($listing['description'] ?: 'Listed by ' . $listing['seller_name']) ?></p>
        <div class="book-card-action"><strong>Rs. <?= number_format((float) $listing['price'], 2) ?></strong><a class="btn btn-sm btn-outline-primary" href="<?= url('/marketplace/' . $listing['id']) ?>">View</a></div>
        <small class="seller-location">Seller: <?= Security::e($listing['seller_city'] ?: $listing['seller_name']) ?></small>
    </div>
</article>
