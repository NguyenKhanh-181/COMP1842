<?php
// Helpers for meme images (stored in the images/ folder)

// Images that users can pick from (top level of images/)
function getMemeImages()
{
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $images = [];
    foreach (scandir(__DIR__ . '/../images') as $file) {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($extension, $allowed)) {
            $images[] = $file;
        }
    }
    return $images;
}

// Save an uploaded meme into images/uploads/
// Returns [filename, error] - filename is null when nothing was uploaded
function uploadMemeImage($file)
{
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'The upload failed, please try again.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, 'The image must be smaller than 2MB.'];
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed) || @getimagesize($file['tmp_name']) === false) {
        return [null, 'Only JPG, PNG, GIF or WEBP images are allowed.'];
    }

    $folder = __DIR__ . '/../images/uploads/';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $newName = 'meme_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], $folder . $newName)) {
        return [null, 'The image could not be saved.'];
    }
    return ['uploads/' . $newName, null];
}
