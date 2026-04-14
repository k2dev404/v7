<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->checkSession();

$componentObj = new Component();
$fieldObj = new Field();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/dev/component/');
}

$code = preg_replace("#k2_component_(.+)_category#", "\\1", $field['table']);

if (!$component = $componentObj->getByCode($code)) {
    Tools::redirect('/k2/admin/dev/component/');
}

$fieldObj->delete($field['id']);

Tools::redirect('/k2/admin/dev/component/field/category/?id=' . $component['id']);