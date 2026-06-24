<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>Books Moderation</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <?php foreach ($books as $book): ?><div class="list-tile"><strong><?= Security::e($book['title']) ?> - <?= Security::e($book['author_name']) ?></strong><form method="post" action="<?= url('/admin/books/moderate/' . $book['id']) ?>"><?= csrf_field() ?><select class="form-select form-select-sm" name="status"><option <?= $book['status'] === 'pending' ? 'selected' : '' ?>>pending</option><option <?= $book['status'] === 'published' ? 'selected' : '' ?>>published</option><option <?= $book['status'] === 'rejected' ? 'selected' : '' ?>>rejected</option></select><button class="btn btn-sm btn-primary">Save</button></form></div><?php endforeach; ?>
</section>
