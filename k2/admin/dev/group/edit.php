<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Group;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');

$componentGroupObj = new Group();

if (!$group = $componentGroupObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    exit;
}

$admin->data['group'] = $group;

if ($request->getPostAll()) {
    if ($componentGroupObj->update($group['id'], $request->getPostAll())) {
        Tools::redirect('/k2/admin/dev/component/');
    }
}

$admin->runAjax();