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

$requestSection = $request->get('section', $request::TYPE_ASBINT);
$requestContainer = $request->get('container', $request::TYPE_ASBINT);
$requestTab = $request->getRequest('tab', $request::TYPE_ASBINT);

if (!$container = $containerObj->getById($requestContainer)) {
    Tools::redirect('/k2/admin/');
}

$section = $sectionObj->getById($container['section']);
$component = $componentObj->getById($container['component']);

if (!$category = $categoryObj->getById($component['code'], $request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$parent = [];

if ($category['parent']) {
    $back = $categoryObj->getBack($component['code'], $category['parent']);
    foreach ($back as $item) {
        $admin->addBreadcrumb($item['name'], '/section/content/?section=' . $section['id'] . '&container=' . $item['container'] . '&parent=' . $category['parent']);
        $parent = $item;
    }
}

$sub = [];

$list = $containerObj->getList([
    'filter'  => [
        'section' => $section['id'],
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

if ($post = $request->getPostAll()) {
    if ($categoryObj->update($component['code'], $category['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('/k2/admin/section/content/category/edit.php?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $category['parent'] . '&id=' . $category['id'] . '&tab=' . $requestTab . '&complete=1');
        }

        if ($back = $request->getPost('back', Request::TYPE_STRING)) {
            Tools::redirect($back);
        }

        Tools::redirect('/k2/admin/section/content/?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $category['parent']);
    }
} else {
    $request->setPostAll($category);
}


$userFields = $fieldObj->getList([
    'filter' =>
        [
            'table' => $componentObj->getTable() . '_' . $component['code'] . '_category'
        ]
]);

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

if ($container['category_template']) {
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


$users = Tools::arrayKey($userObj->getList([
    'select' =>
        [
            'id',
            'login'
        ]
]));

$info = '<p><span class="form-info-item-title">Дата создания:</span>' . Tools::dateFormat($category['date_created']);

if (!empty($users[$category['user_created']])) {
    $info .= '<a href="/k2/admin/user/edit.php?id=' . $category['user_created'] . '" class="form-info-login">' . html($users[$category['user_created']]['login']) . '</a>';
}

$info .= '</p>';

if ($date = Tools::dateFormat($category['date_updated'])) {
    $info .= '<p><span class="form-info-item-title">Дата изменения:</span>' . Tools::dateFormat($date);

    if (!empty($users[$category['user_updated']])) {
        $info .= '<a href="/k2/admin/user/edit.php?id=' . $category['user_updated'] . '" class="form-info-login">' . html($users[$category['user_updated']]['login']) . '</a>';
    }

    $info .= '</p>';
}

$site = $admin->data['site_active'];

if (!empty($category['url'])) {
    $url = 'http' . opt($site['https'], 's') . '://' . ($site['domain'] ?: $_SERVER['HTTP_HOST']) . $category['url'];

    $info .= '<p><a href="' . $url . '" target="_blank">' . $url . '</a></p>';
}

$admin->showTabsForm(
    [
        'action'  => 'edit.php?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $category['parent'] . '&id=' . $category['id'],
        'message' => $categoryObj->getError(),
        'cancel'  => '/k2/admin/section/content/?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $category['parent']
    ],
    [
        [
            'title'  => 'Основные',
            'fields' => $mainFields
        ],
        [
            'title'  => 'Дополнительные',
            'info'   => $info,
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