<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\User\User;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user');
$admin->setH1('Список пользователей');
$admin->addBreadcrumb('Пользователи', '/user/');

$userObj = new User();

$admin->showTable([
    [
        'table' => $userObj->getTable(),
        'list' => $userObj->getList([
            'select' => $admin->getActualFields($userObj->getSettingFields(), $userObj->getTable())
        ]),
        'type' => 'user',
    ]
], $userObj->getSettingFields(), [
    'show_table_setting' => true,
    'show_action_panel' => true,
    'show_operation' => [
        'delete',
        'active',
        'deactive'
    ],
    'url' => '/k2/admin/user/',
    'button' => '<a href="add.php" class="btn btn-add ajax-link">Добавить пользователя</a>'
]);

$admin->run();