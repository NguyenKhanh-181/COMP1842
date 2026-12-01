<div class="jokes-layout">

    <aside class="topic-list" aria-label="Categories">
        <h2>Categories</h2>
        <ul>
            <li>
                <a href="jokes.php" class="<?=!$categoryId ? 'current' : ''?>">
                    <span>😂 All jokes</span>
                </a>
            </li>
            <?php foreach ($categories as $category): ?>
                <li>
                    <a href="jokes.php?category=<?=$category['id']?>" class="<?=$categoryId == $category['id'] ? 'current' : ''?>">
                        <span><?=htmlspecialchars(($category['icon'] ?: '😂') . ' ' . $category['name'])?></span>
                        <span class="count"><?=$category['jokecount']?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <section class="feed">
        <div class="feed-head">
            <div>
                <h1>
                    <?php if ($currentCategory): ?>
                        <?=htmlspecialchars(($currentCategory['icon'] ?: '😂') . ' ' . $currentCategory['name'])?>
                    <?php else: ?>
                        All jokes
                    <?php endif; ?>
                </h1>
                <p>
                    <?=$totalJokes?> <?=$totalJokes == 1 ? 'joke has' : 'jokes have'?> been submitted
                    <?=$currentCategory ? 'in this category' : 'to the Internet Joke Database'?>.
                    <?php if ($totalPages > 1): ?>Page <?=$page?> of <?=$totalPages?>.<?php endif; ?>
                </p>
            </div>
            <?php if ($auth->isLoggedIn()): ?>
                <a class="btn btn-primary" href="addjoke.php<?=$categoryId ? '?category=' . $categoryId : ''?>">Add a joke</a>
            <?php endif; ?>
        </div>

        <?php if (empty($jokes)): ?>
            <div class="empty">
                <p>No jokes here yet.
                <?php if ($auth->isLoggedIn()): ?>
                    <a href="addjoke.php<?=$categoryId ? '?category=' . $categoryId : ''?>">Add the first one</a>.
                <?php else: ?>
                    <a href="login.php">Log in</a> to add the first one.
                <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <?php foreach ($jokes as $joke): ?>
            <article class="joke">
                <span class="avatar avatar-<?=(int)$joke['authorid'] % 4?>" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($joke['username'] ?? '?', 0, 1)))?></span>

                <div class="joke-body">
                    <div class="bubble <?=$joke['type'] === 'meme' ? 'bubble-meme' : ''?>">
                        <?php if ($joke['type'] === 'meme' && $joke['image']): ?>
                            <img src="images/<?=htmlspecialchars($joke['image'])?>" alt="<?=htmlspecialchars($joke['joketext'] ?: 'Meme')?>" loading="lazy">
                        <?php endif; ?>
                        <?php if (trim($joke['joketext'] ?? '') !== ''): ?>
                            <p><?=nl2br(htmlspecialchars($joke['joketext']))?></p>
                        <?php endif; ?>
                    </div>

                    <footer class="joke-meta">
                        <strong><?=htmlspecialchars($joke['username'] ?? 'former member')?></strong>
                        <time datetime="<?=htmlspecialchars($joke['jokedate'])?>"><?=date('j M Y', strtotime($joke['jokedate']))?></time>
                        <?php if ($joke['categoryname']): ?>
                            <a class="tag" href="jokes.php?category=<?=$joke['categoryid']?>"><?=htmlspecialchars(($joke['categoryicon'] ?: '😂') . ' ' . $joke['categoryname'])?></a>
                        <?php else: ?>
                            <span class="tag tag-muted">Uncategorised</span>
                        <?php endif; ?>

                        <?php if ($auth->canManageJoke($joke)): ?>
                            <span class="joke-actions">
                                <a class="btn btn-mini" href="editjoke.php?id=<?=$joke['id']?>">Edit</a>
                                <form action="deletejoke.php" method="post" onsubmit="return confirm('Delete this joke?');">
                                    <?=$auth->csrfField()?>
                                    <input type="hidden" name="id" value="<?=$joke['id']?>">
                                    <button type="submit" class="btn btn-mini btn-danger">Delete</button>
                                </form>
                            </span>
                        <?php endif; ?>
                    </footer>
                </div>
            </article>
        <?php endforeach; ?>

        <?php include __DIR__ . '/pagination.html.php'; ?>
    </section>

</div>
