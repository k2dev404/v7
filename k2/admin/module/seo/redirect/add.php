<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Seo\Redirect;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$redirectObj = new Redirect();
$siteObj = new Site();

$admin->permission('module', 'seo');
$admin->setH1('Seo-инструменты');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Seo-инструменты', '/module/seo/page/');

$admin->addTabs([
        [
            'title' => 'Редактор meta-тегов',
            'url'   => '/module/seo/page/'
        ],
        [
            'title' => 'Шаблоны meta-тегов',
            'url'   => '/module/seo/template/',
        ],
        [
            'title'  => 'Перенаправление',
            'url'    => '/module/seo/redirect/',
            'active' => true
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
    if ($id = $redirectObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/seo/redirect/');
    }
} else {
    $request->setPost('active', 1);
}

$site = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $site[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/module/seo/redirect/',
        'message' => $redirectObj->getError()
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
            'title'    => 'Откуда',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'from'
            ]
        ],
        [
            'title'    => 'Куда',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'to'
            ]
        ],
    ]
);

$admin->run();