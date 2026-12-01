<div class="panel panel-narrow">
    <h1>Register</h1>
    <p>Make an account to add your own jokes and memes.</p>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <p>Please fix these first:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?=htmlspecialchars($error)?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <?=$auth->csrfField()?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?=htmlspecialchars($user['username'])?>" maxlength="50" required autofocus>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($user['email'])?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="6" autocomplete="new-password" required>
        <p class="hint">At least 6 characters.</p>

        <label for="confirm">Repeat password</label>
        <input type="password" id="confirm" name="confirm" minlength="6" autocomplete="new-password" required>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create account</button>
        </div>
    </form>

    <p class="hint">Already have an account? <a href="login.php">Log in</a>.</p>
</div>
