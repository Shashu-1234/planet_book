<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><h1>Reviews</h1></div>
    <?php if (!$reviews): ?><div class="empty-state">No reader reviews yet.</div><?php endif; ?>
    <?php foreach ($reviews as $review): ?>
        <div class="list-tile">
            <strong><?= Security::e($review['book_title']) ?> - <?= (int) $review['rating'] ?> stars</strong>
            <span><?= Security::e($review['review']) ?></span>
            <small>By <?= Security::e($review['user_name']) ?></small>
        </div>
    <?php endforeach; ?>
</section>
