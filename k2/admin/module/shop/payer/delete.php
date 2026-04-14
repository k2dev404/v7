<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Payer;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');
$admin->checkSession();

$payerObj = new Payer();

if ($payer = $payerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    $payerObj->delete($payer['id']);
    if ($error = $payerObj->getError()) {
        $admin->setSessionError($error);
    }
}

Tools::redirect('/k2/admin/module/shop/payer/');