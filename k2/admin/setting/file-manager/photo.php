<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\IO\File;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$root = Application::getDocumentRoot();

$admin->permission('file-manager');

$path = base64_decode($request->get('path', Request::TYPE_STRING));

if (!file_exists($root . $path)) {
    exit;
}

$admin->data['format'] = $path;

$admin->runAjax();