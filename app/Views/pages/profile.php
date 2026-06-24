<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><div><span class="section-kicker">Account</span><h1>Profile</h1></div></div>
    <div class="profile-layout">
        <aside class="profile-card">
            <div class="profile-avatar">
                <?php if (!empty($user['profile_image'])): ?><img src="<?= uploaded_asset($user['profile_image']) ?>" alt="<?= Security::e($user['name']) ?>"><?php else: ?><span><?= strtoupper(substr((string) $user['name'], 0, 1)) ?></span><?php endif; ?>
            </div>
            <strong><?= Security::e($user['name']) ?></strong>
            <span><?= Security::e($user['email']) ?></span>
            <?php if (!empty($user['city'])): ?><small><?= Security::e($user['city']) ?></small><?php endif; ?>
        </aside>
        <form class="narrow-form" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input class="form-control" name="name" value="<?= Security::e($user['name']) ?>" required>
            <input class="form-control" name="contact_number" value="<?= Security::e($user['contact_number']) ?>" placeholder="Contact number">
            <input class="form-control" name="city" value="<?= Security::e($user['city']) ?>" placeholder="City">
            <textarea class="form-control" name="bio" rows="4" placeholder="Bio"><?= Security::e($user['bio']) ?></textarea>
            <input class="form-control" type="file" name="profile_image" accept="image/*">
            <button class="btn btn-primary">Save Profile</button>
        </form>
    </div>
</section>
