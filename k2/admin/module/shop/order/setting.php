<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Admin\SettingView;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\Module\Shop\Order;
use K2\Module\Shop\PayerElement;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$orderObj = new Order();
$addressObj = new Address();
$payerElementObj = new PayerElement();
$fieldObj = new Field();
$settingViewObj = new SettingView();

$action = $request->getRequest('action', $request::TYPE_STRING);

if ($action == 'save') {
    $settingViewObj->save($orderObj->getTable(), $request->getPostAll());
    Tools::redirect('/k2/admin/module/shop/order/');
}

if ($action == 'reset') {
    $settingViewObj->reset($orderObj->getTable());
    Tools::redirect('/k2/admin/module/shop/order/');
}

$fields = [
    'id'           => [
        'name'     => 'id',
        'active'   => 1,
        'sortable' => 1,
        'sort'     => 1,
        'method'   => 'desc'
    ],
    'date_created' => [
        'name'     => 'Дата создания',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'date_time'
    ],
    'date_updated' => [
        'name'     => 'Дата изменения',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'date_time'
    ],
    'user_created' => [
        'name'     => 'Кем создан',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'user'
    ],
    'user_updated' => [
        'name'     => 'Кем изменена',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'user'
    ],
    'payer'        => [
        'name'   => 'Плательщик',
        'active' => 1,
        'format' => 'shop_payer'
    ],
    'status'       => [
        'name'   => 'Статус',
        'active' => 1,
        'format' => 'shop_status'
    ],
    'price'        => [
        'name'     => 'Сумма',
        'sortable' => 1,
        'active'   => 1,
        'format'   => 'price'
    ],
    'delivery'     => [
        'name'   => 'Способ доставки',
        'active' => 1,
        'format' => 'shop_delivery'
    ],
    'payment'      => [
        'name'   => 'Способ оплаты',
        'active' => 1,
        'format' => 'shop_payment'
    ],
    'product'      => [
        'name'   => 'Товары',
        'active' => 1,
        'format' => 'html'
    ],
];

$fieldList = $fieldObj->getList([
    'filter' => [
        'table' => $payerElementObj->getTable()
    ]
]);

foreach ($fieldList as $item) {
    $format = $item['type'];
    if (!empty($item['setting']['type'])) {
        $format .= '_' . $item['setting']['type'];
    }

    $fields[$item['code']] = [
        'code'     => $item['code'],
        'name'     => $item['name'],
        'format'   => $format,
        'active'   => 0,
        'multiple' => $item['multiple'],
        'sortable' => 1,
        'uf'       => true,
    ];
}

$fieldList = $fieldObj->getList([
    'filter' => [
        'table' => $addressObj->getTable()
    ]
]);

foreach ($fieldList as $item) {
    $format = $item['type'];
    if (!empty($item['setting']['type'])) {
        $format .= '_' . $item['setting']['type'];
    }

    $fields[$item['code']] = [
        'code'     => $item['code'],
        'name'     => $item['name'],
        'format'   => $format,
        'active'   => 1,
        'multiple' => $item['multiple'],
        'sortable' => 1,
        'uf'       => true,
    ];
}

$settingViewObj->show([
    $orderObj->getTable()
], $fields);