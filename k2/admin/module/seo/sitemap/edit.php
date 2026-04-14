<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Module\Seo\Sitemap;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$sitemapObj = new Sitemap();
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
            'title' => 'Перенаправление',
            'url'   => '/module/seo/redirect/',
        ],
        [
            'title'  => 'Генератор sitemap.xml',
            'url'    => '/module/seo/sitemap/',
            'active' => true
        ],
        [
            'title' => 'Настройки robot.txt',
            'url'   => '/module/seo/robot/',
        ]
    ]
);

if (!$sitemap = $sitemapObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/seo/redirect/');
}

if ($request->get('make', $request::TYPE_ASBINT)) {
    if (!$site = $siteObj->getById($sitemap['site'])) {
        Tools::redirect('/k2/admin/module/seo/sitemap/');
    }

    $hex = md5(Tools::generatePassword(15));

    $session->set('k2ModSeoStart', [
        'id'  => $sitemap['id'],
        'hex' => $hex
    ]);

    $admin->data['sitemap'] = $sitemap;
}

if ($post = $request->getPostAll()) {
    if ($sitemapObj->update($sitemap['id'], $post)) {
        if ($request->has('make')) {
            Tools::redirect('edit.php?id=' . $sitemap['id'] . '&make=1&complete=1');
        }

        Tools::redirect('/k2/admin/module/seo/sitemap/');
    }
} else {
    $request->setPostAll($sitemap);
}

$site = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $site[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $sitemap['id'],
        'cancel'  => '/k2/admin/module/seo/sitemap/',
        'message' => $sitemapObj->getError(),
        'button'  => '
		<input type="submit" name="apply" value="Сохранить" class="btn form-sub-apply">
		<input type="submit" name="make" value="Сохранить и cгенерировать" class="btn form-sub-apply">
		<a href="/k2/admin/module/seo/sitemap/" class="btn btn-white form-sub-cancel ajax-link">Отменить</a>'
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
            'title'    => 'Название',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'name'
            ]
        ],
        [
            'title'    => 'Файл',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'file'
            ]
        ],
        [
            'title' => 'Учитывать правила robot.txt при генерировании sitemap ',
            'prop'  => [
                'type' => 'checkbox',
                'name' => 'robot'
            ]
        ],
        [
            'title' => 'Кол-во обрабатываемых ссылок за шаг',
            'prop'  => [
                'type' => 'text',
                'name' => 'maxlink'
            ]
        ],
        [
            'title' => 'Задержка в секундах перед следующим шагом',
            'prop'  => [
                'type' => 'text',
                'name' => 'delay'
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Настройки приоритетов',
            'note'    => 'Формат: ссылка[пробел]значение приоритета. Пример: http://www.example.com/catalog/ 0.8',
            'prop'    => [
                'name' => 'priority',
            ],
        ],
    ]
);

$admin->run();