<?php
include 'includes/init.php';

try {
    include 'includes/databaseconnection.php';

    $reviewsTable = new ReviewTable($pdo);

    /* ===== Pagination: 5 reviews on each page ===== */
    $perPage = 5;
    $totalReviews = $reviewsTable->total();
    $totalPages = max(1, (int)ceil($totalReviews / $perPage));

    // Page number from the URL (reviews.php?page=2), kept between 1 and the last page
    $page = (int)($_GET['page'] ?? 1);
    $page = max(1, min($page, $totalPages));

    // Skip the reviews of the earlier pages, then take 5
    $reviews = $reviewsTable->findAllWithFilm($perPage, ($page - 1) * $perPage);

    $pageUrl = 'reviews.php?page=';   // used by the page links

    $title = 'Review List';

    ob_start();
    include 'templates/reviews.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
