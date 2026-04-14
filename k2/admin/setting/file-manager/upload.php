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

$dir = base64_decode($request->get('dir', Request::TYPE_STRING));

if ($request->getPost('action', Request::TYPE_STRING) == 'upload') {
    if (!empty($_FILES['file']['tmp_name'])) {
        foreach ($_FILES['file']['tmp_name'] as $i => $path) {
            File::copy($path, $root . $dir . $_FILES['file']['name'][$i]);
        }
    }

    Tools::redirect('/k2/admin/setting/file-manager/?dir=' . base64_encode($dir));
}

$admin->runAjax();