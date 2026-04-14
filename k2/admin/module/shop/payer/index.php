<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Payer;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$payerObj = new Payer();

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

$admin->addTabs([], '/k2/admin/module/shop/tab.php');

$admin->showTable([
    [
        'table' => $payerObj->getTable(),
        'list'  => $payerObj->getList(),
        'type'  => 'module_shop_payer',
    ]
], $payerObj->getSettingFields(), [
    'table_sort'         => [
        'action' => '/k2/admin/module/shop/payer/sort.php',
    ],
    'show_table_setting' => 1,
    'sort'               => ['sort' => 'asc'],
    'action_hide'        => [
        'copy',
        'move',
        'active',
        'deactive'
    ],
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить плательщика</a>'
]);

$admin->run();