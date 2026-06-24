<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><h1>Reading History</h1></div>
    <?php if (!$history): ?><div class="empty-state">No reading history yet.</div><?php endif; ?>
    <?php foreach ($history as $row): ?>
        <div class="list-tile">
            <strong><?= Security::e($row['title']) ?></strong>
            <span>Last page <?= (int) $row['last_page'] ?> - <?= (int) $row['progress_percent'] ?>% complete</span>
            <a class="btn btn-sm btn-outline-primary" href="<?= url('/read/' . $row['book_id']) ?>">Continue Reading</a>
        </div>
    <?php endforeach; ?>
</section>
