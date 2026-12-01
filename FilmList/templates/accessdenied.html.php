<div class="notice-card">
    <div class="notice-icon notice-icon-warn" aria-hidden="true">!</div>
    <h2>Access denied</h2>
    <p><?=htmlspecialchars($reason)?></p>
    <div class="form-actions form-actions-center">
        <?php if (!$auth->isLoggedIn()): ?>
            <a href="login.php" class="btn btn-primary">Login</a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-outline">Back to Home</a>
    </div>
</div>
