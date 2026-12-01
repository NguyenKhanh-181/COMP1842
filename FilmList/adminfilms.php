<?php
include 'includes/init.php';

$auth->requireAdmin();

include 'includes/databaseconnection.php';

$filmsTable = new DatabaseTable($pdo, 'film', 'id');
$films = $filmsTable->findAll();

$title = 'Manage Films';

ob_start();
include 'templates/adminfilms.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
