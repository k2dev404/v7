<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Group;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список компонентов');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты');

$admin->setTableHead([
    'id'   => [
        'code' => 'id',
        'name' => 'id',
        'sort' => true
    ],
    'name' => [
        'code' => 'name',
        'name' => 'Название',
        'sort' => true
    ],
    'code' => [
        'code' => 'code',
        'name' => 'Символический код',
        'sort' => true
    ],
    [
        'code' => 'action',
        'name' => 'Действие'
    ]
]);

$componentGroupObj = new Group();
$componentObj = new Component();

$admin->data['group'] = $componentGroupObj->getList([
    'orderBy' => $admin->data['table_sort']
]);

$list = $componentObj->getList([
    'orderBy' => $admin->data['table_sort']
]);

foreach ($list as $item) {
    foreach ($admin->data['group'] as $i => $group) {
        if ($group['id'] == $item['component_group']) {
            $admin->data['group'][$i]['component'][] = $item;
        }
    }
}

$admin->run();