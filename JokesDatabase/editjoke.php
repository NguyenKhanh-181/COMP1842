<?php
include 'includes/init.php';

$auth->requireLogin();

try {
    include 'includes/databaseconnection.php';
    include 'includes/imagefunction.php';

    $jokesTable = new JokeTable($pdo);
    $categoriesTable = new CategoryTable($pdo);

    $id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
    $original = $jokesTable->findById($id);

    if (!$original) {
        $title = 'Joke not found';
        $output = '<div class="panel"><h2>Joke not found</h2><p><a href="jokes.php">Back to jokes</a></p></div>';
        include 'templates/layout.html.php';
        exit;
    }

    // Check permission BEFORE showing or saving anything
    if (!$auth->canManageJoke($original)) {
        $auth->showAccessDenied('You can only edit your own jokes.');
    }

    $errors = [];
    $joke = $original;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $joke['joketext']   = $_POST['joketext'] ?? '';
        $joke['type']       = ($_POST['type'] ?? 'joke') === 'meme' ? 'meme' : 'joke';
        $joke['categoryid'] = (int)($_POST['categoryid'] ?? 0);
        $pickedImage        = $_POST['image'] ?? '';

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
            } elseif ($pickedImage !== '' && in_array($pickedImage, getMemeImages())) {
                $image = $pickedImage;
            } elseif ($original['type'] === 'meme' && $original['image']) {
                $image = $original['image'];   // keep the old picture
            } else {
                $errors[] = 'Please pick a meme picture or upload your own.';
            }
        }

        if (empty($errors)) {
            $jokesTable->update([
                'id'         => $id,
                'joketext'   => $text,
                'image'      => $image,
                'type'       => $joke['type'],
                'categoryid' => $joke['categoryid']
            ]);

            $auth->setFlash('Changes saved ✏️');
            header('location: jokes.php?category=' . $joke['categoryid']);
            exit;
        }
    }

    $categories = $categoriesTable->findAllWithCount();
    $memeImages = getMemeImages();

    $title = 'Edit joke';

    ob_start();
    include 'templates/editjoke.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = databaseErrorMessage($e);
}

include 'templates/layout.html.php';
