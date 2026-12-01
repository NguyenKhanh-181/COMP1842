<div class="page-head">
    <div>
        <h2 class="page-title">Edit User</h2>
        <p class="page-sub"><?=htmlspecialchars($user['username'] ?? '')?></p>
    </div>
</div>

<div class="form-card">
    <form method="post" class="form-stack">
        <?=$auth->csrfField()?>
        <input type="hidden" name="id" value="<?=htmlspecialchars($user['id'])?>">

        <?php if (!empty($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" value="<?=htmlspecialchars($user['username'] ?? '')?>">
        </div>

        <div class="field">
            <label for="password">New password</label>
            <input type="password" id="password" name="password" minlength="6" autocomplete="new-password">
            <p class="hint">Leave empty to keep the old password.</p>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($user['email'] ?? '')?>">
        </div>

        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="user" <?=($user['role'] ?? 'user') === 'user' ? 'selected' : ''?>>User: writes reviews, edits and deletes own reviews</option>
                <option value="admin" <?=($user['role'] ?? '') === 'admin' ? 'selected' : ''?>>Admin: manages films, users, reviews and messages</option>
            </select>
            <?php if ($isMe): ?>
                <p class="hint">This is your own account, so it must stay admin.</p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="adminusers.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
