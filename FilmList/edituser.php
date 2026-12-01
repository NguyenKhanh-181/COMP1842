<?php
include 'includes/init.php';

$auth->requireAdmin();

include 'includes/databaseconnection.php';

$usersTable = new UserTable($pdo);

$id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
$user = $usersTable->findById($id);

if (!$user) {
    header('location: adminusers.php');
    exit();
}

// Is the admin editing their own account?
$isMe = ($id === $auth->getUserId());

if (isset($_POST['username'])) {

    $user['username'] = trim($_POST['username']);
    $user['email'] = trim($_POST['email'] ?? '');
    $user['role'] = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
    $newPassword = $_POST['password'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $user['username'])) {
        $error = 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.';
    } elseif ($usersTable->usernameTaken($user['username'], $id)) {
        $error = 'This username is already taken.';
    } elseif ($newPassword !== '' && strlen($newPassword) < 6) {
        $error = 'The new password must have at least 6 characters.';
    } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (mb_strlen($user['email']) > 100) {
        $error = 'The email must be 100 characters or fewer.';
    } elseif ($isMe && $user['role'] !== 'admin') {
        // Otherwise the site could end up with no admin at all
        $error = 'You cannot remove your own admin role.';
    } else {
        $usersTable->update([
            'id'       => $id,
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role']
        ]);

        // Only change the password when the admin typed a new one
        if ($newPassword !== '') {
            $usersTable->changePassword($id, $newPassword);
        }

        // Reviews are linked by user ID, so a rename needs no extra work.
        // Only the name shown in the menu has to be updated.
        if ($isMe) {
            $auth->updateUsername($user['username']);
        }

        header('location: adminusers.php');
        exit();
    }
}

$title = 'Edit User';

ob_start();
include 'templates/edituser.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
