<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Delivery;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$deliveryObj = new Delivery();

if (!$delivery = $deliveryObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/delivery/');
}

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title'  => 'Способы доставки',
            'url'    => '/module/shop/delivery/',
            'active' => true
        ],
        [
            'title' => 'Адрес доставки',
            'url'   => '/module/shop/delivery/address/',
        ]
    ]
);
$admin->addBreadcrumb($delivery['name'], '/k2/admin/module/shop/delivery/edit.php?id=' . $delivery['id']);

if ($post = $request->getPostAll()) {
    if ($deliveryObj->update($delivery['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $delivery['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/delivery/');
    }
} else {
    if ($delivery['price'] < 0.01) {
        $delivery['price'] = '';
    }

    $request->setPostAll($delivery);
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $delivery['id'],
        'cancel'  => '/k2/admin/module/shop/delivery/',
        'message' => $deliveryObj->getError()
    ],
    [
        [
            'title' => 'Активность',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'active',
                'value' => 1,
            ]
        ],
        [
            'title'    => 'Название',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'name',
            ]
        ],
        [
            'title'    => 'Символический код',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'code',
            ]
        ],
        [
            'title' => 'Стоимость доставки',
            'prop'  => [
                'type' => 'text',
                'name' => 'price',
            ]
        ],
        [
            'title' => 'Привязать доставку к адресу',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'address',
                'value' => 1,
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Описание',
            'prop'    => [
                'name' => 'text',
            ]
        ],
    ]
);

$admin->run();