<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $categoriesTable = new CategoryTable($pdo);

    $errors = [];
    $category = [
        'name'        => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'icon'        => trim($_POST['icon'] ?? '')
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($category['name'] === '') {
            $errors[] = 'Please enter a category name.';
        } elseif (mb_strlen($category['name']) > 100) {
            $errors[] = 'The category name must be 100 characters or fewer.';
        }
        if (mb_strlen($category['description']) > 255) {
            $errors[] = 'The description must be 255 characters or fewer.';
        }
        if (mb_strlen($category['icon']) > 10) {
            $errors[] = 'The icon should be one emoji (e.g. 🐶).';
        }

        if (empty($errors)) {
            $categoriesTable->insert($category);
            $auth->setFlash('Category "' . $category['name'] . '" added.');
            header('location: admincategories.php');
            exit;
        }
    }

    $title = 'Add Category';

    ob_start();
    include 'templates/addcategory.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
