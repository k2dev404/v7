<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Status;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');
$admin->checkSession();

$statusObj = new Status();

if ($status = $statusObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    $statusObj->delete($status['id']);
    if ($error = $statusObj->getError()) {
        $admin->setSessionError($error);
    }
}

Tools::redirect('/k2/admin/module/shop/status/');