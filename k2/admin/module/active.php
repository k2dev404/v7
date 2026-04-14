<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Module;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$moduleObj = new Module();
$cacheObj = new K2\Cache\Cache();

$admin->permission('module');
$admin->checkSession();



if ($module = $moduleObj->getByCode($request->get('module', Request::TYPE_STRING))) {
    $moduleObj->update($module['code'], ['active' => 1]);
    $cacheObj->clear('/admin/');
}

Tools::redirect('/k2/admin/module/');