<div class="contact-layout <?=$auth->isLoggedIn() ? 'has-inbox' : ''?>">

    <div class="panel">
        <h1>Contact us</h1>
        <p>Found a joke that isn't funny, or want a new category? Send the admin a message.</p>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <p>Please fix these before sending:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?=htmlspecialchars($error)?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <?=$auth->csrfField()?>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="100" value="<?=htmlspecialchars($form['name'])?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($form['email'])?>" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required><?=htmlspecialchars($form['message'])?></textarea>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Send message</button>
            </div>
        </form>
    </div>

    <?php if ($auth->isLoggedIn()): ?>
        <div class="panel">
            <h2>Your messages</h2>
            <?php if (empty($myMessages)): ?>
                <p class="hint">You haven't sent any messages yet. Replies from the admin will show up here.</p>
            <?php endif; ?>

            <?php foreach ($myMessages as $msg): ?>
                <div class="thread">
                    <div class="bubble bubble-small">
                        <p><?=nl2br(htmlspecialchars($msg['message']))?></p>
                    </div>
                    <p class="meta">Sent <?=date('j M Y, H:i', strtotime($msg['created_at']))?></p>

                    <?php if ($msg['reply']): ?>
                        <div class="bubble bubble-small bubble-reply">
                            <p><?=nl2br(htmlspecialchars($msg['reply']))?></p>
                        </div>
                        <p class="meta meta-right">Admin replied</p>
                    <?php else: ?>
                        <p class="meta waiting">Waiting for a reply</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
