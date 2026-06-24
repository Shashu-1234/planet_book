<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><h1>Wish List</h1></div>
    <?php if (!$wishlist): ?><div class="empty-state">No saved books yet.</div><?php endif; ?>
    <div class="row g-4">
        <?php foreach ($wishlist as $book): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="position-relative">
                    <?php include __DIR__ . '/../partials_book_card.php'; ?>
                    <form class="mt-2" method="post" action="<?= url('/wishlist/remove/' . $book['id']) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger w-100">Remove</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
