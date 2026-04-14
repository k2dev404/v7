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

if (!$redirect = $redirectObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/seo/redirect/');
}

if ($post = $request->getPostAll()) {
    if ($redirectObj->update($redirect['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $redirect['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/seo/redirect/');
    }
} else {
    $request->setPostAll($redirect);
}

$site = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $site[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $redirect['id'],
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