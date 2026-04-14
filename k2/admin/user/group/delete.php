<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\User\Group;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user');
$admin->checkSession();

$groupObj = new Group();

$id = $request->getRequest('id');

$ids = is_array($id) ? $id : [$id];

foreach ($ids as $value) {
    $groupObj->delete($value);
}

Tools::redirect('/k2/admin/user/group/');