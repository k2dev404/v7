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

$admin->permission('file-manager');

$root = Application::getDocumentRoot();

$path = base64_decode($request->get('path', Request::TYPE_STRING));

if (!file_exists($root . $path)) {
    exit;
}

$admin->data['name'] = basename($root . $path);
$action = $request->getPost('action', Request::TYPE_STRING);
$rename = $request->getPost('name', Request::TYPE_STRING);

if ($action == 'rename') {
    $dir = dirname($path) . '/';

    if (strlen($rename)) {
        rename($root . $path, $root . $dir . $rename);
    }

    Tools::redirect('/k2/admin/setting/file-manager/?dir=' . base64_encode($dir));
}

$admin->runAjax();