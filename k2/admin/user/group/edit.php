<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;
use K2\DB\DB;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('user', 'group');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Пользователи', '/user/');
$admin->addBreadcrumb('Группы', '/user/group/');

$groupObj = new Group();
$db = DB::getInstance();

if (!$group = $groupObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/user/group/');
}

if ($post = $request->getPostAll()) {
    if ($group['id'] == 1) {
        $post['permission_default'] = $group['permission_default'];
        $post['permission_site'] = $group['permission_site'];
        $post['permission_section'] = $group['permission_section'];
    }

    if ($groupObj->update($group['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $group['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/user/group/');
    }
} else {
    $request->setPostAll($group);
}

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
        $fields = [
            'title' => $per['name'],
            'prop'  => [
                'type' => 'checkbox',
                'name' => 'permission_default[' . $per['type'] . '][' . $per['key'] . ']'
            ],
            'value' => 1,
        ];

        if ($group['id'] == 1) {
            $fields['prop']['checked'] = 1;
            $fields['prop']['disabled'] = 1;
        }

        $gr[] = $fields;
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
        'action'  => 'edit.php?id=' . $group['id'],
        'cancel'  => '/k2/admin/user/group/',
        'message' => $groupObj->getError()
    ],
    array_merge($fields, $opt)
);

$admin->run();