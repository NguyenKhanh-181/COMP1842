<?php
// Which page are we on? (used to highlight the menu)
$page = basename($_SERVER['SCRIPT_NAME']);
$active = function ($files) use ($page) {
    return in_array($page, $files) ? 'class="active"' : '';
};
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Limelight&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="reviews.css?v=<?=filemtime(__DIR__ . '/../reviews.css')?>">
        <title><?=htmlspecialchars($title)?> | Review Film</title>
    </head>
    <body>
        <header class="site-header">
            <a href="index.php" class="marquee">
                <span class="marquee-sign">Review Film</span>
            </a>

            <nav class="site-nav" aria-label="Main menu">
                <ul>
                    <li><a href="index.php" <?=$active(['index.php', 'film.php'])?>>Home</a></li>
                    <li><a href="reviews.php" <?=$active(['reviews.php', 'editreview.php'])?>>Reviews List</a></li>
                    <?php if ($auth->isLoggedIn()): ?>
                    <li><a href="addreviews.php" <?=$active(['addreviews.php'])?>>Add Review</a></li>
                    <?php endif; ?>
                    <li><a href="contact.php" <?=$active(['contact.php'])?>>Contact</a></li>
                    <?php if ($auth->isAdmin()): ?>
                    <li><a href="adminfilms.php" <?=$active(['adminfilms.php', 'addfilm.php', 'editfilmadmin.php'])?>>Manage Films</a></li>
                    <li><a href="adminusers.php" <?=$active(['adminusers.php', 'adduser.php', 'edituser.php'])?>>Manage Users</a></li>
                    <?php endif; ?>
                </ul>

                <div class="nav-account">
                    <?php if ($auth->isLoggedIn()): ?>
                        <span class="nav-user">
                            <span class="avatar avatar-sm" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($auth->getUsername(), 0, 1)))?></span>
                            <?=htmlspecialchars($auth->getUsername())?>
                            <span class="role-badge <?=$auth->isAdmin() ? 'role-admin' : ''?>"><?=htmlspecialchars(ucfirst($auth->getRole()))?></span>
                        </span>
                        <a href="logout.php" class="nav-button">Logout</a>
                    <?php else: ?>
                        <a href="login.php" <?=$active(['login.php'])?>>Login</a>
                        <a href="register.php" class="nav-button <?=$page === 'register.php' ? 'active' : ''?>">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </header>

        <main>
            <?=$output?>
        </main>

        <footer class="site-footer">
            <p>&copy; Review Film <?=date('Y')?></p>
        </footer>
    </body>
</html>
