<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Delivery;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');
$admin->checkSession();

$deliveryObj = new Delivery();

if ($delivery = $deliveryObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    $deliveryObj->delete($delivery['id']);
    if ($error = $deliveryObj->getError()) {
        $admin->setSessionError($error);
    }
}

Tools::redirect('/k2/admin/module/shop/delivery/');