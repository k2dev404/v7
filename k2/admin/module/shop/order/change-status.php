<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Order;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$orderObj = new Order();

$status = $request->getPost('status', $request::TYPE_ASBINT);

if (!$status) {
    exit;
}

if (!$order = $orderObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    exit;
}

if ($order['status'] == $status) {
    exit('ok');
}

if ($orderObj->update($order['id'], ['status' => $status])) {
    exit('ok');
} else {
    echo $orderObj->getError();
}