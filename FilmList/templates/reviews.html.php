<div class="page-head">
    <div>
        <h2 class="page-title">All Reviews</h2>
        <p class="page-sub"><?=$totalReviews?> <?=$totalReviews == 1 ? 'review has' : 'reviews have'?> been submitted to Review Film<?php if ($totalPages > 1): ?> &middot; Page <?=$page?> of <?=$totalPages?><?php endif; ?></p>
    </div>
    <?php if ($auth->isLoggedIn()): ?>
        <a class="btn btn-light" href="addreviews.php">+ Add Review</a>
    <?php endif; ?>
</div>

<?php if (empty($reviews)): ?>
    <div class="empty-state">
        <p>No reviews yet.</p>
        <?php if ($auth->isLoggedIn()): ?>
            <a class="btn btn-primary" href="addreviews.php">Write the first review</a>
        <?php else: ?>
            <a class="btn btn-primary" href="login.php">Log in to write a review</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="review-list">
        <?php $showFilm = true; ?>
        <?php foreach ($reviews as $review): ?>
            <?php include __DIR__ . '/reviewcard.html.php'; ?>
        <?php endforeach; ?>
    </div>

    <?php include __DIR__ . '/pagination.html.php'; ?>
<?php endif; ?>
