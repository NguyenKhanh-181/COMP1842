<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $usersTable = new UserTable($pdo);
    $users = $usersTable->findAllWithCount();

    $title = 'Manage Users';

    ob_start();
    include 'templates/adminusers.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
