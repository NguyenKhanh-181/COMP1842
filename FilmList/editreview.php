<?php
include 'includes/init.php';

$auth->requireLogin();

try {
    include 'includes/databaseconnection.php';

    $reviewsTable = new ReviewTable($pdo);

    $review = $reviewsTable->findWithReviewer((int)($_POST['id'] ?? ($_GET['id'] ?? 0)));

    if (!$review) {
        $title = 'Review not found';
        $output = 'This review does not exist. <a href="reviews.php">Back to reviews</a>';
        include 'templates/layout.html.php';
        exit;
    }

    // Check the permission FIRST, before showing or saving anything
    if (!$auth->canManageReview($review)) {
        $auth->showAccessDenied('You can only edit your own reviews.');
    }

    if (isset($_POST['reviewtext'])) {

        $text = trim($_POST['reviewtext']);
        $review['reviewtext'] = $text;   // keep what was typed if there is an error

        if ($text === '') {
            $error = 'The review cannot be empty.';
        } elseif (strlen($text) > 65535) {
            $error = 'The review is too long.';
        } else {
            $reviewsTable->update([
                'id'         => $review['id'],
                'reviewtext' => $text
            ]);

            header('location: reviews.php');
            exit;
        }
    }

    $title = 'Edit Review';

    ob_start();
    include 'templates/editreview.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
