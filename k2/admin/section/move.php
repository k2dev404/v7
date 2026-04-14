<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Cache\Cache;
use K2\DB\DB;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;
use K2\User\User;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section');
$admin->checkSession();

$sectionObj = new Section();
$cacheObj = new Cache();
$db = DB::getInstance();

$type = $request->get('type', $request::TYPE_ASBINT);

if (!in_array($_GET['type'], [
    1,
    2
])) {
    exit;
}

if (!$from = $sectionObj->getById($request->get('from', $request::TYPE_ASBINT))) {
    exit;
}

if (!$to = $sectionObj->getById($request->get('to', $request::TYPE_ASBINT))) {
    exit;
}

if ($type == 1) {
    $sort = 0;

    $list = $sectionObj->getList([
        'filter'  => [
            'parent' => $to['id']
        ],
        'orderBy' => [
            'sort' => 'desc'
        ],
        'limit'   => 1
    ]);

    if ($list) {
        $sort = $list[0]['sort'] + 5;
    }

    $sectionObj->update($from['id'], [
        'parent' => $to['id'],
        'sort'   => $sort
    ]);

    $sectionObj->resort($admin->data['site_active']['id']);
}

if ($type == 2) {
    $list = $sectionObj->getList([
        'filter'  => [
            'parent' => $to['parent'],
        ],
        'orderBy' => [
            'left' => 'asc'
        ],
        'select'  => [
            'id',
            'name'
        ]
    ]);

    $sort = 0;

    $sections = [];
    foreach ($list as $item) {
        if ($item['id'] == $from['id']) {
            continue;
        }

        $sections[] = [
            'id'   => $item['id'],
            'name' => $item['name'],
            'sort' => $sort += 10,
        ];

        if ($item['id'] == $to['id']) {
            $sections[] = [
                'id'     => $from['id'],
                'parent' => $to['parent'],
                'name'   => $from['name'],
                'sort'   => $sort += 10,
            ];
        }
    }

    foreach ($sections as $item) {
        $update = [
            'sort' => $item['sort'],
        ];

        if (isset($item['parent'])) {
            $sectionObj->update($item['id'], [
                'sort'   => $item['sort'],
                'parent' => $item['parent'],
            ]);
        } else {
            $db->update($sectionObj->getTable(), ['sort' => $item['sort']], ['id' => $item['id']]);
        }
    }

    $sectionObj->resort($admin->data['site_active']['id']);
}

Tools::redirect($_SERVER['HTTP_REFERER']);