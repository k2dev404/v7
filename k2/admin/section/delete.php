<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section');
$admin->checkSession();

$sectionObj = new Section();

$sectionObj->delete($request->get('id', $request::TYPE_ASBINT));

Tools::redirect('/k2/admin/');