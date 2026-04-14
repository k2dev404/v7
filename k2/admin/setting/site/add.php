<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('setting');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Сайты', '/setting/site/');

$siteObj = new K2\Site\Site();
$designObj = new K2\Design\Design();
$fieldObj = new K2\Field\Field();

if ($post = $request->getPostAll()) {
    if ($id = $siteObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/setting/site/');
    }
} else {
    $request->setPost('active', 1);
}

$design = [];
$list = $designObj->getList();
foreach ($list as $item) {
    $design[$item['id']] = $item['name'] . ' [' . $item['id'] . ']';
}

$admin->showFrom(
    [
        'action'  => 'add.php',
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
            'note'  => '<a class="domain-add-root" onclick="k2.tool.addRoot(\'' . Application::getDocumentRoot() . '\')">вставить текущий путь</a>',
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
        ]
    ],
    $fieldObj->getList(['filter' => ['table' => 'k2_site']])
);

$admin->run();