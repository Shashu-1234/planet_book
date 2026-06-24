<?php use App\Core\Security; ?>
<?php $view = in_array($_GET['view'] ?? 'all', ['all', 'published', 'second-hand'], true) ? ($_GET['view'] ?? 'all') : 'all'; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Book marketplace</span><h1>Shop Books</h1></div></div>
    <form class="filter-bar mb-4">
        <input type="hidden" name="view" value="<?= Security::e($view) ?>">
        <input class="form-control" name="q" placeholder="Search title, author, description" value="<?= Security::e($_GET['q'] ?? '') ?>">
        <select class="form-select" name="category"><option value="">All categories</option><?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>" <?= (int)($_GET['category'] ?? 0)===(int)$category['id']?'selected':'' ?>><?= Security::e($category['name']) ?></option><?php endforeach; ?></select>
        <select class="form-select" name="sort"><option value="latest">Latest</option><option value="price" <?= ($_GET['sort'] ?? '') === 'price' ? 'selected' : '' ?>>Price</option><option value="rating" <?= ($_GET['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Rating</option></select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <nav class="marketplace-switcher" aria-label="Marketplace views">
        <a class="<?= $view === 'all' ? 'active' : '' ?>" href="<?= url('/shop?view=all') ?>"><strong>All Books</strong><span>Browse both marketplaces</span></a>
        <a class="<?= $view === 'published' ? 'active' : '' ?>" href="<?= url('/shop?view=published') ?>"><strong>Published</strong><span><?= count($books) ?> author books</span></a>
        <a class="<?= $view === 'second-hand' ? 'active' : '' ?>" href="<?= url('/shop?view=second-hand') ?>"><strong>Second-Hand</strong><span><?= count($sellerBooks) ?> user listings</span></a>
    </nav>

    <?php if ($view === 'all' || $view === 'published'): ?>
        <div class="section-title mt-5"><div><span class="section-kicker">Author books</span><h2>Published Books</h2></div><?php if ($view === 'all'): ?><a href="<?= url('/shop?view=published') ?>">View all published</a><?php endif; ?></div>
        <?php if (!$books): ?><div class="empty-state">No author-published books found.</div><?php endif; ?>
        <div class="marketplace-grid"><?php foreach ($view === 'all' ? array_slice($books, 0, 4) : $books as $book): ?><?php include __DIR__ . '/../partials_book_card.php'; ?><?php endforeach; ?></div>
    <?php endif; ?>

    <?php if ($view === 'all' || $view === 'second-hand'): ?>
        <div class="section-title mt-5"><div><span class="section-kicker">Second-hand marketplace</span><h2>Books Listed by Users</h2></div><?php if ($view === 'all'): ?><a href="<?= url('/shop?view=second-hand') ?>">View all second-hand</a><?php endif; ?></div>
        <?php if (!$sellerBooks): ?><div class="empty-state">No second-hand books found.</div><?php endif; ?>
        <div class="marketplace-grid"><?php foreach ($view === 'all' ? array_slice($sellerBooks, 0, 4) : $sellerBooks as $listing): ?><?php include __DIR__ . '/../partials_seller_card.php'; ?><?php endforeach; ?></div>
    <?php endif; ?>
</section>
