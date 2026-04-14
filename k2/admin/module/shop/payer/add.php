<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Payer;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$payerObj = new Payer();

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');

if ($request->getPostAll()) {
    if ($id = $payerObj->add($request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payer/');
    }
} else {
    $request->setPost('active', 1);
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/module/shop/payer/',
        'message' => $payerObj->getError()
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
        ]
    ]
);

$admin->run();