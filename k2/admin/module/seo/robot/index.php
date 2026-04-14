<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Seo\Redirect;
use K2\Site\Site;
use K2\System\Application;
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
            'title' => 'Перенаправление',
            'url'   => '/module/seo/redirect/'
        ],
        [
            'title' => 'Генератор sitemap.xml',
            'url'   => '/module/seo/sitemap/',
        ],
        [
            'title'  => 'Настройки robots.txt',
            'url'    => '/module/seo/robot/',
            'active' => true
        ]
    ]
);

$sites = [];
$options = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $options[$item['id']] = $item['name'];
    $sites[$item['id']] = $item;
}

$actual = current($sites);

$root = $actual['root'];

if ($requestSite = $request->getRequest('site', Request::TYPE_ASBINT)) {
    if (!empty($sites[$requestSite])) {
        $actual = $sites[$requestSite];
        $root = $actual['root'];
    }
}

if (!$root) {
    $root = Application::getDocumentRoot();
}

if ($post = $request->getPostAll()) {
    @file_put_contents($root . '/robots.txt', $request->getPost('content', Request::TYPE_STRING));

    Tools::redirect('/k2/admin/module/seo/robot/?site=' . $actual['id'] . '&complete=1');
} else {
    $request->setPost('site', $actual['id']);

    $file = $root . '/robots.txt';
    if (file_exists($file)) {
        $request->setPost('content', file_get_contents($file));
    }
}

$admin->showFrom(
    [
        'action' => '',
        'cancel' => '/k2/admin/module/seo/robot/',
        'button' => '<input type="submit" name="apply" value="Сохранить" class="btn form-sub-apply">'
    ],
    [
        [
            'element'  => 'select',
            'required' => true,
            'title'    => 'Сайт',
            'prop'     => [
                'name' => 'site',
                'id'   => 'robot-site',
            ],
            'option'   => $options
        ],
        [
            'element' => 'textarea',
            'title'   => 'Содержимое',
            'note'    => 'Файл ' . $root . '/robots.txt',
            'prop'    => [
                'name'  => 'content',
                'class' => 'textarea-full-height'
            ]
        ],
    ]
);

$admin->run();