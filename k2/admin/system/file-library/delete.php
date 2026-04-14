<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\FileManager\Dir;
use K2\FileManager\File;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$dirManagerObj = new Dir();
$fileManagerObj = new File();

$admin->permission('file-library');

$type = $request->get('type', $request::TYPE_STRING);
$id = $request->get('id', $request::TYPE_ASBINT);

if ($type == 'dir') {
    $dirManagerObj->delete($id);
}

if ($type == 'file') {
    $fileManagerObj->delete($id);
}

Tools::redirect($_SERVER['HTTP_REFERER']);