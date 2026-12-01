<section class="now-showing">
    <div class="section-head">
        <h2 class="page-title">Now Showing</h2>
        <p class="page-sub"><?=count($films)?> films on screen. Pick a poster to see the film and its reviews.</p>
    </div>

    <div class="slider">
        <div class="slide-track">

            <?php foreach ($films as $film): ?>
                <a class="slide" href="film.php?id=<?=$film['id']?>" title="<?=htmlspecialchars($film['title'])?>">
                    <img src="images/<?=htmlspecialchars($film['poster'])?>" alt="<?=htmlspecialchars($film['title'])?>">
                    <span class="slide-caption"><?=htmlspecialchars($film['title'])?></span>
                </a>
            <?php endforeach; ?>

            <?php foreach ($films as $film): ?>
                <a class="slide" href="film.php?id=<?=$film['id']?>" title="<?=htmlspecialchars($film['title'])?>" tabindex="-1" aria-hidden="true">
                    <img src="images/<?=htmlspecialchars($film['poster'])?>" alt="">
                    <span class="slide-caption"><?=htmlspecialchars($film['title'])?></span>
                </a>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<section class="home-reviews">
    <div class="page-head">
        <div>
            <h2 class="page-title">Latest Reviews</h2>
            <p class="page-sub">What people are saying after the lights came up</p>
        </div>
        <a class="btn btn-light" href="reviews.php">All reviews</a>
    </div>

    <?php if (empty($latestReviews)): ?>
        <div class="empty-state"><p>No reviews yet.</p></div>
    <?php else: ?>
        <div class="review-list">
            <?php $showFilm = true; ?>
            <?php foreach ($latestReviews as $review): ?>
                <?php include __DIR__ . '/reviewcard.html.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$auth->isLoggedIn()): ?>
        <div class="join-strip">
            <p><strong>Seen a film lately?</strong> Make a free account and add your own review.</p>
            <div class="join-actions">
                <a class="btn btn-primary" href="register.php">Register</a>
                <a class="btn btn-light" href="login.php">Login</a>
            </div>
        </div>
    <?php endif; ?>
</section>
