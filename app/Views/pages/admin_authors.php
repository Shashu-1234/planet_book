<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>Author Management</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <?php foreach ($managedAuthors as $author): ?><div class="list-tile"><strong><?= Security::e($author['name']) ?></strong><span><?= Security::e($author['email']) ?></span><form method="post" action="<?= url('/admin/authors/status/' . $author['id']) ?>"><?= csrf_field() ?><select class="form-select form-select-sm" name="status"><option <?= $author['status'] === 'active' ? 'selected' : '' ?>>active</option><option <?= $author['status'] === 'blocked' ? 'selected' : '' ?>>blocked</option></select><button class="btn btn-sm btn-primary">Save</button></form></div><?php endforeach; ?>
</section>
