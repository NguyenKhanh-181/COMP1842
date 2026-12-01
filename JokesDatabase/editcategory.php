<?php
include 'includes/init.php';

$auth->requireAdmin();

try {
    include 'includes/databaseconnection.php';

    $categoriesTable = new CategoryTable($pdo);

    $id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
    $category = $categoriesTable->findById($id);

    if (!$category) {
        header('location: admincategories.php');
        exit;
    }

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $category['name']        = trim($_POST['name'] ?? '');
        $category['description'] = trim($_POST['description'] ?? '');
        $category['icon']        = trim($_POST['icon'] ?? '');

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
            $categoriesTable->update([
                'id'          => $id,
                'name'        => $category['name'],
                'description' => $category['description'],
                'icon'        => $category['icon']
            ]);
            $auth->setFlash('Category updated.');
            header('location: admincategories.php');
            exit;
        }
    }

    $title = 'Edit Category';

    ob_start();
    include 'templates/editcategory.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
