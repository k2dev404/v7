<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Select\Select;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('select');
$admin->checkSession();

$selectObj = new Select();
$selectObj->delete($request->get('id', $request::TYPE_ASBINT));

Tools::redirect('/k2/admin/setting/select/');