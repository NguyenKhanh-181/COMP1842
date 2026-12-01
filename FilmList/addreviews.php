<?php
include 'includes/init.php';

// Only logged-in users can write reviews
$auth->requireLogin();

try {
    include 'includes/databaseconnection.php';

    $filmsTable = new DatabaseTable($pdo, 'film', 'id');
    $reviewsTable = new ReviewTable($pdo);

    if (isset($_POST['reviewtext'])) {

        $text = trim($_POST['reviewtext']);
        $filmId = (int)($_POST['filmid'] ?? 0);

        if ($text === '' || !$filmsTable->findById($filmId)) {
            $error = 'Please choose a film and write your review.';
        } elseif (strlen($text) > 65535) {
            $error = 'Your review is too long.';
        } else {
            // The reviewer is always the logged-in user (nobody can post as someone else)
            $reviewsTable->insert([
                'reviewtext'   => $text,
                'userid'       => $auth->getUserId(),
                'filmid'       => $filmId,
                'reviewdate'   => date('Y-m-d')
            ]);

            header('location: reviews.php');
            exit;
        }
    }

    $films = $filmsTable->findAll('title');

    $title = 'Add a new review';

    ob_start();
    include 'templates/addreviews.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
