<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>Events</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <div class="row g-4">
        <div class="col-lg-5"><h2>Create Event</h2><form class="narrow-form" method="post" action="<?= url('/admin/events') ?>"><?= csrf_field() ?><input class="form-control" name="title" placeholder="Event title" required><select class="form-select" name="author_id"><option value="">No specific author</option><?php foreach ($authors as $author): ?><option value="<?= $author['id'] ?>"><?= Security::e($author['name']) ?></option><?php endforeach; ?></select><select class="form-select" name="event_type"><option>Virtual Book Tour</option><option>Author Event</option></select><textarea class="form-control" name="description" rows="3" placeholder="Description" required></textarea><input class="form-control" type="datetime-local" name="starts_at"><input class="form-control" name="meeting_url" placeholder="Meeting URL"><input class="form-control" type="number" name="capacity" value="100"><button class="btn btn-primary">Create</button></form></div>
        <div class="col-lg-7"><h2>Event List</h2><?php foreach ($events as $event): ?><div class="list-tile"><strong><?= Security::e($event['title']) ?></strong><span><?= Security::e($event['event_type']) ?> - <?= (int) $event['registered'] ?>/<?= (int) $event['capacity'] ?> registered</span></div><?php endforeach; ?></div>
    </div>
</section>
