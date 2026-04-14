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

if (!$payer = $payerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payer/');
}

$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title'  => 'Настройки',
            'url'    => '/module/shop/payer/edit.php?id=' . $payer['id'],
            'active' => true
        ],
        [
            'title' => 'Поля',
            'url'   => '/module/shop/payer/field/?id=' . $payer['id']
        ]
    ]
);
$admin->addBreadcrumb($payer['name'], '/k2/admin/module/shop/payer/edit.php?id=' . $payer['id']);

if ($post = $request->getPostAll()) {
    if ($payerObj->update($payer['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $payer['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payer/');
    }
} else {
    $request->setPostAll($payer);
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $payer['id'],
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
                'name' => 'name'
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
