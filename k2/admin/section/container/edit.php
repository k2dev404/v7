<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new Container();
$componentObj = new Component();

$requestSection = $request->get('section', $request::TYPE_ASBINT);

if (!$section = $sectionObj->getById($requestSection)) {
    Tools::redirect('/k2/admin/');
}

if (!$container = $containerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$section = $sectionObj->getById($container['section']);
$component = $componentObj->getById($container['component']);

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

if ($post = $request->getPostAll()) {
    if ($containerObj->update($container['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('/k2/admin/section/container/edit.php?section=' . $section['id'] . '&id=' . $container['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/section/container/?section=' . $section['id']);
    }
} else {
    $request->setPostAll($container);
}

$fields = [
    [
        'title' => 'Активность',
        'prop'  => [
            'type'  => 'checkbox',
            'name'  => 'active',
            'value' => 1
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
];

if (!$component['simple'] && !$containerObj->getList([
    'filter' => [
        'section' => $section['id'],
        'id !='    => $container['id'],
        [
            'operation'           => 'or',
            'category_template !=' => 0,
            'element_template !='  => 0
        ]
    ]
])) {
    if ($component['category']) {
        $fields[] = [
            'element' => 'select',
            'title'   => 'Шаблон автоматической генерации адреса категорий',
            'option'  => [
                0 => 'Отключен',
                1 => 'Простой',
                2 => 'Полный',
            ],
            'prop'    => [
                'name' => 'category_template'
            ]
        ];
    }

    $fields[] = [
        'element' => 'select',
        'title'   => 'Шаблон автоматической генерации адреса элементов',
        'option'  => [
            0 => 'Отключен',
            1 => 'Цифровой',
            2 => 'Символический',
        ],
        'prop'    => [
            'name' => 'element_template'
        ]
    ];
}

$admin->showFrom(
    [
        'action'  => 'edit.php?section=' . $section['id'] . '&id=' . $container['id'],
        'cancel'  => '/k2/admin/section/container/?section=' . $section['id'],
        'message' => $containerObj->getError()
    ],
    $fields
);

$admin->run();