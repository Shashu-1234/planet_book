<?php use App\Core\Security; ?>
<?php
    $registered = (int) ($event['registered'] ?? 0);
    $capacity = (int) ($event['capacity'] ?? 0);
    $isFull = $capacity > 0 && $registered >= $capacity;
    $isRegistered = (int) ($event['is_registered'] ?? 0) === 1;
?>
<section class="container py-5">
    <div class="event-confirm">
        <div>
            <span class="section-kicker"><?= Security::e($event['event_type']) ?></span>
            <h1><?= Security::e($event['title']) ?></h1>
            <p><?= Security::e($event['description']) ?></p>
            <?php if (!empty($event['author_name'])): ?><p class="event-author">Hosted by <?= Security::e($event['author_name']) ?></p><?php endif; ?>
        </div>
        <aside class="event-confirm-panel">
            <div><span>Date and Time</span><strong><?= date('d M Y, h:i A', strtotime($event['starts_at'])) ?></strong></div>
            <div><span>Seat Status</span><strong><?= $registered ?>/<?= $capacity ?> seats booked</strong></div>
            <?php if ($isRegistered): ?>
                <div class="event-status-success">You are registered for this event.</div>
                <?php if (!empty($event['meeting_url'])): ?><a class="btn btn-primary w-100" href="<?= Security::e($event['meeting_url']) ?>" target="_blank" rel="noopener">Join Event</a><?php endif; ?>
            <?php elseif ($isFull): ?>
                <button class="btn btn-outline-secondary w-100" disabled>Event Full</button>
            <?php else: ?>
                <form method="post" action="<?= url('/events/register/' . $event['id']) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-primary w-100">Confirm Registration</button>
                </form>
            <?php endif; ?>
            <a class="btn btn-outline-primary w-100" href="<?= url('/events') ?>">Back to Events</a>
        </aside>
    </div>
</section>
