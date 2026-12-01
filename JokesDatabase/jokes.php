<?php
include 'includes/init.php';

try {
    include 'includes/databaseconnection.php';

    $jokesTable = new JokeTable($pdo);
    $categoriesTable = new CategoryTable($pdo);

    // ?category=ID shows only the jokes of that category
    $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
    $currentCategory = $categoryId ? $categoriesTable->findById($categoryId) : null;
    if (!$currentCategory) {
        $categoryId = 0;
    }

    $categories = $categoriesTable->findAllWithCount();
    $totalJokes = $categoryId ? $jokesTable->total('categoryid', $categoryId) : $jokesTable->total();

    /* ===== Pagination: 5 jokes on each page ===== */
    $perPage = 5;
    $totalPages = max(1, (int)ceil($totalJokes / $perPage));

    // Page number from the URL (jokes.php?page=2), kept between 1 and the last page
    $page = (int)($_GET['page'] ?? 1);
    $page = max(1, min($page, $totalPages));

    // Skip the jokes of the earlier pages, then take 5
    $jokes = $jokesTable->findAllWithDetails($categoryId, $perPage, ($page - 1) * $perPage);

    // Page links keep the chosen category (jokes.php?category=2&page=3)
    $pageUrl = 'jokes.php?' . ($categoryId ? 'category=' . $categoryId . '&' : '') . 'page=';

    $title = $currentCategory ? $currentCategory['name'] . ' jokes' : 'Joke List';

    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
