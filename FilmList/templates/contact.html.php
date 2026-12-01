<div class="contact-card">
    <aside class="contact-aside">
        <h2>Contact Us</h2>
        <p>Please fill out the form to get in touch with us. The admin reads every message.</p>
        <ul class="contact-topics">
            <li>Suggest a film for the Now Showing list</li>
            <li>Report a review that breaks the rules</li>
            <li>Ask for help with your account</li>
        </ul>
    </aside>

    <div class="contact-main">
        <?php if (!empty($error)): ?>
            <div class="form-error"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <form action="" method="post" class="form-stack">
            <?=$auth->csrfField()?>
            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" maxlength="100" value="<?=htmlspecialchars($_POST['name'] ?? '')?>" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" required>
            </div>
            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" required><?=htmlspecialchars($_POST['message'] ?? '')?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Send message</button>
            </div>
        </form>
    </div>
</div>
