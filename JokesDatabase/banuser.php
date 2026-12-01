<?php
// Admin bans or unbans a user
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id === $auth->getUserId()) {
        $auth->setFlash('You cannot ban your own account.');
    } else {
        try {
            include 'includes/databaseconnection.php';

            $usersTable = new UserTable($pdo);
            $user = $usersTable->findById($id);

            if ($user) {
                // The button sends banned=1 (Ban) or banned=0 (Unban)
                $ban = ($_POST['banned'] ?? '') === '1';
                $usersTable->setBanned($id, $ban);
                $auth->setFlash('User "' . $user['username'] . '" ' . ($ban ? 'banned.' : 'unbanned.'));
            }

        } catch (PDOException $e) {
            $auth->setFlash(databaseErrorMessage($e));
        }
    }
}

header('location: adminusers.php');
exit;
