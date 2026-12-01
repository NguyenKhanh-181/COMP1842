<?php
include 'includes/init.php';

// Admin reads messages in the inbox instead
if ($auth->isAdmin()) {
    header('location: admincontact.php');
    exit;
}

try {
    include 'includes/databaseconnection.php';

    $contactTable = new DatabaseTable($pdo, 'contact', 'id');
    $usersTable = new UserTable($pdo);

    $errors = [];
    $form = [
        'name'    => trim($_POST['name'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'message' => trim($_POST['message'] ?? '')
    ];

    // Logged-in users: fill in their name/email and show their old messages
    $myEmail = '';
    if ($auth->isLoggedIn()) {
        $me = $usersTable->findById($auth->getUserId());
        $myEmail = $me['email'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $form['name']  = $me['username'] ?? '';
            $form['email'] = $myEmail;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($form['name'] === '') {
            $errors[] = 'Please enter your name.';
        } elseif (mb_strlen($form['name']) > 100) {
            $errors[] = 'Your name must be 100 characters or fewer.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        } elseif (mb_strlen($form['email']) > 100) {
            $errors[] = 'Your email must be 100 characters or fewer.';
        }
        if ($form['message'] === '') {
            $errors[] = 'Please write a message.';
        } elseif (strlen($form['message']) > 65535) {
            $errors[] = 'Your message is too long.';
        }

        if (empty($errors)) {
            $contactTable->insert([
                'name'    => $form['name'],
                'email'   => $form['email'],
                'message' => $form['message']
            ]);
            $auth->setFlash('Thanks! Your message has been sent 📬');
            header('location: contact.php');
            exit;
        }
    }

    $myMessages = $myEmail ? $contactTable->find('email', $myEmail, 'created_at DESC') : [];

    $title = 'Contact Us';

    ob_start();
    include 'templates/contact.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
