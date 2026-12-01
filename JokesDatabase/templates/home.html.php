<section class="hero">
    <div class="hero-joke">
        <?php if ($randomJoke): ?>
            <blockquote class="bubble bubble-hero">
                <p><?=nl2br(htmlspecialchars($randomJoke['joketext'] ?? ''))?></p>
            </blockquote>
            <p class="bubble-credit">
                <span class="avatar avatar-<?=(int)$randomJoke['authorid'] % 4?>" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($randomJoke['username'] ?? '?', 0, 1)))?></span>
                <span>
                    Told by <strong><?=htmlspecialchars($randomJoke['username'] ?? 'a former member')?></strong>
                    <?php if ($randomJoke['categoryname']): ?>
                        in <a href="jokes.php?category=<?=(int)$randomJoke['categoryid']?>"><?=htmlspecialchars($randomJoke['categoryicon'] . ' ' . $randomJoke['categoryname'])?></a>
                    <?php endif; ?>
                </span>
            </p>
        <?php else: ?>
            <blockquote class="bubble bubble-hero">
                <p>No jokes yet. Be the first one to tell a joke!</p>
            </blockquote>
        <?php endif; ?>
    </div>

    <div class="hero-side">
        <h1>Internet Joke Database</h1>
        <p class="lead"><?=$totalJokes?> jokes and memes, sorted by what they are about.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="jokes.php">Browse jokes</a>
            <?php if ($auth->isLoggedIn()): ?>
                <a class="btn" href="addjoke.php">Add a joke</a>
            <?php else: ?>
                <a class="btn" href="register.php">Register to add jokes</a>
            <?php endif; ?>
        </div>
        <p class="another"><a href="index.php">Tell me another one</a></p>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Pick a topic</h2>
    <?php if (empty($categories)): ?>
        <p class="empty">There are no categories yet.</p>
    <?php else: ?>
        <div class="topic-grid">
            <?php foreach ($categories as $category): ?>
                <a class="topic" href="jokes.php?category=<?=$category['id']?>">
                    <span class="topic-icon" aria-hidden="true"><?=htmlspecialchars($category['icon'] ?: '😂')?></span>
                    <span class="topic-name"><?=htmlspecialchars($category['name'])?></span>
                    <?php if ($category['description']): ?>
                        <span class="topic-desc"><?=htmlspecialchars($category['description'])?></span>
                    <?php endif; ?>
                    <span class="topic-count"><?=$category['jokecount']?> <?=$category['jokecount'] == 1 ? 'joke' : 'jokes'?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if (!empty($memes)): ?>
<section class="section">
    <h2 class="section-title">Fresh memes</h2>
    <div class="meme-wall">
        <?php foreach ($memes as $meme): ?>
            <figure class="meme-print">
                <img src="images/<?=htmlspecialchars($meme['image'])?>" alt="<?=htmlspecialchars($meme['joketext'] ?: 'Meme')?>" loading="lazy">
                <?php if ($meme['joketext']): ?>
                    <figcaption><?=htmlspecialchars($meme['joketext'])?></figcaption>
                <?php endif; ?>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php
// Which role card should say "This is you"?
$myRole = $auth->isAdmin() ? 'admin' : ($auth->isLoggedIn() ? 'user' : 'guest');
?>
<section class="section">
    <h2 class="section-title">Who can do what</h2>
    <div class="role-grid">
        <div class="role-card <?=$myRole === 'guest' ? 'is-you' : ''?>">
            <h3>Guest</h3>
            <?php if ($myRole === 'guest'): ?><span class="you">This is you</span><?php endif; ?>
            <ul>
                <li>Read every joke and meme</li>
                <li>Filter jokes by category</li>
                <li>Send a message to the admin</li>
                <li>Register a free account</li>
            </ul>
        </div>
        <div class="role-card <?=$myRole === 'user' ? 'is-you' : ''?>">
            <h3>User</h3>
            <?php if ($myRole === 'user'): ?><span class="you">This is you</span><?php endif; ?>
            <ul>
                <li>Everything a guest can do</li>
                <li>Add jokes and memes</li>
                <li>Edit and delete your own jokes</li>
                <li>Read the admin's replies to your messages</li>
            </ul>
        </div>
        <div class="role-card <?=$myRole === 'admin' ? 'is-you' : ''?>">
            <h3>Admin</h3>
            <?php if ($myRole === 'admin'): ?><span class="you">This is you</span><?php endif; ?>
            <ul>
                <li>Everything a user can do</li>
                <li>Edit and delete any joke</li>
                <li>Add, edit and delete categories</li>
                <li>Add, edit and delete users</li>
                <li>Read and reply to contact messages</li>
            </ul>
        </div>
    </div>
</section>
