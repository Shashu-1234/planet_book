<?php use App\Core\Security; ?>
<?php $isOwnListing = auth_check('user') && (int) $listing['seller_user_id'] === (int) ($_SESSION['user_id'] ?? 0); ?>
<section class="container py-5">
    <div class="detail-hero marketplace-detail">
        <div class="detail-media"><div class="cover detail"><img src="<?= uploaded_asset($listing['image'] ?? null) ?>" alt="<?= Security::e($listing['title']) ?>"></div></div>
        <div class="detail-panel">
            <span class="section-kicker">Second-hand marketplace</span>
            <h1><?= Security::e($listing['title']) ?></h1>
            <div class="detail-meta"><span><?= Security::e($listing['category_name'] ?? 'Second-Hand') ?></span><span><?= Security::e($listing['book_condition']) ?> condition</span></div>
            <strong class="detail-price">Rs. <?= number_format((float) $listing['price'], 2) ?></strong>
            <p><?= Security::e($listing['description'] ?: 'The seller has not added a detailed description yet.') ?></p>
            <div class="seller-panel">
                <div class="author-list-avatar"><?php if (!empty($listing['seller_image'])): ?><img src="<?= uploaded_asset($listing['seller_image']) ?>" alt="<?= Security::e($listing['seller_name']) ?>"><?php else: ?><span><?= strtoupper(substr((string) $listing['seller_name'], 0, 1)) ?></span><?php endif; ?></div>
                <div><strong><?= Security::e($listing['seller_name']) ?></strong><span><?= Security::e($listing['seller_city'] ?: 'Location not added') ?></span></div>
            </div>
            <?php if ($isOwnListing): ?>
                <div class="alert alert-info mb-0">This is your listing. Buyers can message you from here.</div>
            <?php elseif (auth_check('user')): ?>
                <form class="seller-contact-box" method="post" action="<?= url('/marketplace/' . $listing['id'] . '/contact') ?>">
                    <?= csrf_field() ?>
                    <textarea class="form-control" name="body" rows="4" required>Hello, I am interested in this book. Is it still available?</textarea>
                    <button class="btn btn-primary">Contact Seller</button>
                </form>
            <?php else: ?>
                <a class="btn btn-primary" href="<?= url('/login') ?>">Login to Contact Seller</a>
            <?php endif; ?>
        </div>
    </div>
</section>
