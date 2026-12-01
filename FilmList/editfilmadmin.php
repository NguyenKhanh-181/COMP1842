<?php
include 'includes/init.php';

$auth->requireAdmin();

include 'includes/databaseconnection.php';

$filmsTable = new DatabaseTable($pdo, 'film', 'id');

if (isset($_POST['title'])) {
    // UPDATE
    $film = ['id' => $_POST['id']];
    foreach (['title', 'poster', 'releaseyear', 'duration', 'genre', 'director', 'description'] as $key) {
        $film[$key] = trim($_POST[$key] ?? '');
    }

    if ($film['title'] === '') {
        $error = 'Please enter the film title.';
    } elseif (!isValidPoster($film['poster'])) {
        $error = 'The poster must be an image file name in the images folder, e.g. Titanic.jpg';
    } elseif ($film['releaseyear'] !== '' && !ctype_digit($film['releaseyear'])) {
        $error = 'The release year must be a number, e.g. 2019';
    } elseif ($film['duration'] !== '' && !ctype_digit($film['duration'])) {
        $error = 'The duration must be a number of minutes, e.g. 120';
    } elseif ($film['releaseyear'] !== '' && ((int)$film['releaseyear'] < 1888 || (int)$film['releaseyear'] > 2100)) {
        $error = 'The release year must be between 1888 and 2100.';
    } elseif ($film['duration'] !== '' && ((int)$film['duration'] < 1 || (int)$film['duration'] > 999)) {
        $error = 'The duration must be between 1 and 999 minutes.';
    } elseif (mb_strlen($film['title']) > 255 || mb_strlen($film['poster']) > 255
              || mb_strlen($film['genre']) > 100 || mb_strlen($film['director']) > 150) {
        $error = 'Some text is too long: title and poster up to 255 characters, genre 100, director 150.';
    } elseif (strlen($film['description']) > 65535) {
        $error = 'The description is too long.';
    } else {
        $filmsTable->update([
            'id'          => $film['id'],
            'title'       => $film['title'],
            'poster'      => $film['poster'],
            'releaseyear' => emptyToNull($film['releaseyear']),
            'duration'    => emptyToNull($film['duration']),
            'genre'       => emptyToNull($film['genre']),
            'director'    => emptyToNull($film['director']),
            'description' => emptyToNull($film['description'])
        ]);

        header('location: adminfilms.php');
        exit();
    }
} else {
    // LOAD DATA
    $film = $filmsTable->findById($_GET['id'] ?? 0);

    if (!$film) {
        header('location: adminfilms.php');
        exit();
    }
}

$title = 'Edit Film';

ob_start();
include 'templates/editfilm.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
