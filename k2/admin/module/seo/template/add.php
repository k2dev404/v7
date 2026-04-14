<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Module\Seo\Template;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$templateObj = new Template();
$siteObj = new Site();
$componentObj = new Component();

$admin->permission('module', 'seo');
$admin->setH1('Seo-инструменты');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Seo-инструменты', '/module/seo/page/');

$admin->addTabs([
        [
            'title' => 'Редактор meta-тегов',
            'url'   => '/module/seo/page/',
        ],
        [
            'title'  => 'Шаблоны meta-тегов',
            'url'    => '/module/seo/template/',
            'active' => true
        ],
        [
            'title' => 'Перенаправление',
            'url'   => '/module/seo/redirect/',
        ],
        [
            'title' => 'Генератор sitemap.xml',
            'url'   => '/module/seo/sitemap/',
        ],
        [
            'title' => 'Настройки robot.txt',
            'url'   => '/module/seo/robot/',
        ]
    ]
);

if ($post = $request->getPostAll()) {
    if ($id = $templateObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/seo/template/');
    }
} else {
    $request->setPost('active', 1);
}

$site = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $site[$item['id']] = $item['name'];
}

$component = [];
$list = $componentObj->getList();
foreach ($list as $item) {
    $component[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/module/seo/template/',
        'message' => $templateObj->getError()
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
            'element'  => 'select',
            'required' => true,
            'title'    => 'Сайт',
            'prop'     => [
                'name' => 'site',
            ],
            'option'   => $site
        ],
        [
            'element'  => 'select',
            'required' => true,
            'title'    => 'Компонент',
            'prop'     => [
                'name' => 'component',
            ],
            'option'   => $component
        ],
    ]
);

$admin->run();