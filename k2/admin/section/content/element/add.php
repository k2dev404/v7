<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var bool $isEditMode
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\Field\Field;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;
use K2\User\User;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new K2\Section\Container();
$componentObj = new Component();
$categoryObj = new Category();
$elementObj = new Element();
$fieldObj = new Field();
$userObj = new User();

$requestContainer = $request->get('container', $request::TYPE_ASBINT);
$requestParent = $request->get('parent', $request::TYPE_ASBINT);
$requestCategory = $request->get('category', $request::TYPE_ASBINT);
$requestTab = $request->getRequest('tab', $request::TYPE_ASBINT);

if (!$container = $containerObj->getById($requestContainer)) {
    Tools::redirect('/k2/admin/');
}

$section = $sectionObj->getById($container['section']);
$component = $componentObj->getById($container['component']);

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$category = [];

if ($requestCategory) {
    $back = $categoryObj->getBack($component['code'], $requestCategory);
    foreach ($back as $item) {
        $admin->addBreadcrumb($item['name'], '/section/content/?section=' . $section['id'] . '&container=' . $item['container'] . '&parent=' . $item['id']);
        $category = $item;
    }
}

$categoryId = $category['id'] ?? 0;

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
$admin->setH1($section['name']);
$admin->addTabs([
        [
            'title' => 'Раздел',
            'url'   => '/section/edit.php?section=' . $section['id']
        ],
        [
            'title'  => 'Наполнение',
            'url'    => '/section/content/?section=' . $section['id'] . '&container=' . $container['id'],
            'active' => true
        ]
    ]
);

$userFields = $fieldObj->getList([
    'filter'  =>
        [
            'table' => $componentObj->getTable() . '_' . $component['code']
        ],
    'orderBy' => [
        'sort' => 'asc'
    ],
]);

if ($post = $request->getPostAll()) {
    $post['section'] = $section['id'];
    $post['container'] = $container['id'];
    $post['category'] = $categoryId;

    if ($id = $elementObj->add($component['code'], $post)) {
        if ($isEditMode) {
            $admin->reloadParentPage();
        }

        if ($request->has('apply')) {
            Tools::redirect('/k2/admin/section/content/element/edit.php?section=' . $section['id'] . '&container=' . $container['id'] . '&category=' . $categoryId . '&id=' . $id . '&tab=' . $requestTab . '&complete=1');
        }

        if ($back = $request->getPost('back', $request::TYPE_STRING)) {
            Tools::redirect($back);
        }

        Tools::redirect('/k2/admin/section/content/?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $categoryId);
    }
} else {
    if ($requestCopy = $request->get('copy', $request::TYPE_ASBINT)) {
        if ($copy = $elementObj->getById($component['code'], $requestCopy)) {
            foreach ($userFields as $field) {
                if ($field['type'] == 'file') {
                    unset($copy[$field['code']]);
                }
            }

            $request->setPostAll($copy);
        }
    }

    $sort = 10;
    $list = $elementObj->getList($component['code'], [
        'filter'  => [
            'container' => $container['id'],
            'category'  => $categoryId
        ],
        'orderBy' => [
            'sort' => 'desc'
        ],
        'limit'   => 1
    ]);

    if ($list) {
        $sort = $list[0]['sort'] + 10;
    }

    $request->setPost('active', 1);
    $request->setPost('sort', $sort);
}

$mainFields = [
    [
        'title' => 'Активность',
        'prop'  => [
            'type'  => 'checkbox',
            'name'  => 'active',
            'value' => 1,
        ]
    ]
];

if ($container['element_template'] > 1) {
    $name = 'Название';

    foreach ($userFields as $i => $item) {
        if ($item['code'] == 'name') {
            $name = $item['name'];

            unset($userFields[$i]);

            break;
        }
    }

    $mainFields[] = [
        'title'         => $name,
        'required'      => true,
        'transcription' => [
            'lock' => false
        ],
        'prop'          => [
            'type'         => 'text',
            'name'         => 'name',
            'autocomplete' => 'off',
            'id'           => 'transcription-from'
        ]
    ];

    $mainFields[] = [
        'title'         => 'Символический код',
        'required'      => true,
        'transcription' => [
            'lock' => false
        ],
        'prop'          => [
            'type'         => 'text',
            'name'         => 'code',
            'autocomplete' => 'off',
            'id'           => 'transcription-to'
        ]
    ];
}

$admin->showTabsForm(
    [
        'action'  => 'add.php?section=' . $section['id'] . '&container=' . $container['id'] . '&category=' . $categoryId . opt($isEditMode, '&edit_mode=' . $isEditMode),
        'message' => $elementObj->getError(),
        'cancel'  => '/k2/admin/section/content/?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $categoryId
    ],
    [
        [
            'title'  => 'Основные',
            'fields' => $mainFields
        ],
        [
            'title'  => 'Дополнительные',
            'fields' => [
                [
                    'title' => 'Сортировка',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'sort',
                    ]
                ],
                [
                    'title' => 'Заголовок окна',
                    'note'  => 'Тег &lt;title&gt;',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'seo_title',
                    ]
                ],
                [
                    'title' => 'Заголовок страницы',
                    'note'  => 'Тег &lt;h1&gt;',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'seo_h1',
                    ]
                ],
                [
                    'title' => 'Описание страницы',
                    'note'  => 'Тег &lt;description&gt;',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'seo_description',
                    ]
                ]
            ]
        ]
    ],
    $userFields
);

$admin->run();