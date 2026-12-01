<?php
include 'includes/init.php';

try {
    include 'includes/databaseconnection.php';

    $contactTable = new DatabaseTable($pdo, 'contact', 'id');

    if ($auth->isAdmin()) {

        $messages = $contactTable->findAll('created_at DESC');

        $title = 'Admin - Contact Messages';

        ob_start();
        include 'templates/admincontact.html.php';
        $output = ob_get_clean();

    } else {

        if (isset($_POST['name'])) {

            $name = trim($_POST['name']);
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please fill in your name, a valid email and a message.';
            } elseif (mb_strlen($name) > 100 || mb_strlen($email) > 100) {
                $error = 'Your name and email must be 100 characters or fewer.';
            } elseif (strlen($message) > 65535) {
                $error = 'Your message is too long.';
            } else {
                $contactTable->insert([
                    'name'    => $name,
                    'email'   => $email,
                    'message' => $message
                ]);

                $title = 'Message Sent';
                $output = '<div class="notice-card">'
                        . '<div class="notice-icon" aria-hidden="true">✓</div>'
                        . '<h2>Message sent</h2>'
                        . '<p>Your message has been sent successfully! Thanks for getting in touch.</p>'
                        . '<a class="btn btn-primary" href="index.php">Back to Home</a>'
                        . '</div>';
            }
        }

        if (!isset($output)) {
            $title = 'Contact Us';

            ob_start();
            include 'templates/contact.html.php';
            $output = ob_get_clean();
        }
    }

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
