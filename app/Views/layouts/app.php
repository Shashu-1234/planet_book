<?php
use App\Core\Security;

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if (str_ends_with($scriptDir, '/public')) {
    $scriptDir = substr($scriptDir, 0, -7) ?: '/';
}
if ($scriptDir && str_starts_with($requestPath, $scriptDir)) {
    $requestPath = substr($requestPath, strlen($scriptDir)) ?: '/';
}
$requestPath = '/' . trim($requestPath, '/');
$requestPath = $requestPath === '/' ? '/' : rtrim($requestPath, '/');
$showBack = $requestPath !== '/' && !in_array($requestPath, ['/messages', '/read'], true);
$homeTarget = '/';
if (auth_check('admin')) {
    $homeTarget = '/admin';
} elseif (auth_check('author')) {
    $homeTarget = '/author';
} elseif (auth_check('user')) {
    $homeTarget = '/dashboard';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Security::e(($title ?? '') ? $title . ' | ' . config('name') : config('name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url($homeTarget) ?>">Planet Book</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <?php if (auth_check('admin')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/books') ?>">Books</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/events') ?>">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/reviews') ?>">Reviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/analytics') ?>">Analytics</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/users') ?>">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/authors') ?>">Authors</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/orders') ?>">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/settings') ?>">Settings</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/admin/contacts') ?>">Contacts</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/shop') ?>">Shop</a></li>
                    <?php if (auth_check('user')): ?><li class="nav-item"><a class="nav-link" href="<?= url('/seller-books') ?>">Sell Books</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/events') ?>">Events</a></li>
                    <?php if (auth_check('user') || auth_check('author')): ?><li class="nav-item"><a class="nav-link" href="<?= url('/messages') ?>">Messages</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/about') ?>">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/contact') ?>">Contact</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <?php if (auth_check()): ?>
                    <a class="btn btn-sm btn-outline-dark account-chip" href="<?= url($_SESSION['role'] === 'admin' ? '/admin' : ($_SESSION['role'] === 'author' ? '/author' : '/dashboard')) ?>">
                        <?php if (!empty($_SESSION['profile_image'])): ?><img src="<?= uploaded_asset($_SESSION['profile_image']) ?>" alt=""><?php endif; ?>
                        <span><?= Security::e($_SESSION['name'] ?? 'Dashboard') ?></span>
                    </a>
                    <?php if (auth_check('user')): ?><a class="btn btn-sm btn-outline-primary" href="<?= url('/cart') ?>">Cart</a><?php endif; ?>
                    <a class="btn btn-sm btn-dark" href="<?= url('/logout') ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-dark" href="<?= url('/login') ?>">Login</a>
                    <a class="btn btn-sm btn-primary" href="<?= url('/register') ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main>
    <?php foreach ($_SESSION['flash'] ?? [] as $flash): ?>
        <div class="container mt-3"><div class="alert alert-<?= Security::e($flash['type']) ?>"><?= Security::e($flash['message']) ?></div></div>
    <?php endforeach; unset($_SESSION['flash']); ?>
    <?php if ($showBack): ?>
        <div class="container pt-3">
            <button class="btn btn-sm btn-outline-secondary back-button" type="button" onclick="if (history.length > 1) { history.back(); } else { window.location.href='<?= url('/') ?>'; }">Back</button>
        </div>
    <?php endif; ?>
    <?php require $viewFile; ?>
</main>
<footer class="footer py-5 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
        <div><strong>Planet Book</strong><p class="mb-0 text-muted">Buy, sell, read, review, and meet authors online.</p></div>
        <?php if (!auth_check('admin')): ?><a class="btn btn-primary" href="<?= url('/contact') ?>">Contact Support</a><?php endif; ?>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
