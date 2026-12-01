<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $contactTable = new DatabaseTable($pdo, 'contact', 'id');
    $messages = $contactTable->findAll('created_at DESC');

    $title = 'Contact Messages';

    ob_start();
    include 'templates/admincontact.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
