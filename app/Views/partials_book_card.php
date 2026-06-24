<?php use App\Core\Security; ?>
<article class="book-card">
    <div class="cover">
        <?php if (!empty($book['cover_image'])): ?>
            <img src="<?= uploaded_asset($book['cover_image']) ?>" alt="<?= Security::e($book['title']) ?>">
        <?php else: ?>
            <?php $coverTone = abs(crc32((string) $book['title'])) % 5; ?>
            <div class="generated-cover tone-<?= $coverTone ?>">
                <span><?= Security::e($book['category_name'] ?? 'Planet Book') ?></span>
                <strong><?= Security::e($book['title']) ?></strong>
                <small>Planet Book</small>
            </div>
        <?php endif; ?>
    </div>
    <div class="book-meta">
        <span><?= Security::e($book['category_name'] ?? 'Book') ?></span>
        <h3><?= Security::e($book['title']) ?></h3>
        <p><b><?= number_format((float) ($book['avg_rating'] ?? 0), 1) ?></b> reader rating</p>
        <div class="book-card-action"><strong>Rs. <?= number_format((float) $book['price'], 2) ?></strong><a class="btn btn-sm btn-outline-primary" href="<?= url('/books/' . $book['id']) ?>">View</a></div>
    </div>
</article>
