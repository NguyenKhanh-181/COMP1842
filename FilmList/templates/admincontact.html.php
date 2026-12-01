<?php
$waiting = 0;
foreach ($messages as $msg) {
    if (!$msg['reply']) {
        $waiting++;
    }
}
?>
<div class="page-head">
    <div>
        <h2 class="page-title">Contact Messages</h2>
        <p class="page-sub"><?=count($messages)?> <?=count($messages) == 1 ? 'message' : 'messages'?>, <?=$waiting?> waiting for a reply</p>
    </div>
</div>

<?php if (empty($messages)): ?>
    <div class="empty-state"><p>No messages yet.</p></div>
<?php endif; ?>

<div class="message-list">
    <?php foreach ($messages as $msg): ?>
        <article class="message-card">
            <div class="message-head">
                <div class="message-from">
                    <span class="avatar" aria-hidden="true"><?=htmlspecialchars(mb_strtoupper(mb_substr($msg['name'] ?? '?', 0, 1)))?></span>
                    <div>
                        <strong><?=htmlspecialchars($msg['name'] ?? '')?></strong>
                        <a href="mailto:<?=htmlspecialchars($msg['email'] ?? '')?>"><?=htmlspecialchars($msg['email'] ?? '')?></a>
                    </div>
                </div>
                <div class="message-meta">
                    <?php if ($msg['reply']): ?>
                        <span class="status status-replied">Replied</span>
                    <?php else: ?>
                        <span class="status status-new">Waiting</span>
                    <?php endif; ?>
                    <time><?=date('j M Y, H:i', strtotime($msg['created_at']))?></time>
                </div>
            </div>

            <p class="message-text"><?=nl2br(htmlspecialchars($msg['message'] ?? ''))?></p>

            <?php if ($msg['reply']): ?>
                <div class="reply-current">
                    <span class="field-label">Admin reply</span>
                    <p><?=nl2br(htmlspecialchars($msg['reply']))?></p>
                </div>

                <form action="editreply.php" method="post" class="reply-form">
                    <?=$auth->csrfField()?>
                    <input type="hidden" name="id" value="<?=$msg['id']?>">
                    <label for="reply-<?=$msg['id']?>" class="sr-only">Edit reply</label>
                    <textarea id="reply-<?=$msg['id']?>" name="reply" rows="2"><?=htmlspecialchars($msg['reply'])?></textarea>
                    <button type="submit" class="btn btn-small btn-outline">Edit reply</button>
                </form>
            <?php else: ?>
                <form action="reply.php" method="post" class="reply-form">
                    <?=$auth->csrfField()?>
                    <input type="hidden" name="id" value="<?=$msg['id']?>">
                    <label for="reply-<?=$msg['id']?>" class="sr-only">Reply</label>
                    <textarea id="reply-<?=$msg['id']?>" name="reply" rows="2" placeholder="Write a reply..."></textarea>
                    <button type="submit" class="btn btn-small btn-primary">Reply</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
