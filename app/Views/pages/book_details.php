<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="detail-hero">
        <div class="detail-media"><div class="cover detail"><img src="<?= uploaded_asset($book['cover_image'] ?? null) ?>" alt="<?= Security::e($book['title']) ?>"></div></div>
        <div class="detail-panel">
            <span class="section-kicker"><?= Security::e($book['category_name'] ?? 'Published Book') ?></span>
            <h1><?= Security::e($book['title']) ?></h1>
            <div class="detail-meta"><span>By <?= Security::e($book['author_name']) ?></span><span><?= Security::e($book['publisher']) ?></span><span><?= Security::e($book['language']) ?></span></div>
            <strong class="detail-price">Rs. <?= number_format((float) $book['price'], 2) ?></strong>
            <p><?= Security::e($book['description']) ?></p>
            <div class="detail-actions">
                <form method="post" action="<?= url('/cart/add/' . $book['id']) ?>"><?= csrf_field() ?><button class="btn btn-primary">Add to Cart</button></form>
                <?php if ($canRead): ?><a class="btn btn-outline-primary" href="<?= url('/read/' . $book['id']) ?>">Read Online</a><?php else: ?><button class="btn btn-outline-secondary" disabled>Purchase to Read</button><?php endif; ?>
                <?php if (auth_check('user')): ?><form method="post" action="<?= url('/wishlist/' . $book['id']) ?>"><?= csrf_field() ?><button class="btn btn-outline-primary" <?= $inWishlist ? 'disabled' : '' ?>><?= $inWishlist ? 'In Wish List' : 'Add to Wish List' ?></button></form><?php endif; ?>
                <form method="post" action="<?= url('/authors/follow/' . $book['author_id']) ?>"><?= csrf_field() ?><button class="btn btn-outline-dark">Follow Author</button></form>
            </div>
            <form class="support-box mt-4" method="post" action="<?= url('/authors/support/' . $book['author_id']) ?>"><?= csrf_field() ?><input class="form-control" type="number" step="1" min="1" name="amount" placeholder="Support amount"><input class="form-control" name="message" placeholder="Message to author"><button class="btn btn-dark">Support Author</button></form>
        </div>
    </div>

    <div class="detail-split mt-5">
        <section><h2>Reviews</h2><?php if (!$reviews): ?><div class="empty-state">No reviews yet.</div><?php endif; ?><?php foreach ($reviews as $review): ?><div class="list-tile"><strong><?= (int) $review['rating'] ?> stars - <?= Security::e($review['user_name']) ?></strong><span><?= Security::e($review['review']) ?></span></div><?php endforeach; ?></section>
        <section class="detail-form-card"><h2>Write a Review</h2><form class="narrow-form" method="post" action="<?= url('/reviews/' . $book['id']) ?>"><?= csrf_field() ?><select class="form-select" name="rating"><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select><textarea class="form-control" name="review" rows="4" required></textarea><button class="btn btn-primary">Submit Review</button></form></section>
    </div>
    <div class="detail-split mt-4">
        <section><h2>Book Discussion</h2><?php if (!$discussions): ?><div class="empty-state">No discussion yet.</div><?php endif; ?><?php foreach ($discussions as $discussion): ?><div class="list-tile"><strong><?= Security::e($discussion['user_name']) ?></strong><span><?= Security::e($discussion['comment']) ?></span></div><?php endforeach; ?></section>
        <section class="detail-form-card"><h2>Join Discussion</h2><form class="narrow-form" method="post" action="<?= url('/discussions/' . $book['id']) ?>"><?= csrf_field() ?><textarea class="form-control" name="comment" rows="4" required></textarea><button class="btn btn-primary">Post Comment</button></form></section>
    </div>
    <?php if ($recommendations): ?>
        <div class="section-title mt-5"><div><span class="section-kicker">More to read</span><h2>Recommended Books</h2></div></div>
        <div class="marketplace-grid"><?php foreach ($recommendations as $book): ?><?php include __DIR__ . '/../partials_book_card.php'; ?><?php endforeach; ?></div>
    <?php endif; ?>
</section>
