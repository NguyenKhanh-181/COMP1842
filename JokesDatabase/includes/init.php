<?php
// Runs at the top of EVERY page.

// 1. Load a class automatically the first time it is used
//    (new JokeTable(...) -> classes/JokeTable.php)
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/../classes/' . $className . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// 1b. Unexpected errors: the details go to the PHP error log for the developer,
//    the visitor only sees a short message (no SQL, file paths or stack trace)
set_exception_handler(function (Throwable $e) {
    error_log('IJDB error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    while (ob_get_level() > 0) {
        ob_end_clean();          // drop any half-built page
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo 'Sorry, something went wrong. Please go back and try again.';
});

// Message for the pages that catch a PDOException themselves
function databaseErrorMessage(PDOException $e): string
{
    error_log('IJDB database error: ' . $e->getMessage());
    return 'Sorry, something went wrong with the database. Please try again later.';
}

// 2. Database connection (Authentication needs it to check the user)
try {
    include __DIR__ . '/databaseconnection.php';
} catch (PDOException $e) {
    http_response_code(500);
    exit('Sorry, the database is not available right now. Please try again later.');
}

// 3. One Authentication object for this request (it also starts the session
//    and loads the logged-in user again from the database)
$auth = new Authentication('IJDB_SESSION', new UserTable($pdo));

// 4. Refuse any form that was not sent from our own pages
$auth->checkCsrf();
