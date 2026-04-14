<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\User\Group;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user', 'group');
$admin->setH1('Список групп');
$admin->addBreadcrumb('Пользователи', '/user/');
$admin->addBreadcrumb('Группы', '/user/group/');

$groupObj = new Group();

$admin->showTable([
    [
        'table' => $groupObj->getTable(),
        'list'  => $groupObj->getList(),
        'type'  => 'group',
    ]
], $groupObj->getSettingFields(), [
    'url'    => '/k2/admin/user/group/',
    'button' => '<a href="add.php" class="btn btn-add ajax-link">Добавить группу</a>'
]);

$admin->run();