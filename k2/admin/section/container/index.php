<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\Field\Field;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new Container();
$componentObj = new Component();
$categoryObj = new Category();
$elementObj = new Element();
$fieldObj = new Field();

$requestSection = $request->get('section', $request::TYPE_ASBINT);

if (!$section = $sectionObj->getById($requestSection)) {
    Tools::redirect('/k2/admin/');
}

$admin->setH1($section['name']);

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$admin->addTabs([
        [
            'title'  => 'Раздел',
            'url'    => '/section/edit.php?section=' . $section['id'],
            'active' => true
        ],
        [
            'title' => 'Наполнение',
            'url'   => '/section/?id=' . $section['id']
        ]
    ]
);

$admin->addSub([
        [
            'title' => 'Настройки',
            'url'   => '/section/edit.php?section=' . $section['id'],
        ],
        [
            'title'  => 'Функционал',
            'url'    => '/section/container/?section=' . $section['id'],
            'active' => true
        ],
        [
            'title' => 'Права доступа',
            'url'   => '/section/permission.php?section=' . $section['id']
        ]
    ]
);

$admin->setTableHead(
    [
        'id'    => [
            'code' => 'id',
            'name' => 'id'
        ],
        'name'  => [
            'code' => 'name',
            'name' => 'Название'
        ],
        'component' => [
            'code' => 'component',
            'name' => 'Компонент'
        ],
        [
            'code' => 'action',
            'name' => 'Действие'
        ]
    ],
    [
        'sort' => 'asc'
    ]
);

$components = Tools::arrayKey($componentObj->getList());

$admin->data['list'] = $containerObj->getList([
    'filter'  => [
        'section' => $section['id']
    ],
    'orderBy' => $admin->data['table_sort']
]);

foreach ($admin->data['list'] as $i => $item) {
    if (!empty($item['component'])) {
        $admin->data['list'][$i]['component_name'] = $components[$item['component']]['name'];
    }
}

$admin->run();