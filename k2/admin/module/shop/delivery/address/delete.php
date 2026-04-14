<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$fieldObj = new Field();

$admin->permission('module', 'shop');
$admin->checkSession();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payer/');
}

$fieldObj->delete($field['id']);

Tools::redirect($_SERVER['HTTP_REFERER']);