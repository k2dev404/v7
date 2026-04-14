<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\Module\Shop\Cart;
use K2\Module\Shop\Order;
use K2\Module\Shop\Delivery;
use K2\Module\Shop\Payer;
use K2\Module\Shop\PayerElement;
use K2\Module\Shop\Payment;
use K2\Module\Shop\Status;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$orderObj = new Order();
$addressObj = new Address();
$deliveryObj = new Delivery();
$payerObj = new Payer();
$payerElementObj = new PayerElement();
$paymentObj = new Payment();
$statusObj = new Status();
$cartObj = new Cart();
$fieldObj = new Field();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

$admin->addTabs([], '/k2/admin/module/shop/tab.php');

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

$list = $orderObj->getList();

$paymentElementByOrder = Tools::arrayKey($payerElementObj->getList(), 'order');

$fieldList = $fieldObj->getList([
    'filter' => [
        'table' => 'k2_module_shop_payer_element'
    ]
]);

foreach ($fieldList as $item) {
    $format = $item['type'];
    if ($item['setting']['type']) {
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

    foreach ($list as $i => $orderItem) {
        if(!empty($paymentElementByOrder[$orderItem['id']][$item['code']])) {
            $list[$i][$item['code']] = $paymentElementByOrder[$orderItem['id']][$item['code']];
        }
    }
}

$addressByOrder = Tools::arrayKey($addressObj->getList(), 'order');

$fieldList = $fieldObj->getList([
    'filter' => [
        'table' => $addressObj->getTable()
    ]
]);

foreach ($fieldList as $item) {
    $format = $item['type'];
    if ($item['setting']['type']) {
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

    foreach ($list as $i => $orderItem) {
        if(!empty($addressByOrder[$orderItem['id']][$item['code']])) {
            $list[$i][$item['code']] = $addressByOrder[$orderItem['id']][$item['code']];
        }
    }
}

$cartValue = [];
$cartList = $cartObj->getList([
    'filter' => [
        'order !=' => ''
    ]
]);

foreach ($cartList as $item) {
    $cartValue[$item['order']][] = $item['name'];
}

foreach ($list as $i => $orderItem) {
    if (!empty($cartValue[$orderItem['id']])) {
        $list[$i]['product'] = implode('<br>', $cartValue[$orderItem['id']]);
    }
}

$fieldList = $fieldObj->getList([
    'filter' => [
        'table' => 'k2_module_shop_address'
    ],
    'select' => [
        'name',
        'code',
        'setting',
        'type'
    ]
]);

$admin->showTable([
    [
        'table' => $orderObj->getTable(),
        'list'  => $list,
        'type'  => 'module_shop_order',
    ]
], $fields, [
    'show_table_setting' => true,
    'show_action_panel'  => true,
    'sort'               => ['sort' => 'asc'],
    'url'                => '/k2/admin/module/shop/order/',
]);

$admin->run();