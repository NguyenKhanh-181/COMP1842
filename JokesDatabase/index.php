<?php
include 'includes/init.php';

try {
    include 'includes/databaseconnection.php';

    $jokesTable = new JokeTable($pdo);
    $categoriesTable = new CategoryTable($pdo);

    $categories = $categoriesTable->findAllWithCount();
    $randomJoke = $jokesTable->findRandomJoke();
    $memes      = $jokesTable->findLatestMemes(6);
    $totalJokes = $jokesTable->total();

    $title = 'Home';

    ob_start();
    include 'templates/home.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
