<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\IO\File;
use K2\IO\Dir;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('file-manager');

$root = Application::getDocumentRoot();

$dir = base64_decode($request->get('dir', Request::TYPE_STRING));
$type = $request->get('type', Request::TYPE_STRING);
$action = $request->getPost('action', Request::TYPE_STRING);
$name = $request->getPost('name', Request::TYPE_STRING);

if (!file_exists($root . $dir)) {
    exit;
}

if ($action == 'save') {
    if (strlen($name)) {
        if ($_GET['type'] == 'dir') {
            Dir::create($root . $dir . $name);
        }

        if ($_GET['type'] == 'file') {
            File::create($root . $dir . $name);
        }
    }

    Tools::redirect('/k2/admin/setting/file-manager/?dir=' . base64_encode($dir));
}

$admin->runAjax();