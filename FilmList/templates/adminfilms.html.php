<div class="page-head">
    <div>
        <h2 class="page-title">Manage Films</h2>
        <p class="page-sub"><?=count($films)?> <?=count($films) == 1 ? 'film' : 'films'?> in Now Showing. Deleting a film also deletes its reviews.</p>
    </div>
    <a class="btn btn-light" href="addfilm.php">+ Add New Film</a>
</div>

<?php if (empty($films)): ?>
    <div class="empty-state">
        <p>There are no films yet.</p>
        <a class="btn btn-primary" href="addfilm.php">Add the first film</a>
    </div>
<?php endif; ?>

<div class="film-grid">
    <?php foreach ($films as $film): ?>
        <article class="film-card">
            <a href="film.php?id=<?=$film['id']?>" class="film-card-poster">
                <img src="images/<?=htmlspecialchars($film['poster'] ?? '')?>" alt="<?=htmlspecialchars($film['title'])?> poster">
            </a>
            <div class="film-card-body">
                <h3 class="film-card-title"><?=htmlspecialchars($film['title'])?></h3>
                <p class="film-card-meta">
                    <?=htmlspecialchars(implode(' / ', array_filter([$film['releaseyear'] ?? '', formatDuration($film['duration'] ?? null)])))?>
                </p>
                <?php if (!empty($film['genre'])): ?>
                    <p class="film-card-genre"><?=htmlspecialchars($film['genre'])?></p>
                <?php endif; ?>

                <div class="film-card-actions">
                    <a href="editfilmadmin.php?id=<?=$film['id']?>" class="btn btn-small btn-outline">Edit</a>
                    <form action="deletefilm.php" method="post">
                        <?=$auth->csrfField()?>
                        <input type="hidden" name="id" value="<?=$film['id']?>">
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
