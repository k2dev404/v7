<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Element;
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
use K2\User\User;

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
$userObj = new User();
$cartObj = new Cart();
$componentObj = new Component();
$elementObj = new Element();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

if (!$order = $orderObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/order/');
}

$admin->addBreadcrumb('Заказ №' . $order['id'], '/module/shop/order/view.php?id=' . $order['id']);
$admin->addTabs([], '/k2/admin/module/shop/tab.php');

$order['date_created_format'] = Tools::dateFormat($order['date_created']);
$order['date_updated_format'] = Tools::dateFormat($order['date_updated']);

$list = [
    'user'     => Tools::arrayKey($userObj->getList([
        'select' => [
            'id',
            'login'
        ]
    ])),
    'payer'    => Tools::arrayKey($payerObj->getList()),
    'status'   => Tools::arrayKey($statusObj->getList()),
    'delivery' => Tools::arrayKey($deliveryObj->getList()),
    'payment'  => Tools::arrayKey($paymentObj->getList())
];

$order['list'] = $list;

if (!empty($list['user'][$order['user_created']])) {
    $order['user_created_array'] = $list['user'][$order['user_created']];
}

if (!empty($list['user'][$order['user_updated']])) {
    $order['user_updated_array'] = $list['user'][$order['user_updated']];
}

if (!empty($list['payer'][$order['payer']])) {
    $order['payer_array'] = $list['payer'][$order['payer']];
}

if (!empty($list['status'][$order['status']])) {
    $order['status_array'] = $list['status'][$order['status']];
}

if (!empty($list['payment'][$order['payment']])) {
    $order['payment_array'] = $list['payment'][$order['payment']];
}

if (!empty($list['delivery'][$order['delivery']])) {
    $order['delivery_array'] = $list['delivery'][$order['delivery']];
}

$order['product_array'] = $cartObj->getList([
    'filter' => [
        'order' => $order['id']
    ]
]);

if (!empty($order['delivery_array']['address'])) {
    $address = $addressObj->getList([
        'filter' => [
            'order' => $order['id']
        ]
    ]);
    foreach ($address as $item) {
        $order['address_array'] = $fieldObj->getContent(['table' => $addressObj->getTable()], $item);
    }
}

$payer = $payerElementObj->getList([
    'filter' => [
        'order' => $order['id']
    ]
]);

foreach ($payer as $item) {
    $order['payer_element_array'] = $fieldObj->getContent([
        'table'  => $payerElementObj->getTable(),
        'object' => $item['payer']
    ], $item);
}

$total = 0;

$order['cart_array'] = $cartObj->getList([
    'filter' => [
        'order' => $order['id']
    ]
]);

foreach ($order['cart_array'] as $i => $item) {
    $order['cart_array'][$i]['total'] = 0;
    $order['cart_array'][$i]['price_format'] = number_format($item['price'], 2, '.', ' ');

    if ($item['price']) {
        $order['cart_array'][$i]['total'] = $item['price'] * $item['quantity'];
        $order['cart_array'][$i]['total_format'] = number_format($order['cart_array'][$i]['total'], 2, '.', ' ');
    }

    $total += $order['cart_array'][$i]['total'];

    if ($item['component'] && $item['element']) {
        $component = $componentObj->getById($item['component']);

        if ($element = $elementObj->getById($component['code'], $item['element'])) {
            $order['cart_array'][$i]['url'] = '/k2/admin/section/content/element/edit.php?section=' . $element['section'] . '&container=' . $element['container'] . '&category=' . $element['category'] . '&id=' . $element['id'];
        }
    }
}

$order['total'] = $total;
$order['total_format'] = number_format($total, 2, '.', ' ');
$order['price_format'] = number_format($order['price'], 2, '.', ' ');
$order['delivery_price_format'] = number_format($order['delivery_price'], 2, '.', ' ');
$order['total+delivery'] = $order['total'] + $order['delivery_price'];
$order['total+delivery_format'] = number_format($order['total+delivery'], 2, '.', ' ');

if ($order['price_format'] !== $order['total+delivery_format']) {
    $diff = number_format(abs($order['total+delivery'] - $order['price']), 2, '.', ' ');

    if ($order['price'] - $order['total'] < 0) {
        $order['discount'] = $diff;
    } else {
        $order['markup'] = $diff;
    }
}

$admin->data['order'] = $order;

$admin->run();