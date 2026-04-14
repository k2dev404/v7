<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$componentObj = new Component();

$admin->permission('dev');

if (!$component = $componentObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    exit;
}

if ($request->getPostAll()) {
    $file = $request->getPost('file', $request::TYPE_STRING);
    $name = $request->getPost('name', $request::TYPE_STRING);

    if (strlen($file) && strlen($name)) {
        $file = substr($file, 0, -4);

        $templates = $component['templates'];
        $templates[$file] = [
            'name'    => $name,
            'content' => $admin->getControllerTemplate('template.php')
        ];

        $componentObj->update($component['id'], ['templates' => $templates]);

        Tools::redirect('/k2/admin/dev/component/edit.php?id=' . $component['id'] . '#t' . $file);
    }
}

$admin->runAjax();