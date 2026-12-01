<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $usersTable = new UserTable($pdo);

    $id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
    $user = $usersTable->findById($id);

    if (!$user) {
        header('location: adminusers.php');
        exit;
    }

    $errors = [];
    $isMe = ($id === $auth->getUserId());

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user['username'] = trim($_POST['username'] ?? '');
        $user['email']    = trim($_POST['email'] ?? '');
        $user['role']     = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $newPassword      = $_POST['password'] ?? '';

        if ($user['username'] === '') {
            $errors[] = 'Please enter a username.';
        } elseif (mb_strlen($user['username']) > 50) {
            $errors[] = 'The username must be 50 characters or fewer.';
        } elseif ($usersTable->usernameTaken($user['username'], $id)) {
            $errors[] = 'This username is already taken.';
        }
        if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        } elseif (mb_strlen($user['email']) > 100) {
            $errors[] = 'The email must be 100 characters or fewer.';
        }
        if ($newPassword !== '' && strlen($newPassword) < 6) {
            $errors[] = 'The new password must have at least 6 characters.';
        }
        if ($isMe && $user['role'] !== 'admin') {
            $errors[] = 'You cannot remove your own admin role.';
        }

        if (empty($errors)) {
            $usersTable->update([
                'id'       => $id,
                'username' => $user['username'],
                'email'    => $user['email'],
                'role'     => $user['role']
            ]);

            // Only change the password when admin typed a new one
            if ($newPassword !== '') {
                $usersTable->changePassword($id, $newPassword);
            }

            if ($isMe) {
                $auth->updateUsername($user['username']);
            }

            $auth->setFlash('User "' . $user['username'] . '" updated.');
            header('location: adminusers.php');
            exit;
        }
    }

    $title = 'Edit User';

    ob_start();
    include 'templates/edituser.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
