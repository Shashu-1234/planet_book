<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>User Management</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <?php foreach ($users as $user): ?><div class="list-tile"><strong><?= Security::e($user['name']) ?></strong><span><?= Security::e($user['email']) ?></span><form method="post" action="<?= url('/admin/users/status/' . $user['id']) ?>"><?= csrf_field() ?><select class="form-select form-select-sm" name="status"><option <?= $user['status'] === 'active' ? 'selected' : '' ?>>active</option><option <?= $user['status'] === 'blocked' ? 'selected' : '' ?>>blocked</option></select><button class="btn btn-sm btn-primary">Save</button></form></div><?php endforeach; ?>
</section>
