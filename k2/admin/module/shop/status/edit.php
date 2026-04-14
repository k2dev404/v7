<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Status;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$statusObj = new Status();

if (!$status = $statusObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/status/');
}

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addBreadcrumb($status['name'], '/k2/admin/module/shop/status/edit.php?id=' . $status['id']);

if ($post = $request->getPostAll()) {
    if ($statusObj->update($status['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $status['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/status/');
    }
} else {
    $request->setPostAll($status);
}

$fields = [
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
];

if ($status['system']) {
    $fields[1]['prop']['disabled'] = '';
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $status['id'],
        'cancel'  => '/k2/admin/module/shop/status/',
        'message' => $statusObj->getError()
    ],
    $fields
);

$admin->run();