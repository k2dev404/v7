<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var bool $isEditMode
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Element;
use K2\Section\Container;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');
$admin->checkSession();

$containerObj = new Container();
$componentObj = new Component();
$elementObj = new Element();

if (!$container = $containerObj->getById($request->get('container', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$component = $componentObj->getById($container['component']);

$elementObj->delete($component['code'], $request->get('id', $request::TYPE_ASBINT));

if ($isEditMode) {
    $admin->reloadParentPage();
}

Tools::redirect($_SERVER['HTTP_REFERER']);