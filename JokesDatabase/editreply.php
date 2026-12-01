<?php
// Admin EDITS an existing reply (leave it empty to remove the reply)
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        include 'includes/databaseconnection.php';

        $contactTable = new DatabaseTable($pdo, 'contact', 'id');
        $reply = trim($_POST['reply'] ?? '');

        if (strlen($reply) > 65535) {
            $auth->setFlash('The reply is too long, it was not saved.');
        } else {
            $contactTable->update(['id' => (int)$_POST['id'], 'reply' => $reply === '' ? null : $reply]);
            $auth->setFlash($reply === '' ? 'Reply removed.' : 'Reply updated ✏️');
        }

    } catch (PDOException $e) {
        $auth->setFlash(databaseErrorMessage($e));
    }
}

header('location: admincontact.php');
exit;
