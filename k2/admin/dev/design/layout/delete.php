<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Application;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->checkSession();

$code = $request->get('code', $request::TYPE_STRING);

$root = Application::getDocumentRoot();

$file = $root . '/k2/dev/design-layout/' . $code . '.php';

if (file_exists($file)) {
    unlink($file);
}

Tools::redirect('/k2/admin/dev/design/layout/');