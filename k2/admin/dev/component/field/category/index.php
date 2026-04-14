<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Group;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список полей');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты', '/dev/component/');

$componentObj = new Component();
$componentGroupObj = new Group();
$fieldObj = new Field();

if (!$component = $componentObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/component/');
}

$admin->addBreadcrumb($component['name'], '/dev/component/field/category/?id=' . $component['id']);
$admin->addTabs(
    [
        [
            'title' => 'Настройки',
            'url'   => '/dev/component/edit.php?id=' . $component['id']
        ],
        [
            'title'  => 'Поля категорий',
            'url'    => '/dev/component/field/category/?id=' . $component['id'],
            'active' => true
        ],
        [
            'title' => 'Поля элементов',
            'url'   => '/dev/component/field/element/?id=' . $component['id'],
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

$types = $fieldObj->getTypes();

$admin->data['list'] = $fieldObj->getList(
    [
        'filter'  => [
            'table' => 'k2_component_' . $component['code'] . '_category'
        ],
        'orderBy' => [
            'sort' => 'asc'
        ]
    ]
);

foreach ($admin->data['list'] as $key => $item) {
    if (!empty($item['setting']['type'])) {
        if (!empty($types[$item['type']]['setting']['type'][$item['setting']['type']]['name'])) {
            $admin->data['list'][$key]['type'] = $types[$item['type']]['name'] . ' [ ' . $types[$item['type']]['setting']['type'][$item['setting']['type']]['name'] . ' ]';
        } else {
            $admin->data['list'][$key]['type'] = $types[$item['type']]['name'];
        }
    } else {
        $admin->data['list'][$key]['type'] = $types[$item['type']]['name'];
    }
}

$admin->data['component'] = $component;

$admin->run();

