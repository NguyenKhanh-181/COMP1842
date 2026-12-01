<?php
include 'includes/init.php';

// Only logged-in users (user or admin) can add jokes
$auth->requireLogin();

try {
    include 'includes/databaseconnection.php';
    include 'includes/imagefunction.php';

    $jokesTable = new JokeTable($pdo);
    $categoriesTable = new CategoryTable($pdo);

    $errors = [];

    // Values shown in the form (kept when there is an error)
    $joke = [
        'joketext'   => $_POST['joketext'] ?? '',
        'type'       => ($_POST['type'] ?? 'joke') === 'meme' ? 'meme' : 'joke',
        'image'      => $_POST['image'] ?? '',
        'categoryid' => (int)($_POST['categoryid'] ?? ($_GET['category'] ?? 0))
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $text = trim($joke['joketext']);
        $image = null;

        if (!$categoriesTable->findById($joke['categoryid'])) {
            $errors[] = 'Please choose a category.';
        }

        if ($joke['type'] === 'joke' && $text === '') {
            $errors[] = 'Please type your joke.';
        }

        if (strlen($text) > 65535) {
            $errors[] = 'The joke text is too long.';
        }

        if ($joke['type'] === 'meme' && empty($errors)) {
            [$uploaded, $uploadError] = uploadMemeImage($_FILES['memefile'] ?? null);

            if ($uploadError) {
                $errors[] = $uploadError;
            } elseif ($uploaded) {
                $image = $uploaded;
            } elseif (in_array($joke['image'], getMemeImages())) {
                $image = $joke['image'];
            } else {
                $errors[] = 'Please pick a meme picture or upload your own.';
            }
        }

        if (empty($errors)) {
            $jokesTable->insert([
                'joketext'   => $text,
                'image'      => $image,
                'type'       => $joke['type'],
                'authorid'   => $auth->getUserId(),
                'categoryid' => $joke['categoryid'],
                'jokedate'   => date('Y-m-d')
            ]);

            $auth->setFlash('Your ' . $joke['type'] . ' has been added! 🎉');
            header('location: jokes.php?category=' . $joke['categoryid']);
            exit;
        }
    }

    $categories = $categoriesTable->findAllWithCount();
    $memeImages = getMemeImages();

    $title = 'Add a new joke';

    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
