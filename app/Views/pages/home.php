<?php use App\Core\Security; ?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge text-bg-light mb-3">Digital bookstore, reader, and author marketplace</span>
                <h1>Planet Book</h1>
                <p class="lead">Discover books, purchase securely, read online, publish as an author, and manage the complete platform from one polished system.</p>
                <div class="hero-actions"><a class="btn btn-light btn-lg" href="<?= url('/shop') ?>">Browse Books</a><a class="btn btn-outline-light btn-lg" href="<?= url('/register') ?>">Start Selling</a></div>
                <div class="hero-metrics">
                    <div><strong><?= count($featured) + count($latest) + count($sellerBooks) ?></strong><span>curated listings</span></div>
                    <div><strong><?= count($authors) ?></strong><span>active authors</span></div>
                    <div><strong><?= count($events) ?></strong><span>upcoming events</span></div>
                </div>
            </div>
            <div class="col-lg-6"><div class="book-stack"><span></span><span></span><span></span><span></span></div></div>
        </div>
    </div>
</section>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Browse library</span><h2>Categories</h2></div><a href="<?= url('/shop') ?>">View all</a></div>
    <div class="category-row"><?php foreach ($categories as $category): ?><a class="category-pill" href="<?= url('/shop?category=' . $category['id']) ?>"><?= Security::e($category['name']) ?><small><?= (int) $category['book_count'] ?> books</small></a><?php endforeach; ?></div>
</section>
<section class="container pb-4">
    <div class="section-title"><div><span class="section-kicker">Marketplace</span><h2>Choose How to Browse</h2></div></div>
    <nav class="marketplace-switcher" aria-label="Marketplace views">
        <a class="active" href="<?= url('/shop?view=all') ?>"><strong>All Books</strong><span>Browse both marketplaces</span></a>
        <a href="<?= url('/shop?view=published') ?>"><strong>Published</strong><span><?= count($featured) ?> author books</span></a>
        <a href="<?= url('/shop?view=second-hand') ?>"><strong>Second-Hand</strong><span><?= count($sellerBooks) ?> user listings</span></a>
    </nav>
</section>
<section class="container py-4">
    <div class="section-title"><div><span class="section-kicker">Editor picks</span><h2>Featured Books</h2></div></div>
    <div class="marketplace-grid"><?php foreach ($featured as $book): ?><?php include __DIR__ . '/../partials_book_card.php'; ?><?php endforeach; ?></div>
</section>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Second-hand marketplace</span><h2>Books Listed by Readers</h2></div><a href="<?= url('/shop?view=second-hand') ?>">View marketplace</a></div>
    <?php if (!$sellerBooks): ?><div class="empty-state">No second-hand books listed yet.</div><?php endif; ?>
    <div class="marketplace-grid"><?php foreach ($sellerBooks as $listing): ?><?php include __DIR__ . '/../partials_seller_card.php'; ?><?php endforeach; ?></div>
</section>
<section class="soft-band py-5">
    <div class="container">
        <div class="section-title"><div><span class="section-kicker">Fresh arrivals</span><h2>Latest Books</h2></div></div>
        <div class="marketplace-grid"><?php foreach ($latest as $book): ?><?php include __DIR__ . '/../partials_book_card.php'; ?><?php endforeach; ?></div>
    </div>
</section>
<section class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4"><h2>Popular Authors</h2><?php foreach ($authors as $author): ?><div class="author-list-item"><div class="author-list-avatar"><?php if (!empty($author['profile_image'])): ?><img src="<?= uploaded_asset($author['profile_image']) ?>" alt="<?= Security::e($author['name']) ?>"><?php else: ?><span><?= strtoupper(substr((string) $author['name'], 0, 1)) ?></span><?php endif; ?></div><div><strong><?= Security::e($author['name']) ?></strong><span><?= (int) $author['book_count'] ?> published books</span></div></div><?php endforeach; ?></div>
        <div class="col-lg-4"><h2>Upcoming Events</h2><?php foreach ($events as $event): ?><div class="list-tile"><strong><?= Security::e($event['title']) ?></strong><span><?= date('d M Y, h:i A', strtotime($event['starts_at'])) ?></span></div><?php endforeach; ?></div>
        <div class="col-lg-4"><h2>Top Reviews</h2><?php foreach ($reviews as $review): ?><div class="list-tile"><strong><?= (int) $review['rating'] ?> stars - <?= Security::e($review['book_title']) ?></strong><span><?= Security::e($review['review']) ?></span></div><?php endforeach; ?></div>
    </div>
</section>
