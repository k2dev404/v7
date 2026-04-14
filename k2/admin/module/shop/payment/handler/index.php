<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\PaymentHandler;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$paymentHandlerObj = new PaymentHandler();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Способы оплат',
            'url'   => '/module/shop/payment/',
        ],
        [
            'title'  => 'Обработчики оплат',
            'url'    => '/module/shop/payment/handler/',
            'active' => true
        ]
    ]
);

$list = $paymentHandlerObj->getList();

$options = [];

foreach ($list as $item) {
    $options['hide_element_operation'][$item['id']] = ['delete'];
}

$admin->showTable([
    [
        'table' => $paymentHandlerObj->getTable(),
        'list'  => $list,
        'type'  => 'module_shop_payment_handler',
    ]
], $paymentHandlerObj->getSettingFields(), $options);

$admin->run();