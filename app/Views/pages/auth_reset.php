<section class="auth-shell">
    <form class="auth-card" method="post" action="<?= url('/reset-password/' . $token) ?>">
        <?= csrf_field() ?>
        <h1>Set New Password</h1>
        <input class="form-control" type="password" name="password" placeholder="New password" minlength="8" required>
        <input class="form-control" type="password" name="password_confirmation" placeholder="Confirm password" minlength="8" required>
        <button class="btn btn-primary w-100">Update Password</button>
    </form>
</section>
