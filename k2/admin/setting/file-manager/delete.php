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

$type = $request->get('type', Request::TYPE_STRING);
$path = base64_decode($request->get('path', Request::TYPE_STRING));

$dirs = $request->getPost('dir', Request::TYPE_ARRAY);
$files = $request->getPost('file', Request::TYPE_ARRAY);

if ($dirs) {
    foreach ($dirs as $item) {
        Dir::delete($root . base64_decode($item));
    }
}

if ($files) {
    foreach ($files as $item) {
        File::delete($root . base64_decode($item));
    }
}

if ($path) {
    if ($type == 'dir') {
        Dir::delete($root . $path);
    }
    if ($type == 'file') {
        File::delete($root . $path);
    }
}

Tools::redirect($_SERVER['HTTP_REFERER']);