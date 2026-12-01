<div class="panel panel-narrow">
    <h1>Log in</h1>

    <?php if (!empty($notice)): ?>
        <p class="notice"><?=htmlspecialchars($notice)?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="errors"><p><?=htmlspecialchars($error)?></p></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <?=$auth->csrfField()?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?=htmlspecialchars($username)?>" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Log in</button>
        </div>
    </form>

    <p class="hint">No account yet? <a href="register.php">Register here</a>.</p>
</div>
