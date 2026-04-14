<?php
if (!empty($this->data['disable_editor'])) {
    ?>
    <div class="modal-body">
        <div class="file-edit-disabled">Редактирование файла невозможно</div>
    </div>
    <?php

    return;
}
?>
<input type="hidden" name="action" value="edit">
<div class="modal-body">
    <div class="modal-body-scroll">
        <textarea name="content" class="file-edit-textarea"><?= html($this->data['content']) ?></textarea>
    </div>
</div>
<div class="modal-footer">
    <div class="modal-footer-box">
        <div>
            <?php
            if ($this->data['highlighter_mode']) {
                ?>
                <div class="modal-footer-setting-item">
                    <label>
                        <input type="checkbox" name="highlighter_on" value="1" class="highlighter-on-input"
                               data-mode="<?= $this->data['highlighter_mode'] ?>" <?= opt($this->data['highlighter_mode'], ' checked') ?>>Включить
                        подсветку кода
                    </label>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="modal-footer-btn">
            <button type="submit" class="btn">Сохранить</button>
        </div>
    </div>
</div>