<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;
use K2\User\User;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Пользователи', '/user/');

$userObj = new User();
$groupObj = new Group();
$fieldObj = new Field();

if ($post = $request->getPostAll()) {
    if ($id = $userObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/user/');
    }
} else {
    if ($copy = $request->get('copy', Request::TYPE_ASBINT)) {
        if ($user = $userObj->getById($copy)) {
            unset($user['password']);

            $list = $fieldObj->getList([
                'filter' => [
                    'table' => 'k2_user'
                ]
            ]);

            foreach ($list as $item) {
                if ($item['type'] == 'file') {
                    unset($user[$item['code']]);
                }
            }

            $request->setPostAll($user);
        }
    }

    $request->setPost('active', 1);
}

$groups = [];
foreach ($groupObj->getList() as $item) {
    $groups[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/user/',
        'message' => $userObj->getError()
    ],
    [
        [
            'title' => 'Активность',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'active',
                'value' => 1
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
            'title' => 'Пароль',
            'prop'  => [
                'type'         => 'password',
                'name'         => 'password',
                'autocomplete' => 'off'
            ]
        ],
        [
            'element' => 'select',
            'title'   => 'Группа',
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