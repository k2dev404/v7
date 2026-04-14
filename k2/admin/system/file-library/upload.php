<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\FileManager\File;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$fileManagerObj = new File();

$admin->permission('file-library');

$dir = $request->get('dir', $request::TYPE_ASBINT);
$action = $request->getPost('action', $request::TYPE_STRING);

if ($action == 'upload' && $post = $request->getPostAll() && !empty($_FILES['file']['tmp_name'])) {
    $root = Application::getDocumentRoot();

    foreach ($_FILES['file']['tmp_name'] as $i => $path) {
        $file = [
            'tmp_name' => $_FILES['file']['tmp_name'][$i],
            'name'     => $_FILES['file']['name'][$i],
        ];

        $fileManagerObj->add($file, ['dir' => $dir]);
    }

    Tools::redirect('manager.php?dir=' . $dir);
}

$admin->runAjax();