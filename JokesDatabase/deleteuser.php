<?php
include 'includes/init.php';

$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id === $auth->getUserId()) {
        $auth->setFlash('You cannot delete your own account.');
    } else {
        try {
            include 'includes/databaseconnection.php';

            $usersTable = new UserTable($pdo);
            $jokesTable = new JokeTable($pdo);

            // Their jokes stay on the site (author becomes "former member")
            $jokesTable->removeAuthor($id);
            $usersTable->delete($id);
            $auth->setFlash('User deleted.');

        } catch (PDOException $e) {
            $auth->setFlash(databaseErrorMessage($e));
        }
    }
}

header('location: adminusers.php');
exit;
