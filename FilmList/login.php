<?php
include 'includes/init.php';

if (isset($_POST['username'])) {

    include 'includes/databaseconnection.php';

    $usersTable = new UserTable($pdo);

    // The Authentication object checks the password hash and starts the session
    $result = $auth->login($usersTable, trim($_POST['username']), $_POST['password'] ?? '');

    if ($result === 'ok') {
        header('location: index.php');
        exit;
    } elseif ($result === 'banned') {
        $error = 'This account has been banned. Please contact the admin.';
    } else {
        $error = 'Invalid login';
    }
}

$title = 'Login';

ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
