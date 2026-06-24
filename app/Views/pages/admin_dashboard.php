<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title">
        <div><span class="section-kicker">Admin overview</span><h1>Dashboard</h1></div>
    </div>
    <div class="stats-grid my-4">
        <?php foreach ($stats as $label => $value): ?>
            <div class="stat"><span><?= ucfirst($label) ?></span><strong><?= $label === 'revenue' ? 'Rs. ' . number_format((float) $value, 2) : (int) $value ?></strong></div>
        <?php endforeach; ?>
    </div>
</section>
