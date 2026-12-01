<?php
include 'includes/init.php';

// Users can delete their own reviews, admin can delete any review
$auth->requireLogin();

// Only the Delete button (POST) can delete, not a typed URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: reviews.php');
    exit;
}

try {
    include 'includes/databaseconnection.php';

    $reviewsTable = new ReviewTable($pdo);
    $review = $reviewsTable->findById((int)($_POST['id'] ?? 0));

    if ($review) {
        // Check the permission FIRST, before deleting anything
        if (!$auth->canManageReview($review)) {
            $auth->showAccessDenied('You can only delete your own reviews.');
        }
        $reviewsTable->delete($review['id']);
    }

    // Go back to the film page if the button was clicked there
    if ($review && ($_POST['from'] ?? '') === 'film') {
        header('location: film.php?id=' . (int)$review['filmid']);
    } else {
        header('location: reviews.php');
    }
    exit;

} catch (PDOException $e) {
    $title = 'An error has occured';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
