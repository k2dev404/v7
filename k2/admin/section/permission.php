<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Section\Section;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$sectionObj = new Section();
$siteObj = new Site();
$userGroupObj = new Group();

if (!$section = $sectionObj->getById($request->get('section', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$admin->setH1($section['name']);

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$admin->permission('section_permission');

$admin->addTabs([
        [
            'title'  => 'Раздел',
            'url'    => '/section/edit.php?section=' . $section['id'],
            'active' => true
        ],
        [
            'title' => 'Наполнение',
            'url'   => '/section/?id=' . $section['id']
        ]
    ]
);

$admin->addSub([
        [
            'title' => 'Настройки',
            'url'   => '/section/edit.php?section=' . $section['id'],
        ],
        [
            'title' => 'Функционал',
            'url'   => '/section/container/?section=' . $section['id']
        ],
        [
            'title'  => 'Права доступа',
            'url'    => '/section/permission.php?section=' . $section['id'],
            'active' => true
        ]
    ]
);

$site = $siteObj->getById($section['site']);

$admin->data['list'] = $groups = $userGroupObj->getList([
    'orderBy' => [
        'id' => 'asc'
    ]
]);

if ($post = $request->getPostAll()) {
    $groupsKey = Tools::arrayKey($groups);

    foreach ($post['permission_section'] as $i => $value) {
        $permission = $groupsKey[$i]['permission_section'];
        $permission[$section['id']] = $value;

        $userGroupObj->update($i, ['permission_section' => $permission]);
    }

    if ($request->has('apply')) {
        Tools::redirect('?section=' . $section['id'] . '&complete=1');
    }

    Tools::redirect('?section=' . $section['id']);
} else {
    $request->setPost('permission', $site['permission']);

    $permissionSection = [];
    foreach ($groups as $item) {
        if ($item['id'] == 1) {
            continue;
        }

        if (!empty($item['permission_section'][$section['id']])) {
            $permissionSection[$item['id']] = $item['permission_section'][$section['id']];
        }
    }

    $request->setPost('permission_section', $permissionSection);
}

$admin->data['table_head'] = [
    'name'       => [
        'code' => 'name',
        'name' => 'Группа'
    ],
    'permission' => [
        'code' => 'permission',
        'name' => 'Права доступа'
    ],
];

$admin->data['table_sort'] = ['id' => 'asc'];

$admin->data['permission_action'] = [
    'default' => 'По умолчанию',
    'denied'  => 'Запретить',
    //'view' => 'Просмотр разделов',
    //'content' => 'Управление контентом',
    'edit'    => 'Управление разделом',
];

$admin->run();

