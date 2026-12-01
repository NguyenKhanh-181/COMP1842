<div class="form-card form-card-narrow ticket-form">
    <h2 class="form-title">Login</h2>
    <p class="hint">Log in to write and edit your reviews.</p>

    <form method="post" class="form-stack">
        <?=$auth->csrfField()?>

        <?php if (isset($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>" autofocus>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </div>
    </form>

    <p class="form-switch">No account yet? <a href="register.php">Register</a></p>
</div>
