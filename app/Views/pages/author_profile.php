<?php use App\Core\Security; ?>
<section class="container py-5">
    <h1>Author Profile</h1>
    <form class="narrow-form" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input class="form-control" name="name" value="<?= Security::e($author['name']) ?>" required>
        <input class="form-control" name="contact_number" value="<?= Security::e($author['contact_number']) ?>" placeholder="Contact number">
        <input class="form-control" name="city" value="<?= Security::e($author['city']) ?>" placeholder="City">
        <textarea class="form-control" name="bio" rows="5" placeholder="Author bio"><?= Security::e($author['bio']) ?></textarea>
        <input class="form-control" type="file" name="profile_image" accept="image/*">
        <button class="btn btn-primary">Save Profile</button>
    </form>
</section>
