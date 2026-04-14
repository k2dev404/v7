<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\FileManager\Dir;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$dirManagerObj = new Dir();

$admin->permission('file-library');

$dir = $request->get('name', $request::TYPE_ASBINT);
$action = $request->getPost('action', $request::TYPE_STRING);

if ($action == 'save' && $post = $request->getPostAll()) {
    $dirManagerObj->add($post);

    Tools::redirect('manager.php?dir=' . $dir);
}

$admin->runAjax();