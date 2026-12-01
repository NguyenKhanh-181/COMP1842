<div class="page-head">
    <div>
        <h2 class="page-title">Add Film</h2>
        <p class="page-sub">The new film appears in Now Showing on the Home page</p>
    </div>
</div>

<div class="form-card form-card-wide">
    <form method="post">
        <?=$auth->csrfField()?>
        <?php include __DIR__ . '/filmfields.html.php'; ?>

        <div class="form-actions form-actions-end">
            <a href="adminfilms.php" class="btn btn-outline">Back to Manage Films</a>
            <button type="submit" class="btn btn-primary">Add Film</button>
        </div>
    </form>
</div>
