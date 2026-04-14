<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список полей');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Поля', '/dev/field/');
$admin->addBreadcrumb('Для разделов', '/dev/field/section/');
$admin->addTabs(
    [
        [
            'title' => 'Для сайта',
            'url'   => '/dev/field/site/',
        ],
        [
            'title'  => 'Для разделов',
            'url'    => '/dev/field/section/',
            'active' => true
        ],
        [
            'title' => 'Для пользователей',
            'url'   => '/dev/field/user/',
        ]
    ]
);

$admin->setTableHead([
    'id'       => [
        'code' => 'id',
        'name' => 'id'
    ],
    'name'     => [
        'code' => 'name',
        'name' => 'Описание'
    ],
    'code'     => [
        'code' => 'code',
        'name' => 'Код'
    ],
    'type'     => [
        'code' => 'type',
        'name' => 'Тип'
    ],
    'required' => [
        'code' => 'required',
        'name' => 'Обязательное'
    ],
    [
        'code' => 'action',
        'name' => 'Действие'
    ]
], ['sort' => 'asc']);

$fieldObj = new K2\Field\Field();

$types = $fieldObj->getTypes();

$admin->data['list'] = $fieldObj->getList([
    'filter'  => [
        'table' => 'k2_section'
    ],
    'orderBy' => $admin->data['table_sort']
]);

foreach ($admin->data['list'] as $key => $item) {
    if (!empty($item['setting']['type'])) {
        if ($types[$item['type']]['setting']['type'][$item['setting']['type']]['name']) {
            $admin->data['list'][$key]['type'] = $types[$item['type']]['name'] . ' [ ' . $types[$item['type']]['setting']['type'][$item['setting']['type']]['name'] . ' ]';
        } else {
            $admin->data['list'][$key]['type'] = $types[$item['type']]['name'];
        }
    } else {
        $admin->data['list'][$key]['type'] = $types[$item['type']]['name'];
    }
}

$admin->run();