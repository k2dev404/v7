<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Module\Shop\Payer;
use K2\Module\Shop\PayerElement;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$payerObj = new Payer();
$payerElementObj = new PayerElement();
$fieldObj = new Field();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payer/');
}

if (!$payer = $payerObj->getById($field['object'])) {
    Tools::redirect('/k2/admin/module/shop/payer/');
}

$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Настройки',
            'url'   => '/module/shop/payer/edit.php?id=' . $payer['id'],
        ],
        [
            'title'  => 'Поля',
            'url'    => '/module/shop/payer/field/?id=' . $payer['id'],
            'active' => true
        ]
    ]
);
$admin->addBreadcrumb($payer['name'], '/k2/admin/module/shop/payer/edit.php?id=' . $payer['id']);

if ($post = $request->getPostAll()) {
    if ($fieldObj->update($field['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $field['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payer/field/?id=' . $payer['id']);
    }
} else {
    $request->setPostAll($field);
}

$admin->data['field'] = $field;
$admin->data['payer'] = $payer;

$admin->run();