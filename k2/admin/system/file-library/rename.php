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

$admin->permission('file-library');

$dirManagerObj = new Dir();

if (!$dir = $dirManagerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('manager.php');
}

$admin->data['name'] = $dir['name'];

$action = $request->getPost('action', $request::TYPE_STRING);

if ($post = $request->getPostAll()) {
    if (!empty($post['name'])) {
        $dirManagerObj->update($dir['id'], $_POST);

        Tools::redirect('manager.php?dir=' . $dir['parent']);
    }
}

$admin->runAjax();