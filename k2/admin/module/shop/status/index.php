<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Status;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$statusObj = new Status();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

$admin->addTabs([], '/k2/admin/module/shop/tab.php');

$options = [
    'show_table_setting' => true,
    'url'                => '/k2/admin/module/status/',
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить статус</a>'
];

$list = $statusObj->getList();

foreach ($list as $item) {
    if ($item['system']) {
        $options['hide_element_operation'][$item['id']][] = 'delete';
    }
}

$admin->showTable([
    [
        'table' => $statusObj->getTable(),
        'list'  => $list,
        'type'  => 'module_shop_status',
    ]
], $statusObj->getSettingFields(), $options);

$admin->run();