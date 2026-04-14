<input type="hidden" name="action" value="rename">
<div class="modal-body">
    <div class="modal-body-scroll">
        <div class="form-item" style="margin: 0">
            <div class="form-item-name">
                Название
                <span class="form-star">*</span>
            </div>
            <div class="form-item-field">
                <label>
                    <input type="text" name="name" value="<?= html($this->data['name']) ?>" required>
                </label>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <div class="modal-footer-box">
        <div></div>
        <div class="modal-footer-btn">
            <button type="submit" class="btn">Сохранить</button>
        </div>
    </div>
</div>