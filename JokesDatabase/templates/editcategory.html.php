<div class="panel panel-form">
    <h1>Edit category</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?=htmlspecialchars($error)?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <?=$auth->csrfField()?>
        <input type="hidden" name="id" value="<?=$category['id']?>">

        <label for="name">Name</label>
        <input type="text" id="name" name="name" maxlength="100" value="<?=htmlspecialchars($category['name'])?>" required>

        <label for="icon">Icon</label>
        <input type="text" id="icon" name="icon" value="<?=htmlspecialchars($category['icon'] ?? '')?>" placeholder="One emoji, e.g. 🌟" class="input-short">

        <label for="description">Description</label>
        <input type="text" id="description" name="description" maxlength="255" value="<?=htmlspecialchars($category['description'] ?? '')?>">

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="admincategories.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
