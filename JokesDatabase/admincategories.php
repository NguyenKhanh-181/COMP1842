<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $categoriesTable = new CategoryTable($pdo);
    $categories = $categoriesTable->findAllWithCount();

    $title = 'Manage Categories';

    ob_start();
    include 'templates/admincategories.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
