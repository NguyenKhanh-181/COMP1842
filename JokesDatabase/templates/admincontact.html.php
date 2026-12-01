<div class="page-head">
    <h1>Inbox</h1>
    <p><?=count($messages)?> <?=count($messages) == 1 ? 'message' : 'messages'?> from the contact page</p>
</div>

<?php if (empty($messages)): ?>
    <div class="empty"><p>No messages yet.</p></div>
<?php endif; ?>

<div class="message-list">
    <?php foreach ($messages as $msg): ?>
        <article class="panel message <?=$msg['reply'] ? '' : 'is-new'?>">
            <header class="message-head">
                <div>
                    <strong><?=htmlspecialchars($msg['name'])?></strong>
                    <a href="mailto:<?=htmlspecialchars($msg['email'])?>"><?=htmlspecialchars($msg['email'])?></a>
                </div>
                <span class="meta"><?=date('j M Y, H:i', strtotime($msg['created_at']))?></span>
            </header>

            <div class="bubble bubble-small">
                <p><?=nl2br(htmlspecialchars($msg['message']))?></p>
            </div>

            <?php if ($msg['reply']): ?>
                <form action="editreply.php" method="post" class="reply-form">
                    <?=$auth->csrfField()?>
                    <input type="hidden" name="id" value="<?=$msg['id']?>">
                    <label for="reply-<?=$msg['id']?>">Your reply</label>
                    <textarea id="reply-<?=$msg['id']?>" name="reply" rows="2"><?=htmlspecialchars($msg['reply'])?></textarea>
                    <button type="submit" class="btn btn-small">Save reply</button>
                </form>
            <?php else: ?>
                <form action="reply.php" method="post" class="reply-form">
                    <?=$auth->csrfField()?>
                    <input type="hidden" name="id" value="<?=$msg['id']?>">
                    <label for="reply-<?=$msg['id']?>">Reply</label>
                    <textarea id="reply-<?=$msg['id']?>" name="reply" rows="2" required></textarea>
                    <button type="submit" class="btn btn-small btn-primary">Send reply</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
