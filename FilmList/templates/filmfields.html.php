<?php
// Shared fields for Add Film and Edit Film. Needs $film.
?>
<div class="form-split">
    <div class="poster-preview">
        <img id="posterPreview" src="images/<?=htmlspecialchars($film['poster'] ?? '')?>" alt="Poster preview"
             onerror="this.classList.add('is-missing')" onload="this.classList.remove('is-missing')">
        <p class="hint">Poster preview</p>
    </div>

    <div class="form-stack">
        <?php if (!empty($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="255" value="<?=htmlspecialchars($film['title'] ?? '')?>" required>
        </div>

        <div class="field">
            <label for="poster">Poster file name</label>
            <input type="text" id="poster" name="poster" maxlength="255" value="<?=htmlspecialchars($film['poster'] ?? '')?>" placeholder="e.g. Titanic.jpg">
            <p class="hint">The image must be in the images folder.</p>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="releaseyear">Release year</label>
                <input type="number" id="releaseyear" name="releaseyear" value="<?=htmlspecialchars($film['releaseyear'] ?? '')?>" min="1888" max="2100" placeholder="e.g. 2019">
            </div>
            <div class="field">
                <label for="duration">Duration (minutes)</label>
                <input type="number" id="duration" name="duration" value="<?=htmlspecialchars($film['duration'] ?? '')?>" min="1" max="999" placeholder="e.g. 120">
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="genre">Genre</label>
                <input type="text" id="genre" name="genre" maxlength="100" value="<?=htmlspecialchars($film['genre'] ?? '')?>" placeholder="e.g. Action, Sci-Fi">
            </div>
            <div class="field">
                <label for="director">Director</label>
                <input type="text" id="director" name="director" maxlength="150" value="<?=htmlspecialchars($film['director'] ?? '')?>">
            </div>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" placeholder="A short summary of the story"><?=htmlspecialchars($film['description'] ?? '')?></textarea>
        </div>
    </div>
</div>

<script>
// Update the poster preview while typing the file name
document.getElementById('poster').addEventListener('input', function () {
    document.getElementById('posterPreview').src = 'images/' + encodeURIComponent(this.value.trim());
});
</script>
