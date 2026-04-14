<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Order;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');
$admin->checkSession();

$orderObj = new Order();

if (!$order = $orderObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/order/');
}

$orderObj->delete($order['id']);

Tools::redirect('/k2/admin/module/shop/order/');