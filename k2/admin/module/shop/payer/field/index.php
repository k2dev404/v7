<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Module\Shop\Payer;
use K2\Module\Shop\PayerElement;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$payerObj = new Payer();
$payerElementObj = new PayerElement();
$fieldObj = new Field();

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

$admin->addTabs([], '/k2/admin/module/shop/tab.php');

if (!$payer = $payerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payer/');
}

$admin->addSub([
        [
            'title' => 'Настройки',
            'url'   => '/module/shop/payer/edit.php?id=' . $payer['id'],
        ],
        [
            'title'  => 'Поля',
            'url'    => '/module/shop/payer/field/?id=' . $payer['id'],
            'active' => true
        ]
    ]
);

$admin->addBreadcrumb($payer['name'], '/k2/admin/module/shop/payer/edit.php?id=' . $payer['id']);

$admin->data['table_head'] = [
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
];

$types = $fieldObj->getTypes();

$admin->data['payer'] = $payer;

$admin->data['list'] = $fieldObj->getList([
    'filter'  => [
        'table' => $payerElementObj->getTable(),
        'object' => $payer['id']
    ],
    'orderBy' => [
        'sort' => 'asc'
    ]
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