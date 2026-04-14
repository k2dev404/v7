<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$fieldObj = new Field();
$addressObj = new Address();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/address/');
}

$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Способы доставки',
            'url'   => '/module/shop/delivery/',
        ],
        [
            'title'  => 'Адрес доставки',
            'url'    => '/module/shop/delivery/address/',
            'active' => true
        ]
    ]
);

if ($post = $request->getPostAll()) {
    if ($fieldObj->update($field['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $field['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/delivery/address/');
    }
} else {
    $request->setPostAll($field);
}

$admin->data['field'] = $field;

$admin->run();