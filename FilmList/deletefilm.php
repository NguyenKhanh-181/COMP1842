<?php
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: adminfilms.php');
    exit;
}

include 'includes/databaseconnection.php';

try {
    $filmsTable = new DatabaseTable($pdo, 'film', 'id');
    $reviewsTable = new ReviewTable($pdo);

    // First the reviews of this film, then the film itself
    $reviewsTable->deleteWhere('filmid', $_POST['id']);
    $filmsTable->delete($_POST['id']);

    header('location: adminfilms.php');
    exit;

} catch (PDOException $e) {
    echo databaseErrorMessage($e);
}
