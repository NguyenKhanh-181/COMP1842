<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $usersTable = new UserTable($pdo);

    $errors = [];
    $user = [
        'username' => trim($_POST['username'] ?? ''),
        'email'    => trim($_POST['email'] ?? ''),
        'role'     => ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user'
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';

        if ($user['username'] === '') {
            $errors[] = 'Please enter a username.';
        } elseif (mb_strlen($user['username']) > 50) {
            $errors[] = 'The username must be 50 characters or fewer.';
        } elseif ($usersTable->usernameTaken($user['username'])) {
            $errors[] = 'This username is already taken.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'The password must have at least 6 characters.';
        }
        if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        } elseif (mb_strlen($user['email']) > 100) {
            $errors[] = 'The email must be 100 characters or fewer.';
        }

        if (empty($errors)) {
            $usersTable->createUser($user['username'], $password, $user['email'], $user['role']);
            $auth->setFlash('User "' . $user['username'] . '" created.');
            header('location: adminusers.php');
            exit;
        }
    }

    $title = 'Add User';

    ob_start();
    include 'templates/adduser.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
