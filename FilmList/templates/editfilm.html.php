<div class="page-head">
    <div>
        <h2 class="page-title">Edit Film</h2>
        <p class="page-sub"><?=htmlspecialchars($film['title'] ?? '')?></p>
    </div>
    <a class="btn btn-light" href="film.php?id=<?=htmlspecialchars($film['id'])?>">View film page</a>
</div>

<div class="form-card form-card-wide">
    <form method="post">
        <?=$auth->csrfField()?>
        <input type="hidden" name="id" value="<?=htmlspecialchars($film['id'])?>">
        <?php include __DIR__ . '/filmfields.html.php'; ?>

        <div class="form-actions form-actions-end">
            <a href="adminfilms.php" class="btn btn-outline">Back to Manage Films</a>
            <button type="submit" class="btn btn-primary">Update Film</button>
        </div>
    </form>
</div>
