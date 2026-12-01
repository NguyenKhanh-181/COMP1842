<?php
include 'includes/init.php';

$auth->requireLogin();

// Deleting only works with the form (POST), not by typing a URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: jokes.php');
    exit;
}

try {
    include 'includes/databaseconnection.php';

    $jokesTable = new JokeTable($pdo);
    $joke = $jokesTable->findById((int)($_POST['id'] ?? 0));

    if ($joke) {
        // Users can delete their own jokes, admin can delete any joke
        if (!$auth->canManageJoke($joke)) {
            $auth->showAccessDenied('You can only delete your own jokes.');
        }
        $jokesTable->delete($joke['id']);
        $auth->setFlash('Joke deleted 🗑️');
    }

    header('location: jokes.php');
    exit;

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
