<div class="page-head">
    <div>
        <h2 class="page-title">Manage Users</h2>
        <p class="page-sub"><?=count($users)?> <?=count($users) == 1 ? 'account' : 'accounts'?></p>
    </div>
    <a class="btn btn-light" href="adduser.php">+ Add New User</a>
</div>

<div class="data-card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="col-actions">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <span class="user-cell">
                                <span class="avatar" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($user['username'] ?? '?', 0, 1)))?></span>
                                <strong><?=htmlspecialchars($user['username'] ?? '')?></strong>
                            </span>
                        </td>
                        <td class="muted"><?=htmlspecialchars($user['email'] ?? '')?></td>
                        <td>
                            <span class="role-badge <?=($user['role'] ?? '') === 'admin' ? 'role-admin' : ''?>"><?=htmlspecialchars(ucfirst($user['role'] ?? 'user'))?></span>
                        </td>
                        <td>
                            <?php if (!empty($user['banned'])): ?>
                                <span class="role-badge status-banned">Banned</span>
                            <?php else: ?>
                                <span class="role-badge">Active</span>
                            <?php endif; ?>
                        </td>
                        <td class="col-actions">
                            <div class="row-actions">
                                <a href="edituser.php?id=<?=$user['id']?>" class="btn btn-small btn-outline">Edit</a>
                                <?php if ((int)$user['id'] !== $auth->getUserId()): ?>
                                    <form action="banuser.php" method="post">
                                        <?=$auth->csrfField()?>
                                        <input type="hidden" name="id" value="<?=$user['id']?>">
                                        <?php if (!empty($user['banned'])): ?>
                                            <input type="hidden" name="banned" value="0">
                                            <button type="submit" class="btn btn-small btn-outline">Unban</button>
                                        <?php else: ?>
                                            <input type="hidden" name="banned" value="1">
                                            <button type="submit" class="btn btn-small btn-outline">Ban</button>
                                        <?php endif; ?>
                                    </form>
                                    <form action="deleteuser.php" method="post">
                                        <?=$auth->csrfField()?>
                                        <input type="hidden" name="id" value="<?=$user['id']?>">
                                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span class="you-tag">You</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
