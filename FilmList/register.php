<?php
include 'includes/init.php';

// Already logged in? No need to register
if ($auth->isLoggedIn()) {
    header('location: index.php');
    exit;
}

include 'includes/databaseconnection.php';

$usersTable = new UserTable($pdo);

$user = ['username' => '', 'email' => ''];

if (isset($_POST['username'])) {

    $user['username'] = trim($_POST['username']);
    $user['email'] = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $user['username'])) {
        $error = 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.';
    } elseif ($usersTable->usernameTaken($user['username'])) {
        $error = 'This username is already taken.';
    } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (mb_strlen($user['email']) > 100) {
        $error = 'The email must be 100 characters or fewer.';
    } elseif (strlen($password) < 6) {
        $error = 'The password must have at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'The two passwords do not match.';
    } else {
        // New accounts are always normal users (only an admin can make admins)
        $usersTable->createUser($user['username'], $password, $user['email'], 'user');

        // Log the new user in straight away
        $auth->startUserSession($usersTable->findByUsername($user['username']));

        header('location: index.php');
        exit;
    }
}

$title = 'Register';

ob_start();
include 'templates/register.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
