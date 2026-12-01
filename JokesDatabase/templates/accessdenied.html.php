<div class="panel panel-narrow denied">
    <p class="denied-icon" aria-hidden="true">🚫</p>
    <h1>Access denied</h1>
    <p><?=htmlspecialchars($reason)?></p>
    <div class="form-actions">
        <a class="btn" href="index.php">Back to home</a>
        <?php if (!$auth->isLoggedIn()): ?>
            <a class="btn btn-primary" href="login.php">Log in</a>
        <?php endif; ?>
    </div>
</div>
