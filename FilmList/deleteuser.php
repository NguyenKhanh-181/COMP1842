<?php
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    // Admin cannot delete their own account
    if ($id !== $auth->getUserId()) {
        include 'includes/databaseconnection.php';

        $usersTable = new UserTable($pdo);

        // The database keeps their reviews and sets review.userid to NULL
        // (ON DELETE SET NULL), so they show as "Former member"
        // and nobody can take them over by registering the same name.
        $usersTable->delete($id);
    }
}

header('location: adminusers.php');
exit();
