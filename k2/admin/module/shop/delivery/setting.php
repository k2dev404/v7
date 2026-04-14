<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Admin\SettingView;
use K2\Module\Shop\Delivery;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$entityObj = new Delivery();
$settingViewObj = new SettingView();

$admin->permission('module', 'shop');

$action = $request->getRequest('action', $request::TYPE_STRING);

if ($action == 'save') {
    $settingViewObj->save($entityObj->getTable(), $request->getPostAll());
    Tools::redirect('/k2/admin/module/shop/delivery/');
}

if ($action == 'reset') {
    $settingViewObj->reset($entityObj->getTable());
    Tools::redirect('/k2/admin/module/shop/delivery/');
}

$settingViewObj->show(
    [
        $entityObj->getTable()
    ],
    $entityObj->getSettingFields(), [
        'hidden_preview' => true
    ]
);

$admin->runAjax();