<?php
// Connect only once per page: init.php connects first, and the pages
// that include this file again simply reuse the same $pdo.
if (!isset($pdo)) {
    $pdo = new PDO('mysql:host=localhost;dbname=ijdb;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}
