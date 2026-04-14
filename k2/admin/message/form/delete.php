<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Form\Form;
use K2\Form\Message;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('message');
$admin->checkSession();

$formObj = new Form();
$formMessageObj = new Message();

if (!$form = $formObj->getById($request->getRequest('form', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/message/');
}

$id = $request->getRequest('id');

$ids = [];
if (is_array($id)) {
    $ids = $id;
} else {
    $ids[] = $id;
}

foreach ($ids as $value) {
    $formMessageObj->delete($form['code'], $value);
}

Tools::redirect('/k2/admin/message/form/?form=' . $form['id']);