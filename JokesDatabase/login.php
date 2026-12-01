<?php
include 'includes/init.php';

if ($auth->isLoggedIn()) {
    header('location: index.php');
    exit;
}

$username = '';

if (isset($_POST['username'])) {
    try {
        include 'includes/databaseconnection.php';

        $usersTable = new UserTable($pdo);
        $username = trim($_POST['username']);

        // The Authentication object checks the password hash and starts the session
        $result = $auth->login($usersTable, $username, $_POST['password'] ?? '');

        if ($result === 'ok') {
            $auth->setFlash('Welcome back, ' . $auth->getUsername() . '! 👋');
            header('location: index.php');
            exit;
        } elseif ($result === 'banned') {
            $error = 'This account has been banned. Please contact the admin.';
        } else {
            $error = 'Wrong username or password.';
        }

    } catch (PDOException $e) {
        $error = databaseErrorMessage($e);
    }
}

if (isset($_GET['required'])) {
    $notice = 'Please log in first to continue.';
}

$title = 'Login';

ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
