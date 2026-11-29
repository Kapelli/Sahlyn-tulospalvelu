<?php
$escapedDialogId = htmlspecialchars($dialogId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<dialog class="settings__dialog" id="<?= $escapedDialogId ?>" aria-labelledby="<?= $escapedDialogId ?>-title">
    <div class="settings__dialog-header">
        <h2 id="<?= $escapedDialogId ?>-title"><?= htmlspecialchars($dialogTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
        <button type="button" data-settings-close><?= htmlspecialchars($dialogCloseLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button>
    </div>
    <?= $dialogContent ?>
</dialog>
