<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;
use K2\Form\Form;
use K2\Field\Field;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список полей');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Формы', '/dev/form/');

$formObj = new Form();
$fieldObj = new Field();

if (!$form = $formObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/form/form/');
}

$admin->addBreadcrumb($form['name'], '/dev/form/field/?id=' . $form['id']);
$admin->addTabs(
    [
        [
            'title' => 'Настройки',
            'url'   => '/dev/form/edit.php?id=' . $form['id']
        ],
        [
            'title'  => 'Поля',
            'url'    => '/dev/form/field/?id=' . $form['id'],
            'active' => true
        ],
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
            'table' => 'k2_form_' . $form['code']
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

$admin->data['form'] = $form;

$admin->run();
