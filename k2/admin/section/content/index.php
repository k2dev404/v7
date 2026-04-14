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
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new K2\Section\Container();
$componentObj = new Component();
$categoryObj = new Category();
$elementObj = new Element();
$fieldObj = new Field();

$requestSection = $request->get('section', $request::TYPE_ASBINT);
$requestSectionComponent = $request->get('container', $request::TYPE_ASBINT);
$requestParent = $request->get('parent', $request::TYPE_ASBINT);

if (!$section = $sectionObj->getById($requestSection)) {
    Tools::redirect('/k2/admin/');
}

$container = [];
if ($requestSectionComponent) {
    if (!$container = $containerObj->getById($requestSectionComponent)) {
        Tools::redirect('/k2/admin/');
    }
}

$hasSnippet = false;

if ($container && !$container['component']) {
    $container = [];
    $hasSnippet = true;
}

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$admin->setH1($section['name']);

$admin->addTabs([
        [
            'title' => 'Раздел',
            'url'   => '/section/edit.php?section=' . $section['id']
        ],
        [
            'title'  => 'Наполнение',
            'url'    => '/section/content/?section=' . $section['id'] . '&container=' . ($container['id'] ?? 0),
            'active' => true
        ]
    ]
);

if (!$container) {
    if ($hasSnippet) {
        $admin->setContent('<div class="section-content-empty content-simple">Технический раздел</div>');
    } else {
        $admin->setContent('<div class="section-content-empty content-simple">Пустой раздел, в который можно <a href="/k2/admin/section/container/?section=' . $section['id'] . '">добавить функционал</a></div>');
    }

    $admin->run();

    return;
}

$component = $componentObj->getById($container['component']);

$parent = [];

if ($requestParent) {
    if (!$parent = $categoryObj->getById($component['code'], $requestParent)) {
        Tools::redirect('/k2/admin/');
    }

    $back = $categoryObj->getBack($component['code'], $parent['id']);

    foreach ($back as $item) {
        $admin->addBreadcrumb($item['name'], '/section/content/?section=' . $section['id'] . '&container=' . $item['container'] . '&parent=' . $item['id']);
    }
}

$sub = [];

$list = $containerObj->getList([
    'filter'  => [
        'section'     => $section['id'],
        'component !=' => 0
    ],
    'orderBy' => [
        'sort' => 'asc'
    ],
]);

foreach ($list as $item) {
    if (!$item['component']) {
        continue;
    }

    $subCurrent = [
        'title' => $item['name'],
        'url'   => '/section/content/?section=' . $section['id'] . '&container=' . $item['id']
    ];

    if ($item['id'] == $container['id']) {
        $subCurrent['active'] = true;
    }

    $sub[] = $subCurrent;
}

$admin->addSub($sub);

$fields = [
    'id'           => [
        'name'     => 'id',
        'active'   => 1,
        'align'    => 'center',
        'sortable' => 1
    ],
    //'name' => ['name' => 'Название', 'active' => 1, 'sortable' => 1],
    'sort'         => [
        'name'     => 'Сортировка',
        'active'   => 1,
        'sortable' => 1,
        'sort'     => 1,
        'align'    => 'center',
        'method'   => 'desc'
    ],
    'active'       => [
        'name'     => 'Активность',
        'active'   => 1,
        'format'   => 'checkbox',
        'align'    => 'center',
        'sortable' => 1
    ],
    'code'         => [
        'name'     => 'Символический код',
        'active'   => 0,
        'sortable' => 1
    ],
    'date_created' => [
        'name'     => 'Дата создания',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'date_time',
        'align'    => 'center'
    ],
    'date_updated' => [
        'name'     => 'Дата изменения',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'date_time',
        'align'    => 'center'
    ],
    'user_created' => [
        'name'     => 'Кем создана',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'user'
    ],
    'user_updated' => [
        'name'     => 'Кем изменена',
        'active'   => 0,
        'sortable' => 1,
        'format'   => 'user'
    ]
];

$parentId = $parent['id'] ?? 0;

$button = '<a href="' . $admin->getBaseDir() . 'element/add.php?section=' . $section['id'] . '&container=' . $container['id'] . '&category=' . $parentId . '&back=' . $admin->back . '" class="btn btn-add ajax-link">Добавить элемент</a>';

if (!empty($component['category'])) {
    $button = '<a href="' . $admin->getBaseDir() . 'category/add.php?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $parentId . '&back=' . $admin->back . '" class="btn btn-add ajax-link">Добавить категорию</a>' . $button;
}

if ($fieldObj->getList([
    'filter' =>
        [
            'table' => [
                $componentObj->getTable() . '_' . $component['code'] . '_category',
                $componentObj->getTable() . '_' . $component['code']
            ]
        ]
])) {
    $admin->showTable([
        [
            'table' => $componentObj->getTable() . '_' . $component['code'] . '_category',
            'list'  => $categoryObj->getList($component['code'], [
                'select' => $admin->getActualFields($fields, $componentObj->getTable() . '_' . $component['code'] . '_category', $componentObj->getTable() . '_' . $component['code'] . '_category', [
                    'id',
                    'parent',
                    'section',
                    'container'
                ]),
                'filter' => [
                    'container' => $container['id'],
                    'parent'    => $parentId
                ]
            ]),
            'type'  => 'category',
        ],
        [
            'table' => $componentObj->getTable() . '_' . $component['code'],
            'list'  => $elementObj->getList($component['code'], [
                'select' => $admin->getActualFields($fields, $componentObj->getTable() . '_' . $component['code'], $componentObj->getTable() . '_' . $component['code'] . '_category', [
                    'id',
                    'category',
                    'section',
                    'container'
                ]),
                'filter' => [
                    'container' => $container['id'],
                    'category'  => $parentId,
                ]
            ]),
            'type'  => 'element',
        ]
    ], $fields, [
        'show_table_setting' => true,
        'show_action_panel'  => true,
        'show_operation'     => [
            'delete',
            'active',
            'deactive'
        ],
        'url'                => '/k2/admin/section/content/?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . ($parent['id'] ?? 0),
        'button'             => $button
    ]);
} else {
    $admin->setContent('<div class="section-content-empty">Функциональный раздел</div>');
}

$admin->setAfterContent('<div class="message-down">Перейти в настройки <a href="/k2/admin/dev/component/edit.php?id=' . $component['id'] . '">компонента</a></div>');

$admin->run();