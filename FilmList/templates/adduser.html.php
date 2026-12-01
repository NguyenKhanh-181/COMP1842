<div class="page-head">
    <div>
        <h2 class="page-title">Add User</h2>
        <p class="page-sub">Create a user or another admin</p>
    </div>
</div>

<div class="form-card">
    <form method="post" class="form-stack">
        <?=$auth->csrfField()?>

        <?php if (!empty($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" value="<?=htmlspecialchars($user['username'])?>" required>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
            <p class="hint">At least 6 characters.</p>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($user['email'])?>" required>
        </div>

        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="user" <?=($user['role'] ?? 'user') === 'user' ? 'selected' : ''?>>User: writes reviews, edits and deletes own reviews</option>
                <option value="admin" <?=($user['role'] ?? '') === 'admin' ? 'selected' : ''?>>Admin: manages films, users, reviews and messages</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add User</button>
            <a href="adminusers.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
