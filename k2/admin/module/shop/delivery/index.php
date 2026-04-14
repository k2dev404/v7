<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Delivery;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$deliveryObj = new Delivery();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

$admin->addTabs([], '/k2/admin/module/shop/tab.php');

$admin->addSub([
        [
            'title'  => 'Способы доставки',
            'url'    => '/module/shop/delivery/',
            'active' => true
        ],
        [
            'title' => 'Адрес доставки',
            'url'   => '/module/shop/delivery/address/',
        ]
    ]
);
$admin->showTable([
    [
        'table' => 'module_shop_delivery',
        'list'  => $deliveryObj->getList(),
        'type'  => 'module_shop_delivery',
    ]
], $deliveryObj->getSettingFields(), [
    'table_sort'         => [
        'action' => '/k2/admin/module/shop/delivery/sort.php'
    ],
    'show_table_setting' => true,
    'sort'               => ['sort' => 'asc'],
    'url'                => '/k2/admin/module/delivery/',
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить доставку</a>'
]);

$admin->run();