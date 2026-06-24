<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title">
        <div><span class="section-kicker">Live sessions</span><h1>Virtual Book Events</h1></div>
    </div>
    <div class="row g-4">
        <?php foreach($events as $event): ?>
            <?php
                $isRegistered = (int) ($event['is_registered'] ?? 0) === 1;
                $registered = (int) ($event['registered_count'] ?? 0);
                $capacity = (int) ($event['capacity'] ?? 0);
                $isFull = $capacity > 0 && $registered >= $capacity;
            ?>
            <div class="col-md-6 col-xl-4">
                <article class="event-card">
                    <span><?= Security::e($event['event_type']) ?></span>
                    <h2><?= Security::e($event['title']) ?></h2>
                    <p><?= Security::e($event['description']) ?></p>
                    <?php if (!empty($event['author_name'])): ?><p class="event-author">Hosted by <?= Security::e($event['author_name']) ?></p><?php endif; ?>
                    <div class="event-meta">
                        <strong><?= date('d M Y, h:i A', strtotime($event['starts_at'])) ?></strong>
                        <small><?= $registered ?>/<?= $capacity ?> seats booked</small>
                    </div>
                    <div class="event-actions">
                        <?php if ($isRegistered): ?>
                            <?php if (!empty($event['meeting_url'])): ?>
                                <a class="btn btn-primary" href="<?= Security::e($event['meeting_url']) ?>" target="_blank" rel="noopener">Join Event</a>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary" disabled>Join link pending</button>
                            <?php endif; ?>
                            <span class="event-badge">Registered</span>
                        <?php elseif (auth_check('user')): ?>
                            <?php if ($isFull): ?>
                                <button class="btn btn-primary" disabled>Event Full</button>
                            <?php else: ?>
                                <a class="btn btn-primary" href="<?= url('/events/register/'.$event['id']) ?>">Register to Join</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a class="btn btn-primary" href="<?= url('/login') ?>">Login to Join</a>
                            <a class="btn btn-outline-primary" href="<?= url('/register') ?>">Create Account</a>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>
