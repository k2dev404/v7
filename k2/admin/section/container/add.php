<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Group;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new Container();
$componentObj = new Component();
$componentGroupObj = new Group();

$requestSection = $request->get('section', $request::TYPE_ASBINT);
$requestComponent = $request->getRequest('component', $request::TYPE_ASBINT);

if (!$section = $sectionObj->getById($requestSection)) {
    Tools::redirect('/k2/admin/');
}

$components = Tools::arrayKey($componentObj->getList());
$component = !empty($components[$requestComponent]) ? $components[$requestComponent] : current($components);

$admin->setH1($section['name']);

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$admin->addTabs([
        [
            'title' => 'Раздел',
            'url' => '/section/edit.php?section=' . $section['id'],
            'active' => true
        ],
        [
            'title' => 'Наполнение',
            'url' => '/section/?id=' . $section['id']
        ]
    ]
);

$admin->addSub([
        [
            'title' => 'Настройки',
            'url' => '/section/edit.php?section=' . $section['id'],
        ],
        [
            'title' => 'Функционал',
            'url' => '/section/container/?section=' . $section['id'],
            'active' => true
        ],
        [
            'title' => 'Права доступа',
            'url' => '/section/permission.php?section=' . $section['id']
        ]
    ]
);


$componentGroup = $componentGroupObj->getList();

$optionComponent = [];

foreach ($componentGroup as $bg) {
    $item = [];
    foreach ($components as $b) {
        if ($bg['id'] == $b['component_group']) {
            $item[$b['id']] = $b['name'];
        }
    }
    $optionComponent[$bg['name']] = $item;
}

if ($post = $request->getPostAll()) {
    if ($id = $containerObj->add($section['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('/k2/admin/section/container/edit.php?section=' . $section['id'] . '&id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/section/container/?section=' . $section['id']);
    }
} else {
    $request->setPostAll([
        'active' => 1,
        'name' => $component['name'],
        'component' => $component['id']
    ]);
}

$fields = [
    [
        'title' => 'Активность',
        'prop' => [
            'type' => 'checkbox',
            'name' => 'active',
            'value' => 1
        ]
    ],
    [
        'element' => 'select',
        'title' => 'Компонент',
        'option' => $optionComponent,
        'prop' => [
            'name' => 'component'
        ]
    ],
    [
        'title' => 'Название',
        'required' => true,
        'prop' => [
            'type' => 'text',
            'name' => 'name'
        ]
    ],
];

$admin->showFrom(
    [
        'action' => 'add.php?section=' . $section['id'],
        'cancel' => '/k2/admin/section/container/?section=' . $section['id'],
        'message' => $containerObj->getError()
    ],
    $fields
);

$admin->run();