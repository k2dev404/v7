<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\Module\Shop\Delivery;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$deliveryObj = new Delivery();
$addressObj = new Address();
$fieldObj = new Field();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Способы доставки',
            'url'   => '/module/shop/delivery/',
        ],
        [
            'title'  => 'Адрес доставки',
            'url'    => '/module/shop/delivery/address/',
            'active' => true
        ]
    ]
);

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

$admin->data['list'] = $fieldObj->getList([
    'filter'  => [
        'table' => $addressObj->getTable(),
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