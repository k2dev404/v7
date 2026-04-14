<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\PaymentHandler;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$paymentHandlerObj = new PaymentHandler();

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

if (!$paymentHandler = $paymentHandlerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payment/');
}

$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Способы оплат',
            'url'   => '/module/shop/payment/',
        ],
        [
            'title'  => 'Обработчики оплат',
            'url'    => '/module/shop/payment/handler/',
            'active' => true
        ]
    ]
);
$admin->addBreadcrumb($paymentHandler['name'], '/k2/admin/module/shop/payment/handler/edit.php?id=' . $paymentHandler['id']);

if ($post = $request->getPostAll()) {
    unset($post['save'], $post['apply']);

    if ($paymentHandlerObj->update($paymentHandler['id'], [
        'data' => $post
    ])) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $paymentHandler['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payment/handler/');
    }
} else {
    $request->setPostAll($paymentHandler['data']);
}

$fields = [];

$root = Application::getDocumentRoot();

$file = $root . '/k2/dev/include/payment_handler/' . $paymentHandler['code'] . '/fields.php';

if (file_exists($file)) {
    $fields = include $file;

    if (!is_array($fields)) {
        $fields = [];
    }
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $paymentHandler['id'],
        'cancel'  => '/k2/admin/module/shop/payment/handler/',
        'message' => $paymentHandlerObj->getError()
    ],
    $fields
);

$admin->run();