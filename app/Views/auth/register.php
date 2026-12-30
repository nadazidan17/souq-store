<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="auth-layout">
    <div class="card form-card">
        <h1>Create an account</h1>
        <p class="muted small">New accounts are customers. The admin role is set in the database.</p>

        <form method="post" action="<?= e(url('register')) ?>">
            <?= Csrf::field() ?>

            <label class="field">
                <span>Name</span>
                <input type="text" name="name" value="<?= e($values['name']) ?>" autocomplete="name" required>
                <?php if (isset($errors['name'])): ?><em class="error"><?= e($errors['name']) ?></em><?php endif; ?>
            </label>

            <label class="field">
                <span>Email</span>
                <input type="email" name="email" value="<?= e($values['email']) ?>" autocomplete="email" required>
                <?php if (isset($errors['email'])): ?><em class="error"><?= e($errors['email']) ?></em><?php endif; ?>
            </label>

            <label class="field">
                <span>Password</span>
                <input type="password" name="password" autocomplete="new-password" minlength="8" required>
                <?php if (isset($errors['password'])): ?><em class="error"><?= e($errors['password']) ?></em><?php endif; ?>
            </label>

            <button class="button full" type="submit">Create account</button>
        </form>

        <p class="muted small">Already registered? <a class="link" href="<?= e(url('login')) ?>">Sign in</a>.</p>
    </div>
</section>
