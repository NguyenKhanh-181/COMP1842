<?php
include 'includes/init.php';

$auth->requireAdmin();

include 'includes/databaseconnection.php';

$usersTable = new UserTable($pdo);
$users = $usersTable->findAll();

$title = 'Manage Users';

ob_start();
include 'templates/adminusers.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
