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
use K2\Field\Html;

$this->showMessage();

$type = $request->getRequest('type');

$fieldObj = new K2\Field\Field();
$htmlObj = new Html();
$types = $fieldObj->getTypes();

if (!in_array($type, [
    'input',
    'textarea',
    'checkbox',
    'select',
    'file',
    'reference',
    'hidden'
])) {
    $type = 'input';
}

?>
<form action="edit.php?id=<?= $this->data['field']['id'] ?>" method="post" class="form">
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
        <a href="/k2/admin/dev/component/field/category/?id=<?= $this->data['component']['id'] ?>"
           class="btn btn-white form-sub-cancel ajax-link">Отменить</a>
    </div>
</form>