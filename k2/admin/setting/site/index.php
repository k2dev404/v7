<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\DB\DB;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$siteObj = new K2\Site\Site();
$sectionObj = new K2\Section\Section();
$db = DB::getInstance();

$admin->permission('setting');
$admin->setH1('Список сайтов');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Сайты', '/setting/site/');

$admin->setTableHead(
    [
        'id'   => [
            'code' => 'id',
            'name' => 'id',
            'sort' => true
        ],
        'name' => [
            'code' => 'name',
            'name' => 'Название',
            'sort' => true
        ],
        [
            'code' => 'action',
            'name' => 'Действие'
        ]
    ]
);

$list = $db->getList('k2_section', [
    'select' => [
        'site',
        'id'
    ]
]);

$sections = [];
foreach ($list as $item) {
    if (!isset($sections[$item['site']])) {
        $sections[$item['site']] = 0;
    }

    $sections[$item['site']]++;
}

$admin->data['list'] = $siteObj->getList([
    'orderBy' => $admin->data['table_sort']
]);

foreach ($admin->data['list'] as $item) {
    $admin->data['site_section'][$item['id']] = $sections[$item['id']] > 2;
}

$admin->run();

