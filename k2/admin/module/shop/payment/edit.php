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

if (!$payment = $paymentObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payment/');
}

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
$admin->addBreadcrumb($payment['name'], '/k2/admin/module/shop/payment/edit.php?id=' . $payment['id']);

if ($post = $request->getPostAll()) {
    if ($paymentObj->update($payment['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $payment['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payment/');
    }
} else {
    $request->setPostAll($payment);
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
        'action'  => 'edit.php?id=' . $payment['id'],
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