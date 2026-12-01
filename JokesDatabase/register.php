<?php
include 'includes/init.php';

// Already logged in? No need to register
if ($auth->isLoggedIn()) {
    header('location: index.php');
    exit;
}

try {
    include 'includes/databaseconnection.php';

    $usersTable = new UserTable($pdo);

    $errors = [];
    $user = [
        'username' => trim($_POST['username'] ?? ''),
        'email'    => trim($_POST['email'] ?? '')
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $user['username'])) {
            $errors[] = 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.';
        } elseif ($usersTable->usernameTaken($user['username'])) {
            $errors[] = 'This username is already taken.';
        }
        if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        } elseif (mb_strlen($user['email']) > 100) {
            $errors[] = 'The email must be 100 characters or fewer.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'The password must have at least 6 characters.';
        } elseif ($password !== $confirm) {
            $errors[] = 'The two passwords do not match.';
        }

        if (empty($errors)) {
            // New accounts are always normal users (only an admin can make admins)
            $usersTable->createUser($user['username'], $password, $user['email'], 'user');

            // Log the new user in straight away
            $auth->startUserSession($usersTable->findByUsername($user['username']));

            $auth->setFlash('Welcome to IJDB, ' . $user['username'] . '! Your account is ready 🎉');
            header('location: index.php');
            exit;
        }
    }

    $title = 'Register';

    ob_start();
    include 'templates/register.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
