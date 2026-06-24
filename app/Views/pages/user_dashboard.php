<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="dashboard-menu-wrap">
        <div class="dropdown">
            <button class="dashboard-menu-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open dashboard menu">
                <span></span><span></span><span></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end dashboard-menu">
                <a class="dropdown-item" href="<?= url('/reading-history') ?>">Reading History</a>
                <a class="dropdown-item" href="<?= url('/recent-orders') ?>">Recent Orders</a>
                <a class="dropdown-item" href="<?= url('/wishlist') ?>">Wish List</a>
                <a class="dropdown-item" href="<?= url('/seller-books') ?>">Your Second-Hand Listings</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?= url('/profile') ?>">Edit Profile</a>
                <a class="dropdown-item" href="<?= url('/orders') ?>">Orders</a>
            </div>
        </div>
    </div>
    <div class="dashboard-profile">
        <div class="profile-avatar">
            <?php if (!empty($user['profile_image'])): ?><img src="<?= uploaded_asset($user['profile_image']) ?>" alt="<?= Security::e($user['name']) ?>"><?php else: ?><span><?= strtoupper(substr((string) $user['name'], 0, 1)) ?></span><?php endif; ?>
        </div>
        <div><span class="section-kicker">Reader account</span><h1><?= Security::e($user['name']) ?> Dashboard</h1><?php if (!empty($user['bio'])): ?><p><?= Security::e($user['bio']) ?></p><?php endif; ?></div>
    </div>
    <div class="stats-grid my-4"><?php foreach ($stats as $label => $value): ?><div class="stat"><span><?= ucfirst($label) ?></span><strong><?= (int) $value ?></strong></div><?php endforeach; ?></div>
</section>
