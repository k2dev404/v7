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

$admin->permission('dev');
$admin->checkSession();

$componentObj = new Component();

if (!$component = $componentObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    exit;
}

$code = $request->get('code', $request::TYPE_STRING);

if (!empty($component['templates'][$code])) {
    $templates = $component['templates'];

    unset($templates[$code]);

    $componentObj->update($component['id'], ['templates' => $templates]);

    unlink($_SERVER['DOCUMENT_ROOT'] . '/k2/dev/component/' . $component['code'] . '/templates/' . $code . '.php');
}

Tools::redirect('/k2/admin/dev/component/edit.php?id=' . $component['id']);