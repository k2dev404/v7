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

$path = base64_decode($request->get('path', Request::TYPE_STRING));

if ($path) {
    if (is_file($root . $path)) {
        $size = filesize($root . $path);
        $name = basename($path);

        header('Cache-control: private');
        header('Content-Type: application/octet-stream');
        header('Content-Length: ' . $size);
        header('Content-Disposition: filename="' . $name . '"');
        readfile($root . $path);

        exit;
    }
}