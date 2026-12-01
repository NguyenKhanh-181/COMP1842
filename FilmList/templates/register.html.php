<div class="form-card form-card-narrow ticket-form">
    <h2 class="form-title">Register</h2>
    <p class="hint">Make a free account to write and edit your own reviews.</p>

    <form method="post" action="register.php" class="form-stack">
        <?=$auth->csrfField()?>

        <?php if (!empty($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?=htmlspecialchars($user['username'])?>" maxlength="50" required autofocus>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($user['email'])?>" required>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" autocomplete="new-password" required>
            <p class="hint">At least 6 characters.</p>
        </div>

        <div class="field">
            <label for="confirm">Repeat password</label>
            <input type="password" id="confirm" name="confirm" minlength="6" autocomplete="new-password" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-block">Create account</button>
        </div>
    </form>

    <p class="form-switch">Already have an account? <a href="login.php">Log in</a></p>
</div>
