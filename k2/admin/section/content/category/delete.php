<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Category;
use K2\Section\Container;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');
$admin->checkSession();

$containerObj = new Container();
$componentObj = new Component();
$categoryObj = new Category();

if (!$container = $containerObj->getById($request->get('container', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$component = $componentObj->getById($container['component']);

$categoryObj->delete($component['code'], $request->get('id', $request::TYPE_ASBINT));

Tools::redirect($_SERVER['HTTP_REFERER']);