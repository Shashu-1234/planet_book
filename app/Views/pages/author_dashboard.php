<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="dashboard-menu-wrap">
        <div class="dropdown">
            <button class="dashboard-menu-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open author menu">
                <span></span><span></span><span></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end dashboard-menu">
                <a class="dropdown-item" href="<?= url('/author/publish') ?>">Publish Book</a>
                <a class="dropdown-item" href="<?= url('/author/books') ?>">Published Books</a>
                <a class="dropdown-item" href="<?= url('/author/reviews') ?>">Reviews</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?= url('/author/profile') ?>">Edit Profile</a>
                <a class="dropdown-item" href="<?= url('/logout') ?>">Logout</a>
            </div>
        </div>
    </div>
    <div class="dashboard-profile">
        <div class="profile-avatar">
            <?php if (!empty($author['profile_image'])): ?><img src="<?= uploaded_asset($author['profile_image']) ?>" alt="<?= Security::e($author['name']) ?>"><?php else: ?><span><?= strtoupper(substr((string) $author['name'], 0, 1)) ?></span><?php endif; ?>
        </div>
        <div><span class="section-kicker">Author account</span><h1><?= Security::e($author['name']) ?> Dashboard</h1><?php if (!empty($author['bio'])): ?><p><?= Security::e($author['bio']) ?></p><?php endif; ?></div>
    </div>
    <div class="stats-grid my-4">
        <div class="stat"><span>Followers</span><strong><?= (int) $followers ?></strong></div>
        <div class="stat"><span>Patron Support</span><strong>Rs. <?= number_format((float) $support, 2) ?></strong></div>
        <div class="stat"><span>Books</span><strong><?= (int) $bookCount ?></strong></div>
    </div>
</section>
