<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Admin\SettingView;
use K2\Component\Component;
use K2\Section\Container;
use K2\System\Tools;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$containerObj = new Container();
$componentObj = new Component();
$settingViewObj = new SettingView();

if (!$container = $containerObj->getById($request->get('container', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$component = $componentObj->getById($container['component']);

$action = $request->getRequest('action', $request::TYPE_STRING);

if ($action) {
    if ($action == 'save') {
        $settingViewObj->save($componentObj->getTable() . '_' . $component['code'] . '_category', $request->getPostAll());
    }

    if ($action == 'reset') {
        $settingViewObj->reset($componentObj->getTable() . '_' . $component['code'] . '_category');
    }

    if ($back = $request->getRequest('back', $request::TYPE_STRING)) {
        Tools::redirect($back);
    }

    Tools::redirect('/k2/admin/');
}

$settingViewObj->show([
    $componentObj->getTable() . '_' . $component['code'] . '_category',
    $componentObj->getTable() . '_' . $component['code']
], $componentObj->getSettingFields());