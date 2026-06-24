<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Admin</span><h1>Website Settings</h1></div><a class="btn btn-outline-primary" href="<?= url('/admin') ?>">Dashboard</a></div>
    <form class="narrow-form" method="post" action="<?= url('/admin/settings') ?>"><?= csrf_field() ?><?php foreach ($settings as $setting): ?><label class="form-label mb-0"><?= Security::e($setting['setting_key']) ?></label><textarea class="form-control" name="settings[<?= Security::e($setting['setting_key']) ?>]" rows="2"><?= Security::e($setting['setting_value']) ?></textarea><?php endforeach; ?><button class="btn btn-primary">Save Settings</button></form>
</section>
