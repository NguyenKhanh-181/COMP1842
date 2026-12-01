<div class="panel panel-form">
    <h1>Edit user</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?=htmlspecialchars($error)?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <?=$auth->csrfField()?>
        <input type="hidden" name="id" value="<?=$user['id']?>">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" value="<?=htmlspecialchars($user['username'])?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($user['email'] ?? '')?>" required>

        <label for="password">New password</label>
        <input type="password" id="password" name="password" minlength="6" autocomplete="new-password">
        <p class="hint">Leave empty to keep the current password.</p>

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="user" <?=$user['role'] === 'user' ? 'selected' : ''?>>User: adds jokes, manages own jokes</option>
            <option value="admin" <?=$user['role'] === 'admin' ? 'selected' : ''?>>Admin: manages everything</option>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="adminusers.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
