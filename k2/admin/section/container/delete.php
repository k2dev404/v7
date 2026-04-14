<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Section\Container;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('content_component');
$admin->checkSession();

$containerObj = new Container();

if (!$container = $containerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$containerObj->delete($container['id']);

Tools::redirect('/k2/admin/section/container/?section=' . $container['section']);