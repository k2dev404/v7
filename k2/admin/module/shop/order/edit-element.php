<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\DB\DB;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\Module\Shop\Order;
use K2\Module\Shop\Delivery;
use K2\Module\Shop\Payer;
use K2\Module\Shop\PayerElement;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$orderObj = new Order();
$addressObj = new Address();
$deliveryObj = new Delivery();
$payerObj = new Payer();
$payerElementObj = new PayerElement();
$fieldObj = new Field();

$db = DB::getInstance();

$admin->permission('module', 'shop');

header('Content-type:application/json');

if (!$order = $orderObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/order/');
}

$result = [];

$requestDelivery = $request->get('delivery', Request::TYPE_ASBINT);
$requestPayer = $request->get('payer', Request::TYPE_ASBINT);

if ($requestDelivery) {
    $result['address'] = '';

    $delivery = $deliveryObj->getById($requestDelivery);
    if ($delivery['address']) {
        $order['address_array'] = [];

        $address = $addressObj->getList([
            'filter' => [
                'order' => $order['id']
            ]
        ]);
        foreach ($address as $item) {
            $order['address_array'] = $fieldObj->getContent(['table' => $addressObj->getTable()], $item);
        }

        if (!$order['address_array']) {
            if ($field = $fieldObj->getList([
                'filter' => [
                    'table' => $addressObj->getTable()
                ],
                'orderBy' => [
                    'sort' => 'asc'
                ]
            ])) {
                $order['address_array'] = $field;
            }
        }

        foreach ($order['address_array'] as $item) {
            $result['address'] .= $fieldObj->show($item, '<tr><td>%name%:</td><td><div class="form-item-field">%field%</div></td></tr>');
        }
    }
}

if ($requestPayer) {
    $result['payer'] = '';

    $payer = $payerObj->getById($requestPayer);
    if ($payer) {
        $order['payer_element_array'] = [];
        $payerElement = $payerElementObj->getList([
            'filter' => [
                'order' => $order['id']
            ]
        ]);
        foreach ($payerElement as $item) {
            $order['payer_element_array'] = $fieldObj->getContent(['table' => 'k2_module_shop_payer_element'], $item);
        }

        if (!$order['payer_element_array']) {
            if ($field = $fieldObj->getList([
                'filter' => [
                    'table' => $payerElementObj->getTable()
                ],
                'orderBy' => [
                    'sort' => 'asc'
                ]
            ])) {
                $order['payer_element_array'] = $field;
            }
        }

        foreach ($order['payer_element_array'] as $item) {
            if ($item['object'] != $payer['id']) {
                continue;
            }

            $result['payer'] .= $fieldObj->show($item, '<tr><td>%name%:</td><td><div class="form-item-field">%field%</div></td></tr>');
        }
    }
}

echo json_encode($result);