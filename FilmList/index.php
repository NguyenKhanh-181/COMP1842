<?php
include 'includes/init.php';

try {
    include 'includes/databaseconnection.php';

    $filmsTable = new DatabaseTable($pdo, 'film', 'id');
    $reviewsTable = new ReviewTable($pdo);

    $films = $filmsTable->findAll();
    $latestReviews = $reviewsTable->findAllWithFilm(3);   // the 3 newest reviews

    $title = 'Home';

    ob_start();
    include 'templates/home.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
