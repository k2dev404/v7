<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Payment;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$paymentObj = new Payment();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

$admin->addTabs([], '/k2/admin/module/shop/tab.php');

$admin->addSub([
        [
            'title'  => 'Способы оплат',
            'url'    => '/module/shop/payment/',
            'active' => true
        ],
        [
            'title' => 'Обработчики оплат',
            'url'   => '/module/shop/payment/handler/',
        ]
    ]
);

$admin->showTable([
    [
        'table' => $paymentObj->getTable(),
        'list'  => $paymentObj->getList(),
        'type'  => 'module_shop_payment',
    ]
], $paymentObj->getSettingFields(), [
    'table_sort'         => [
        'action' => '/k2/admin/module/shop/payment/sort.php'
    ],
    'show_table_setting' => true,
    'sort'               => ['sort' => 'asc'],
    'url'                => '/k2/admin/module/payment/',
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить оплату</a>'
]);

$admin->run();