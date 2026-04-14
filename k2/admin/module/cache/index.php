<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Cache\Cache;
use K2\Cache\Page;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$cacheObj = new Cache();
$pageObj = new Page();

$admin->permission('module', 'cache');
$admin->setH1('Кеширование');
$admin->addBreadcrumb('Список модулей', '/module/');
$admin->addBreadcrumb('Кеширование', '/module/cache/');

$admin->addTabs([
        [
            'title'  => 'Очистка кеша',
            'url'    => '/module/cache/',
            'active' => true
        ],
        [
            'title' => 'Кеширование страниц',
            'url'   => '/module/cache/page/',
        ],
    ]
);

$action = $request->getPost('action', Request::TYPE_STRING);
$type = $request->getPost('type', Request::TYPE_STRING);

if ($action == 'clear') {
    if ($type == 'old') {
        $cacheObj->clear('/', false);
    }

    if ($type == 'static') {
        $cacheObj->clear('/css/');
        $cacheObj->clear('/js/');
        $pageObj->clear();
    }

    if ($type == 'page') {
        $pageObj->clear();
    }

    if ($type == 'all') {
        $cacheObj->clear('/');
        $pageObj->clear();
    }

    Tools::redirect('?type=' . $type . '&complete=1');
}

$admin->run();