<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\DB\DB;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user', 'group');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Пользователи', '/user/');
$admin->addBreadcrumb('Группы', '/user/group/');

$groupObj = new Group();

if ($post = $request->getPostAll()) {
    if ($id = $groupObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/user/group/');
    }
}


$db = DB::getInstance();

$listDefault = [];

$list = $db->getList('k2_permission_default', [
    'orderBy' => [
        'sort' => 'asc'
    ]
]);

foreach ($list as $item) {
    $listDefault[($item['type'] == 'module' ? 'module' : 'admin')][] = $item;
}

$opt = [];
$list = $db->getList('k2_permission_type', [
    'orderBy' => [
        'sort' => 'asc'
    ]
]);

foreach ($list as $item) {
    $item['permission'] = $listDefault[$item['type']] ?? [];

    if (!$item['permission']) {
        continue;
    }

    $gr = [];
    foreach ($listDefault[$item['type']] as $per) {
        $gr[] = [
            'title' => $per['name'],
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'permission_default[' . $per['type'] . '][' . $per['key'] . ']',
                'value' => 1,
            ]
        ];
    }

    $opt[] = [
        'title'      => $item['name'],
        'group_list' => $gr
    ];
}

$fields = [
    [
        'title'    => 'Название',
        'required' => true,
        'prop'     => [
            'type' => 'text',
            'name' => 'name'
        ]
    ],
];

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/user/group/',
        'message' => $groupObj->getError()
    ],
    array_merge($fields, $opt)
);

$admin->run();