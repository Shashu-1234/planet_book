<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title">
        <div><span class="section-kicker">Admin inbox</span><h1>Contact Submissions</h1></div>
        <a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a>
    </div>
    <?php if (!$messages): ?><div class="empty-state">No contact submissions yet.</div><?php endif; ?>
    <?php foreach ($messages as $message): ?>
        <article class="list-tile contact-message <?= (int) $message['is_read'] ? '' : 'unread' ?>">
            <div>
                <strong><?= Security::e($message['title']) ?></strong>
                <span><?= Security::e($message['body']) ?></span>
                <small><?= date('d M Y, h:i A', strtotime($message['created_at'])) ?></small>
            </div>
            <?php if (!(int) $message['is_read']): ?>
                <form method="post" action="<?= url('/admin/contacts/read/' . $message['id']) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-primary">Mark Read</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>
