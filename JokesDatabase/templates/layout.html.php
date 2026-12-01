<?php
// Which page are we on? (used to highlight the menu)
$page = basename($_SERVER['SCRIPT_NAME']);

if (!function_exists('navClass')) {
    function navClass($page, $files)
    {
        return in_array($page, $files) ? 'active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=htmlspecialchars($title ?? 'Internet Joke Database')?> | IJDB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="jokes.css?v=<?=filemtime(__DIR__ . '/../jokes.css')?>">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">
            <span class="logo-mark">IJDB</span>
            <span class="logo-text">Internet Joke Database</span>
        </a>

        <nav class="main-nav" aria-label="Main menu">
            <a href="index.php" class="<?=navClass($page, ['index.php'])?>">Home</a>
            <a href="jokes.php" class="<?=navClass($page, ['jokes.php', 'editjoke.php'])?>">Jokes</a>

            <?php if ($auth->isLoggedIn()): ?>
                <a href="addjoke.php" class="<?=navClass($page, ['addjoke.php'])?>">Add a joke</a>
            <?php endif; ?>

            <?php if ($auth->isAdmin()): ?>
                <a href="admincategories.php" class="<?=navClass($page, ['admincategories.php', 'addcategory.php', 'editcategory.php'])?>">Categories</a>
                <a href="adminusers.php" class="<?=navClass($page, ['adminusers.php', 'adduser.php', 'edituser.php'])?>">Users</a>
                <a href="admincontact.php" class="<?=navClass($page, ['admincontact.php'])?>">Inbox</a>
            <?php else: ?>
                <a href="contact.php" class="<?=navClass($page, ['contact.php'])?>">Contact</a>
            <?php endif; ?>
        </nav>

        <div class="account">
            <?php if ($auth->isLoggedIn()): ?>
                <span class="who">
                    <span class="avatar avatar-sm avatar-<?=$auth->getUserId() % 4?>" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($auth->getUsername(), 0, 1)))?></span>
                    <?=htmlspecialchars($auth->getUsername())?>
                    <span class="role role-<?=htmlspecialchars($auth->getRole())?>"><?=htmlspecialchars($auth->getRole())?></span>
                </span>
                <a href="logout.php" class="btn btn-small">Log out</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-small <?=navClass($page, ['login.php'])?>">Log in</a>
                <a href="register.php" class="btn btn-small btn-primary">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="site-main">
    <?php $flash = $auth->getFlash(); ?>
    <?php if ($flash !== ''): ?>
        <div class="flash" role="status"><?=htmlspecialchars($flash)?></div>
    <?php endif; ?>

    <?=$output?>
</main>

<footer class="site-footer">
    <p>&copy; <?=date('Y')?> Internet Joke Database. Laugh responsibly.</p>
</footer>

</body>
</html>
