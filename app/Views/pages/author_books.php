<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><h1>Published Books</h1><a class="btn btn-primary" href="<?= url('/author/publish') ?>">Publish Book</a></div>
    <?php if (!$books): ?><div class="empty-state">No books submitted yet.</div><?php endif; ?>
    <?php foreach ($books as $book): ?>
        <div class="list-tile">
            <strong><?= Security::e($book['title']) ?> - <?= Security::e($book['status']) ?></strong>
            <span><?= Security::e($book['category_name'] ?? 'Uncategorized') ?> - Rs. <?= number_format((float) $book['price'], 2) ?></span>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="<?= url('/author/books/edit/' . $book['id']) ?>">Edit</a>
                <form method="post" action="<?= url('/author/books/delete/' . $book['id']) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
            </div>
        </div>
    <?php endforeach; ?>
</section>
