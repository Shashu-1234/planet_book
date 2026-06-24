<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>Analytics</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <div class="summary-box"><canvas id="adminChart" data-books='<?= json_encode($popularBooks) ?>' data-authors='<?= json_encode($popularAuthors) ?>'></canvas></div>
</section>
