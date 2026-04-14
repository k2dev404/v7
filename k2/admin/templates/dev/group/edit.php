<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

?>
<div class="form-item-last">
    <div class="form-item-name">Название <span class="form-star">*</span></div>
    <div class="form-item-field">
        <label>
            <input type="text" name="name" value="<?= $this->data['group']['name'] ?>" required>
        </label>
    </div>
</div>