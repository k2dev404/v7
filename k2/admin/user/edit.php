<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;
use K2\User\User;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Пользователи', '/user/');



$userObj = new User();
$groupObj = new Group();
$fieldObj = new Field();

if (!$user = $userObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/user/');
}

$admin->addBreadcrumb($user['login'], '/user/edit.php?id=' . $user['id']);

if ($request->getPostAll()) {
    if ($userObj->update($user['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $user['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/user/');
    }
} else {
    unset($user['password']);
    $request->setPostAll($user);
}

$current = Application::getInstance()->getCurrent();

$groups = [];
foreach ($groupObj->getList() as $item) {
    $groups[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $_GET['id'],
        'cancel'  => '/k2/admin/user/',
        'message' => $userObj->getError()
    ],
    [
        [
            'title' => 'Активность',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'active',
                'value' => 1,
            ]
        ],
        [
            'title'    => 'Логин',
            'required' => true,
            'prop'     => [
                'type'         => 'text',
                'name'         => 'login',
                'autocomplete' => 'off'
            ]
        ],
        [
            'title'    => 'E-mail',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'email'
            ]
        ],
        [
            'title' => 'Новый пароль',
            'prop'  => [
                'type'         => 'password',
                'name'         => 'password',
                'autocomplete' => 'off'
            ]
        ],
        [
            'element' => 'select',
            'title'   => 'Группа',
            'disabled' => $current['user']['id'] === $user['id'],
            'prop'    => [
                'type' => 'text',
                'name' => 'group',
            ],
            'option'  => $groups
        ]
    ],
    $fieldObj->getList([
        'filter' => [
            'table' => 'k2_user'
        ]
    ])
);

$admin->run();