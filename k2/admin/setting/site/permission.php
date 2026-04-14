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

$admin->permission('setting');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Сайты', '/setting/site/');

$siteObj = new Site();
$userGroupObj = new Group();

if (!$site = $siteObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/setting/site/');
}

$admin->addBreadcrumb($site['name'], '/setting/site/edit.php?id=' . $site['id']);
$admin->addTabs([
        [
            'title' => 'Настройки',
            'url'   => '/setting/site/edit.php?id=' . $site['id']
        ],
        [
            'title'  => 'Права доступа',
            'url'    => '/setting/site/permission.php?id=' . $site['id'],
            'active' => true
        ]
    ]
);

$admin->data['list'] = $groups = $userGroupObj->getList([
    'orderBy' => [
        'id' => 'asc'
    ]
]);

if ($post = $request->getPostAll()) {
    $siteObj->update($site['id'], $post);

    $groupsKey = Tools::arrayKey($groups);

    foreach ($post['permission_site'] as $i => $value) {
        $permission = $groupsKey[$i]['permission_site'];
        $permission[$site['id']] = $value;

        $userGroupObj->update($i, ['permission_site' => $permission]);
    }

    if ($_POST['apply']) {
        Tools::redirect('?id=' . $site['id'] . '&complete=1');
    }

    Tools::redirect('?id=' . $site['id']);
} else {
    $request->setPost('permission', $site['permission']);

    $permissionSite = [];
    foreach ($groups as $item) {
        if ($item['id'] == 1) {
            continue;
        }

        if (!empty($item['permission_site'][$site['id']])) {
            $permissionSite[$item['id']] = $item['permission_site'][$site['id']];
        }
    }

    $request->setPost('permission_site', $permissionSite);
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
    'edit'    => 'Управление разделами',
];

$admin->run();

