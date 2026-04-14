<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\Section\Container;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');
$admin->checkSession();

$containerObj = new Container();
$componentObj = new Component();
$categoryObj = new Category();
$elementObj = new Element();

if (!$container = $containerObj->getById($request->getPost('container', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$component = $componentObj->getById($container['component']);

if ($cat = $request->getPost('cat', $request::TYPE_ARRAY)) {
    foreach ($cat as $id) {
        $categoryObj->update($component['code'], $id, ['active' => 0]);
    }
}

if ($elm = $request->getPost('elm', $request::TYPE_ARRAY)) {
    foreach ($elm as $id) {
        $elementObj->update($component['code'], $id, ['active' => 0]);
    }
}

Tools::redirect($_SERVER['HTTP_REFERER']);