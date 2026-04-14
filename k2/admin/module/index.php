<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Module;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$moduleObj = new Module();

$admin->permission('module');
$admin->setH1('Список модулей');
$admin->addBreadcrumb('Список модулей', '/module/');

$admin->setTableHead([
    'code'    => [
        'code' => 'code',
        'name' => 'Модуль',
        'sort' => true
    ],
    'name'    => [
        'code' => 'text',
        'name' => 'Описание'
    ],
    'version' => [
        'code' => 'version',
        'name' => 'Версия'
    ],
    [
        'code' => 'action',
        'name' => 'Действие'
    ]
]);

$admin->data['list'] = $moduleObj->getList([
    'orderBy' => [
        'sort' => 'asc'
    ]
]);

$admin->run();

