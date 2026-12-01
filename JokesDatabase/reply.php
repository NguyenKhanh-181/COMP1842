<?php
// Admin sends a NEW reply to a contact message
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        include 'includes/databaseconnection.php';

        $contactTable = new DatabaseTable($pdo, 'contact', 'id');
        $reply = trim($_POST['reply'] ?? '');

        if (strlen($reply) > 65535) {
            $auth->setFlash('The reply is too long, nothing was sent.');
        } elseif ($reply !== '') {
            $contactTable->update(['id' => (int)$_POST['id'], 'reply' => $reply]);
            $auth->setFlash('Reply sent 💬');
        } else {
            $auth->setFlash('The reply was empty, nothing was sent.');
        }

    } catch (PDOException $e) {
        $auth->setFlash(databaseErrorMessage($e));
    }
}

header('location: admincontact.php');
exit;
