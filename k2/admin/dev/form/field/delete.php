<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\form\form;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->checkSession();

$formObj = new form();
$fieldObj = new Field();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/dev/form/');
}

$code = preg_replace("#k2_form_(.+)#", "\\1", $field['table']);

if (!$form = $formObj->getByCode($code)) {
    Tools::redirect('/k2/admin/dev/form/');
}

$fieldObj->delete($field['id']);

Tools::redirect('/k2/admin/dev/form/field/?id=' . $form['id']);