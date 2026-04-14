<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('setting');
$admin->checkSession();

$siteObj = new Site();
$siteObj->delete($request->get('id', $request::TYPE_ASBINT));

Tools::redirect('/k2/admin/setting/site/');