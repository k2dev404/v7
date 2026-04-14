<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Seo\Page;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$pageObj = new Page();
$siteObj = new Site();

$admin->permission('module', 'seo');
$admin->setH1('Seo-инструменты');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Seo-инструменты', '/module/seo/page/');
$admin->addTabs([
        [
            'title'  => 'Редактор meta-тегов',
            'url'    => '/module/seo/page/',
            'active' => true
        ],
        [
            'title' => 'Шаблоны meta-тегов',
            'url'   => '/module/seo/template/',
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

if (!$page = $pageObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/seo/page/');
}

if ($post = $request->getPostAll()) {
    if ($pageObj->update($page['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $page['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/seo/page/');
    }
} else {
    $request->setPostAll($page);
}

$site = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $site[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $page['id'],
        'cancel'  => '/k2/admin/module/seo/page/',
        'message' => $pageObj->getError()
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
            'title'    => 'Ссылка',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'url'
            ]
        ],
        [
            'title' => 'Заголовок окна',
            'note'  => 'Тег &lt;title&gt;',
            'prop'  => [
                'type' => 'text',
                'name' => 'title'
            ]
        ],
        [
            'title' => 'Заголовок страницы',
            'note'  => 'Тег &lt;h1&gt;',
            'prop'  => [
                'type' => 'text',
                'name' => 'h1'
            ]
        ],
        [
            'title' => 'Описание страницы',
            'note'  => 'Тег &lt;description&gt;',
            'prop'  => [
                'type' => 'text',
                'name' => 'description'
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Текст после контента',
            'prop'    => [
                'name' => 'text',
                'cols' => 6
            ]
        ],
    ]
);

$admin->run();