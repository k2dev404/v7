<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Payment;
use K2\Module\Shop\PaymentHandler;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$paymentObj = new Payment();
$paymentHandlerObj = new PaymentHandler();

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title'  => 'Способы оплат',
            'url'    => '/module/shop/payment/',
            'active' => true
        ],
        [
            'title' => 'Обработчики оплат',
            'url'   => '/module/shop/payment/handler/',
        ]
    ]
);

if ($request->getPostAll()) {
    if ($id = $paymentObj->add($request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payment/');
    }
} else {
    $request->setPost('active', 1);
}

$handlerList = [
    '' => 'Выбрать'
];

$list = $paymentHandlerObj->getList([
    'orderBy' => [
        'name' => 'asc'
    ]
]);

foreach ($list as $item) {
    $handlerList[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/module/shop/payment/',
        'message' => $paymentObj->getError()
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
            'element' => 'select',
            'title'   => 'Платежная системы',
            'option'  => $handlerList,
            'prop'    => [
                'name' => 'handler'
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