<?php
include 'includes/init.php';

$auth->requireAdmin();

include 'includes/databaseconnection.php';

$usersTable = new UserTable($pdo);

$user = ['username' => '', 'email' => '', 'role' => 'user'];

if (isset($_POST['username'])) {

    $user['username'] = trim($_POST['username']);
    $user['email'] = trim($_POST['email'] ?? '');
    // Only two roles exist; anything else typed into the form becomes "user"
    $user['role'] = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $user['username'])) {
        $error = 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.';
    } elseif ($usersTable->usernameTaken($user['username'])) {
        $error = 'This username is already taken.';
    } elseif (strlen($password) < 6) {
        $error = 'The password must have at least 6 characters.';
    } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (mb_strlen($user['email']) > 100) {
        $error = 'The email must be 100 characters or fewer.';
    } else {
        // createUser() hashes the password, the real password is never saved
        $usersTable->createUser($user['username'], $password, $user['email'], $user['role']);

        header('location: adminusers.php');
        exit();
    }
}

$title = 'Add User';

ob_start();
include 'templates/adduser.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
