<section class="film-hero">
    <div class="film-hero-bg" style="background-image: url('images/<?=htmlspecialchars(rawurlencode($film['poster'] ?? ''))?>');" aria-hidden="true"></div>

    <div class="film-hero-poster">
        <img src="images/<?=htmlspecialchars($film['poster'] ?? '')?>" alt="<?=htmlspecialchars($film['title'])?> poster">
    </div>

    <div class="film-hero-info">
        <a class="back-link" href="index.php">&larr; Back to Now Showing</a>

        <h2 class="film-title"><?=htmlspecialchars($film['title'])?></h2>

        <ul class="film-facts">
            <?php if (!empty($film['releaseyear'])): ?>
                <li><?=htmlspecialchars($film['releaseyear'])?></li>
            <?php endif; ?>
            <?php if (!empty($film['duration'])): ?>
                <li><?=htmlspecialchars(formatDuration($film['duration']))?></li>
            <?php endif; ?>
            <?php if (!empty($film['genre'])): ?>
                <?php foreach (explode(',', $film['genre']) as $genre): ?>
                    <li class="genre"><?=htmlspecialchars(trim($genre))?></li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>

        <?php if (!empty($film['director'])): ?>
            <p class="film-director">Directed by <strong><?=htmlspecialchars($film['director'])?></strong></p>
        <?php endif; ?>

        <?php if (!empty($film['description'])): ?>
            <p class="film-description"><?=nl2br(htmlspecialchars($film['description']))?></p>
        <?php else: ?>
            <p class="film-description muted-light">No description has been added for this film yet.</p>
        <?php endif; ?>

        <div class="film-actions">
            <?php if ($auth->isLoggedIn()): ?>
                <a class="btn btn-primary" href="addreviews.php?film=<?=$film['id']?>">Write a review</a>
            <?php else: ?>
                <a class="btn btn-primary" href="login.php">Log in to write a review</a>
            <?php endif; ?>
            <?php if ($auth->isAdmin()): ?>
                <a class="btn btn-ghost-light" href="editfilmadmin.php?id=<?=$film['id']?>">Edit film</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="film-reviews">
    <div class="page-head">
        <div>
            <h2 class="page-title">Reviews</h2>
            <p class="page-sub">
                <?=count($reviews)?> <?=count($reviews) == 1 ? 'review' : 'reviews'?> for <?=htmlspecialchars($film['title'])?>
            </p>
        </div>
    </div>

    <?php if (empty($reviews)): ?>
        <div class="empty-state">
            <p>Nobody has reviewed this film yet.</p>
            <?php if ($auth->isLoggedIn()): ?>
                <a class="btn btn-primary" href="addreviews.php?film=<?=$film['id']?>">Be the first to review it</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="review-list">
            <?php $showFilm = false; ?>
            <?php foreach ($reviews as $review): ?>
                <?php include __DIR__ . '/reviewcard.html.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
