<?php
// One review card. Used by reviews.html.php and film.html.php
// Needs: $review, $showFilm (true = show poster + film title)
?>
<article class="review-card <?=$showFilm ? '' : 'no-poster'?>">
    <?php if ($showFilm): ?>
        <a class="review-poster" href="film.php?id=<?=$review['filmid']?>">
            <img src="images/<?=htmlspecialchars($review['poster'] ?? '')?>" alt="<?=htmlspecialchars($review['title'])?> poster">
        </a>
    <?php endif; ?>

    <div class="review-body">
        <div class="review-top">
            <?php if ($showFilm): ?>
                <a class="review-film" href="film.php?id=<?=$review['filmid']?>"><?=htmlspecialchars($review['title'])?></a>
            <?php endif; ?>
            <?php if (!empty($review['reviewdate'])): ?>
                <time class="review-date" datetime="<?=htmlspecialchars($review['reviewdate'])?>"><?=date('j M Y', strtotime($review['reviewdate']))?></time>
            <?php endif; ?>
        </div>

        <p class="review-text"><?=nl2br(htmlspecialchars($review['reviewtext'] ?? ''))?></p>

        <div class="review-foot">
            <span class="reviewer">
                <span class="avatar" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($review['reviewername'] ?? '?', 0, 1)))?></span>
                <?=htmlspecialchars($review['reviewername'] ?? 'Former member')?>
            </span>

            <?php if ($auth->canManageReview($review)): ?>
                <div class="review-actions">
                    <a class="btn btn-small btn-outline" href="editreview.php?id=<?=$review['id']?>">Edit</a>
                    <form action="deletereview.php" method="post">
                        <?=$auth->csrfField()?>
                        <input type="hidden" name="id" value="<?=$review['id']?>">
                        <?php if (!$showFilm): ?>
                            <input type="hidden" name="from" value="film">
                        <?php endif; ?>
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</article>
