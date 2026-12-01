<?php
// Admin bans or unbans a user
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    // Admin cannot ban their own account
    if ($id !== $auth->getUserId()) {
        include 'includes/databaseconnection.php';

        $usersTable = new UserTable($pdo);

        if ($usersTable->findById($id)) {
            // The button sends banned=1 (Ban) or banned=0 (Unban)
            $usersTable->setBanned($id, ($_POST['banned'] ?? '') === '1');
        }
    }
}

header('location: adminusers.php');
exit();
