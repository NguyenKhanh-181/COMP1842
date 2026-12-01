<?php
// Admin sends a reply to a contact message
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'includes/databaseconnection.php';

    $contactTable = new DatabaseTable($pdo, 'contact', 'id');
    $reply = trim($_POST['reply'] ?? '');

    // The reply column is TEXT (max 65,535 bytes): a longer reply is not saved
    if (strlen($reply) <= 65535) {
        $contactTable->update([
            'id'    => $_POST['id'],
            'reply' => $reply
        ]);
    }
}

header('location: contact.php');
exit;
