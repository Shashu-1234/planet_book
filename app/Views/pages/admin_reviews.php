<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>Review Moderation</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <?php foreach ($reviews as $review): ?><div class="list-tile"><strong><?= Security::e($review['book_title']) ?> - <?= Security::e($review['user_name']) ?></strong><span><?= Security::e($review['review']) ?></span><form method="post" action="<?= url('/admin/reviews/moderate/' . $review['id']) ?>"><?= csrf_field() ?><select class="form-select form-select-sm" name="status"><option <?= $review['status'] === 'pending' ? 'selected' : '' ?>>pending</option><option <?= $review['status'] === 'approved' ? 'selected' : '' ?>>approved</option><option <?= $review['status'] === 'rejected' ? 'selected' : '' ?>>rejected</option></select><button class="btn btn-sm btn-primary">Save</button></form></div><?php endforeach; ?>
</section>
