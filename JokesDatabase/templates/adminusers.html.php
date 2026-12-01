<div class="page-head">
    <div>
        <h1>Users</h1>
        <p>Deleting a user keeps their jokes on the site.</p>
    </div>
    <a href="adduser.php" class="btn btn-primary">Add user</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Jokes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <span class="user-cell">
                            <span class="avatar avatar-sm avatar-<?=$user['id'] % 4?>" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($user['username'], 0, 1)))?></span>
                            <strong><?=htmlspecialchars($user['username'])?></strong>
                        </span>
                    </td>
                    <td><?=htmlspecialchars($user['email'] ?? '')?></td>
                    <td><span class="role role-<?=htmlspecialchars($user['role'])?>"><?=htmlspecialchars($user['role'])?></span></td>
                    <td>
                        <?php if (!empty($user['banned'])): ?>
                            <span class="role status-banned">banned</span>
                        <?php else: ?>
                            <span class="role status-active">active</span>
                        <?php endif; ?>
                    </td>
                    <td><?=$user['jokecount']?></td>
                    <td>
                        <div class="row-actions">
                            <a href="edituser.php?id=<?=$user['id']?>" class="btn btn-mini">Edit</a>
                            <?php if ($user['id'] == $auth->getUserId()): ?>
                                <span class="hint">This is you</span>
                            <?php else: ?>
                                <form action="banuser.php" method="post">
                                    <?=$auth->csrfField()?>
                                    <input type="hidden" name="id" value="<?=$user['id']?>">
                                    <?php if (!empty($user['banned'])): ?>
                                        <input type="hidden" name="banned" value="0">
                                        <button type="submit" class="btn btn-mini">Unban</button>
                                    <?php else: ?>
                                        <input type="hidden" name="banned" value="1">
                                        <button type="submit" class="btn btn-mini">Ban</button>
                                    <?php endif; ?>
                                </form>
                                <form action="deleteuser.php" method="post" onsubmit="return confirm('Delete this user?');">
                                    <?=$auth->csrfField()?>
                                    <input type="hidden" name="id" value="<?=$user['id']?>">
                                    <button type="submit" class="btn btn-mini btn-danger">Delete</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
