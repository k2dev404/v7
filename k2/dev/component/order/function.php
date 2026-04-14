<?php

use K2\System\Request;
use K2\Email\Email;
use K2\Component\Element;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\Module\Shop\Cart;
use K2\Module\Shop\Order;
use K2\Module\Shop\Delivery;
use K2\Module\Shop\PayerElement;
use K2\Module\Shop\Payment;

function getCurrent(array $list, $code)
{
    $requestObj = new Request();

    $value = $requestObj->getPost($code, Request::TYPE_ASBINT);
    if (!empty($list[$value])) {
        return $list[$value];
    }

    return $list[key($list)];
}

function sendOrder($orderId): void
{
    $orderObj = new Order();
    $addressObj = new Address();
    $deliveryObj = new Delivery();
    $payerElementObj = new PayerElement();
    $paymentObj = new Payment();
    $cartObj = new Cart();
    $fieldObj = new Field();
    $elementObj = new Element();
    $emailObj = new Email();

    $order = $orderObj->getById($orderId);

    $delivery = $deliveryObj->getById($order['delivery']);
    $payment = $paymentObj->getById($order['payment']);

    $payerElements = $payerElementObj->getList([
        'filter' => [
            'order' => $order['id']
        ]
    ]);

    $fields = [];
    foreach ($payerElements as $item) {
        $fields = $fieldObj->getContent([
            'table' => $payerElementObj->getTable(),
            'object' => $item['payer']
        ], $item);
    }

    $addressElements = $addressObj->getList([
        'filter' => [
            'order' => $order['id']
        ]
    ]);

    foreach ($addressElements as $item) {
        $fields += $fieldObj->getContent(['table' => $addressObj->getTable()], $item);
    }

    $props = [
        'Способ оплаты: ' . $delivery['name'],
        'Способ доставки: ' . $payment['name'],
    ];

    foreach ($fields as $field) {
        $props[] = $field['name'] . ': ' . $field['value'];
    }

    $props[] = 'Комментарий: ' . $order['text'];

    $cart = $cartObj->getList([
        'filter' => [
            'order' => $order['id']
        ]
    ]);

    $total = 0;
    $products = [];
    foreach ($cart as $item) {
        $element = $elementObj->getById('catalog', $item['element']);

        $products[] = '<a href="http://demo.k2cms' . $element['url'] . '">' . $item['name'] . '</a> x ' . $item['quantity'] . ' шт. - ' . priceFormat($item['price']);

        $total += $item['price'] * $item['quantity'];
    }

    $stat = [
        'Оплата за доставку: ' . ($delivery['price'] ? priceFormat($delivery['price']) : ''),
        'Товаров на сумму: ' . priceFormat($total),
        'Итого: ' . priceFormat($order['price'])
    ];

    $emailObj->send('order', [
        'props' => implode('<br>', $props),
        'products' => implode('<br>', $products),
        'stat' => implode('<br>', $stat),
    ], true);
}