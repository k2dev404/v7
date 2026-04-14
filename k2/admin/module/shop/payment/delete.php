<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Payment;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');
$admin->checkSession();

$paymentObj = new Payment();

if ($payment = $paymentObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    $paymentObj->delete($payment['id']);
    if ($error = $paymentObj->getError()) {
        $admin->setSessionError($error);
    }
}

Tools::redirect('/k2/admin/module/shop/payment/');