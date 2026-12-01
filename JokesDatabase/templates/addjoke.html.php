<div class="panel panel-form">
    <h1>Add a joke</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <p>Please fix these before saving:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?=htmlspecialchars($error)?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="joke-form">
        <?=$auth->csrfField()?>

        <fieldset class="type-switch">
            <legend>What are you posting?</legend>
            <label class="type-option">
                <input type="radio" name="type" value="joke" <?=$joke['type'] === 'joke' ? 'checked' : ''?>>
                <span>💬 A text joke</span>
            </label>
            <label class="type-option">
                <input type="radio" name="type" value="meme" <?=$joke['type'] === 'meme' ? 'checked' : ''?>>
                <span>🖼️ A meme</span>
            </label>
        </fieldset>

        <label for="categoryid">Category</label>
        <select name="categoryid" id="categoryid" required>
            <option value="">Choose a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?=$category['id']?>" <?=$joke['categoryid'] == $category['id'] ? 'selected' : ''?>>
                    <?=htmlspecialchars(($category['icon'] ?: '😂') . ' ' . $category['name'])?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="joketext">
            <span class="joke-only">Your joke</span>
            <span class="meme-only">Caption (optional)</span>
        </label>
        <textarea id="joketext" name="joketext" rows="4"><?=htmlspecialchars($joke['joketext'])?></textarea>

        <div class="meme-fields">
            <p class="field-label">Pick a picture</p>
            <div class="image-picker">
                <?php foreach ($memeImages as $image): ?>
                    <label class="pick">
                        <input type="radio" name="image" value="<?=htmlspecialchars($image)?>" <?=$joke['image'] === $image ? 'checked' : ''?>>
                        <img src="images/<?=htmlspecialchars($image)?>" alt="<?=htmlspecialchars($image)?>">
                    </label>
                <?php endforeach; ?>
            </div>

            <label for="memefile">Or upload your own picture</label>
            <input type="file" id="memefile" name="memefile" accept=".jpg,.jpeg,.png,.gif,.webp">
            <p class="hint">JPG, PNG, GIF or WEBP, up to 2MB. An uploaded picture is used instead of the one you picked.</p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add joke</button>
            <a href="jokes.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
// Show the meme fields only when "A meme" is selected
(function () {
    var form = document.querySelector('.joke-form');
    form.classList.add('js');
    function update() {
        var picked = form.querySelector('input[name="type"]:checked');
        form.classList.toggle('is-meme', picked && picked.value === 'meme');
    }
    form.querySelectorAll('input[name="type"]').forEach(function (radio) {
        radio.addEventListener('change', update);
    });
    update();
})();
</script>
