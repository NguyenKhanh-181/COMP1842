<?php
// Which film is selected: after an error keep the choice, or ?film=ID from the film page
$selectedFilm = $_POST['filmid'] ?? ($_GET['film'] ?? ($films[0]['id'] ?? ''));
$selectedPoster = '';
foreach ($films as $film) {
    if ($film['id'] == $selectedFilm) {
        $selectedPoster = $film['poster'];
    }
}
?>
<div class="page-head">
    <div>
        <h2 class="page-title">Add Review</h2>
        <p class="page-sub">Tell other people what you thought about a film</p>
    </div>
</div>

<div class="form-card form-card-wide">
    <div class="form-split">
        <div class="poster-preview">
            <img id="posterPreview" src="images/<?=htmlspecialchars($selectedPoster)?>" alt="Poster of the selected film">
        </div>

        <form action="" method="post" class="form-stack">
            <?=$auth->csrfField()?>

            <?php if (!empty($error)): ?>
                <div class="form-error"><?=htmlspecialchars($error)?></div>
            <?php endif; ?>

            <div class="field">
                <label for="filmid">Film</label>
                <select name="filmid" id="filmid">
                    <?php foreach ($films as $film): ?>
                        <option value="<?=$film['id']?>" data-poster="<?=htmlspecialchars($film['poster'] ?? '')?>" <?=$film['id'] == $selectedFilm ? 'selected' : ''?>><?=htmlspecialchars($film['title'])?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <span class="field-label">Reviewer</span>
                <span class="posting-as">
                    <span class="avatar" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($auth->getUsername(), 0, 1)))?></span>
                    <?=htmlspecialchars($auth->getUsername())?>
                </span>
            </div>

            <div class="field">
                <label for="reviewtext">Your review</label>
                <textarea name="reviewtext" id="reviewtext" rows="7" placeholder="What did you like or dislike about this film?"><?=htmlspecialchars($_POST['reviewtext'] ?? '')?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Review</button>
                <a href="reviews.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
// Change the poster on the left when another film is chosen
document.getElementById('filmid').addEventListener('change', function () {
    var poster = this.options[this.selectedIndex].getAttribute('data-poster');
    document.getElementById('posterPreview').src = 'images/' + encodeURIComponent(poster);
});
</script>
