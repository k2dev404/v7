<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Select\Select;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('select');
$admin->setH1('Списки');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Списки');

$selectObj = new Select();

$admin->showTable([
    [
        'table' => $selectObj->getTable(),
        'list'  => $selectObj->getList(),
        'type'  => 'select',
    ]
], $selectObj->getSettingFields(), [
    'url'    => '/k2/admin/user/group/',
    'button' => '<a href="add.php" class="btn btn-add ajax-link">Добавить список</a>'
]);

$admin->run();

