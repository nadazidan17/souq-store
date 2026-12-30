<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="auth-layout">
    <div class="card form-card">
        <h1>Sign in</h1>
        <p class="muted small">Use a demo account from the README, or create your own.</p>

        <?php if (isset($errors['email'])): ?>
            <div class="flash flash-bad"><?= e($errors['email']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('login')) ?>">
            <?= Csrf::field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <label class="field">
                <span>Email</span>
                <input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
            </label>

            <label class="field">
                <span>Password</span>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>

            <button class="button full" type="submit">Sign in</button>
        </form>

        <p class="muted small">No account? <a class="link" href="<?= e(url('register')) ?>">Create one</a>.</p>
    </div>

    <aside class="card demo-card">
        <h2>Demo accounts</h2>
        <p class="small">Both accounts are created by the seed data, with hashed passwords.</p>
        <dl class="demo-list">
            <div><dt>Customer</dt><dd>customer@souq.test<br>Customer1234!</dd></div>
            <div><dt>Admin</dt><dd>admin@souq.test<br>Admin1234!</dd></div>
        </dl>
    </aside>
</section>
