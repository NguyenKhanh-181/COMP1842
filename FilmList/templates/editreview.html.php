<div class="page-head">
    <div>
        <h2 class="page-title">Edit Review</h2>
        <p class="page-sub">Review by <?=htmlspecialchars($review['reviewername'] ?? 'Former member')?></p>
    </div>
</div>

<div class="form-card">
    <form method="post" class="form-stack">
        <?=$auth->csrfField()?>
        <input type="hidden" name="id" value="<?=$review['id']?>">

        <?php if (!empty($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <div class="field">
            <label for="reviewtext">Review text</label>
            <textarea name="reviewtext" id="reviewtext" rows="7" required><?=htmlspecialchars($review['reviewtext'] ?? '')?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="reviews.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
