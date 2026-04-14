<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var $session Session
 * @var int $getId
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;
use K2\Field\Html;

$fieldObj = new K2\Field\Field();
$htmlObj = new Html();

$this->showMessage();

?>
<form action="edit.php?id=<?= $getId ?>" method="post" class="form">
    <?php
    include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/dev/field/type/edit.php');
    include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/dev/field/type/' . $this->data['field']['type'] . '/edit.php');
    ?>
    <div class="form-required-message">
        <span class="form-star">*</span> — поля, обязательные для заполнения
    </div>
    <div class="form-sub">
        <input type="submit" name="save" value="Сохранить" class="btn form-sub-add">
        <input type="submit" name="apply" value="Применить" class="btn form-sub-apply">
        <a href="/k2/admin/dev/field/section/" class="btn btn-white form-sub-cancel ajax-link">Отменить</a>
    </div>
</form>