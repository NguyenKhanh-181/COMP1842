<div class="page-head">
    <div>
        <h1>Categories</h1>
        <p>What each joke is about. Deleting a category keeps its jokes as "Uncategorised".</p>
    </div>
    <a href="addcategory.php" class="btn btn-primary">Add category</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Icon</th>
                <th>Name</th>
                <th>Description</th>
                <th>Jokes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td class="icon-cell"><?=htmlspecialchars($category['icon'] ?: '😂')?></td>
                    <td><strong><?=htmlspecialchars($category['name'])?></strong></td>
                    <td><?=htmlspecialchars($category['description'] ?? '')?></td>
                    <td><a href="jokes.php?category=<?=$category['id']?>"><?=$category['jokecount']?></a></td>
                    <td>
                        <div class="row-actions">
                            <a href="editcategory.php?id=<?=$category['id']?>" class="btn btn-mini">Edit</a>
                            <form action="deletecategory.php" method="post" onsubmit="return confirm('Delete this category? Its jokes will stay as Uncategorised.');">
                                <?=$auth->csrfField()?>
                                <input type="hidden" name="id" value="<?=$category['id']?>">
                                <button type="submit" class="btn btn-mini btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
                <tr><td colspan="5">No categories yet. <a href="addcategory.php">Add the first one</a>.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
