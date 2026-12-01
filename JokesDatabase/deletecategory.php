<?php
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        include 'includes/databaseconnection.php';

        $categoriesTable = new CategoryTable($pdo);
        $jokesTable = new JokeTable($pdo);

        // The jokes in this category are kept as "Uncategorised"
        $jokesTable->uncategorise((int)$_POST['id']);
        $categoriesTable->delete((int)$_POST['id']);
        $auth->setFlash('Category deleted. Its jokes are now "Uncategorised".');

    } catch (PDOException $e) {
        $auth->setFlash(databaseErrorMessage($e));
    }
}

header('location: admincategories.php');
exit;
