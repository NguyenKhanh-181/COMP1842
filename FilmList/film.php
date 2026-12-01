<?php
// Film information page: film.php?id=12
include 'includes/init.php';

try {
    include 'includes/databaseconnection.php';

    $filmsTable = new DatabaseTable($pdo, 'film', 'id');
    $reviewsTable = new ReviewTable($pdo);

    $film = $filmsTable->findById($_GET['id'] ?? 0);

    if (!$film) {
        $title = 'Film not found';
        $output = '<div class="notice-card"><h2>Film not found</h2>'
                . '<p>This film does not exist or has been removed.</p>'
                . '<a class="btn btn-primary" href="index.php">Back to Home</a></div>';
    } else {
        $reviews = $reviewsTable->findByFilm($film['id']);

        $title = $film['title'];

        ob_start();
        include 'templates/film.html.php';
        $output = ob_get_clean();
    }

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
