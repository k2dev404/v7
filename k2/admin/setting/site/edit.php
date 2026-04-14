<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Design\Design;
use K2\Field\Field;
use K2\Section\Section;
use K2\Site\Site;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('setting');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Сайты', '/setting/site/');

$siteObj = new Site();
$sectionObj = new Section();
$designObj = new Design();
$fieldObj = new Field();

if (!$site = $siteObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/setting/site/');
}

$admin->addBreadcrumb($site['name'], '/setting/site/edit.php?id=' . $site['id']);
$admin->addTabs([
        [
            'title'  => 'Настройки',
            'url'    => '/setting/site/edit.php?id=' . $site['id'],
            'active' => true
        ],
        [
            'title' => 'Права доступа',
            'url'   => '/setting/site/permission.php?id=' . $site['id'],
        ]
    ]
);

if ($post = $request->getPostAll()) {
    if ($siteObj->update($site['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $site['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/setting/site/');
    }
} else {
    $request->setPostAll($site);
}

$design = [];
$list = $designObj->getList();
foreach ($list as $item) {
    $design[$item['id']] = $item['name'] . ' [' . $item['id'] . ']';
}

$section = [];
$list = $sectionObj->getList([
    'filter'  => [
        'site' => $site['id'],
    ],
    'orderBy' => [
        'left' => 'asc'
    ]
]);
foreach ($list as $item) {
    $section[$item['id']] = str_repeat('—', $item['level'] - 1) . ' ' . $item['name'];
}

$root = Application::getDocumentRoot();

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $site['id'],
        'cancel'  => '/k2/admin/setting/site/',
        'message' => $siteObj->getError()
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
            'title'    => 'Название',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'name'
            ]
        ],
        [
            'title' => 'Домен',
            'note'  => 'Без http://',
            'prop'  => [
                'type' => 'text',
                'name' => 'domain'
            ]
        ],
        [
            'title' => 'Сайт работает через https',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'https',
                'value' => 1,
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Псевдонимы',
            'note'    => 'Каждый на новой строке',
            'prop'    => [
                'type' => 'text',
                'name' => 'alias'
            ]
        ],
        [
            'title' => 'Путь к корневой папке веб-сервера',
            'note'  => '<a class="domain-add-root" onclick="k2.tool.addRoot(\'' . $root . '\')">вставить текущий путь</a>',
            'prop'  => [
                'type' => 'text',
                'name' => 'root'
            ]
        ],
        [
            'element'  => 'select',
            'title'    => 'Шаблон дизайна',
            'required' => true,
            'option'   => $design,
            'prop'     => [
                'name' => 'design'
            ]
        ],
        [
            'element'  => 'select',
            'title'    => 'Стартовая страница',
            'required' => true,
            'disabled' => true,
            'option'   => $section,
            'prop'     => [
                'name' => 'section_index'
            ]
        ],
        [
            'element'  => 'select',
            'title'    => 'Страница 404',
            'required' => true,
            'disabled' => true,
            'option'   => $section,
            'prop'     => [
                'name' => 'section_not_found'
            ]
        ]
    ],
    $fieldObj->getList(['filter' => ['table' => 'k2_site']])
);

$admin->run();