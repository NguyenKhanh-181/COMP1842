<?php
// Page links:  « Previous  1  2  3  Next »
// Needs: $page (current page), $totalPages, $pageUrl (link without the number, e.g. "reviews.php?page=")
?>
<?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Pages">
        <?php if ($page > 1): ?>
            <a class="page-link" href="<?=htmlspecialchars($pageUrl . ($page - 1))?>">&laquo; Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $page): ?>
                <span class="page-link current" aria-current="page"><?=$i?></span>
            <?php else: ?>
                <a class="page-link" href="<?=htmlspecialchars($pageUrl . $i)?>"><?=$i?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a class="page-link" href="<?=htmlspecialchars($pageUrl . ($page + 1))?>">Next &raquo;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
