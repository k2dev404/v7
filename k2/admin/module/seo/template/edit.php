<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Field\Field;
use K2\Module\Seo\Template;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$templateObj = new Template();
$siteObj = new Site();
$componentObj = new Component();
$fieldObj = new Field();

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
            'title'  => 'Шаблоны meta-тегов',
            'url'    => '/module/seo/template/',
            'active' => true
        ],
        [
            'title' => 'Перенаправление',
            'url'   => '/module/seo/redirect/',
        ],
        [
            'title' => 'Генератор sitemap.xml',
            'url'   => '/module/seo/sitemap/',
        ],
        [
            'title' => 'Настройки robot.txt',
            'url'   => '/module/seo/robot/',
        ]
    ]
);


if (!$template = $templateObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/seo/template/');
}

if ($post = $request->getPostAll()) {
    if ($templateObj->update($template['id'], $post)) {
        $tab = $request->getPost('tab', $request::TYPE_ASBINT);

        if ($request->has('apply')) {
            Tools::redirect('?id=' . $template['id'] . '&tab=' . $tab . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/seo/template/');
    }
} else {
    $request->setPostAll($template);
}

$admin->data['component'] = $component = $componentObj->getById($template['component']);

$sites = [];
$list = $siteObj->getList();
foreach ($list as $item) {
    $sites[$item['id']] = $item['name'];
}

$components = [];
$list = $componentObj->getList();
foreach ($list as $item) {
    $components[$item['id']] = $item['name'];
}

$admin->data['field'] = [
    'section'  => [
        [
            'code' => 'section.name',
            'name' => 'Название',
        ]
    ],
    'category' => [],
    'element'  => [],
];

$list = $fieldObj->getList([
    'filter' => [
        'table' => 'k2_section',
        'type'  => [
            'input',
            'hidden'
        ]
    ]
]);

foreach ($list as $item) {
    $admin->data['field']['section'][] = [
        'code' => 'section.' . $item['code'],
        'name' => $item['name'],
    ];
}

if ($component['category']) {
    $list = $fieldObj->getList([
        'filter' => [
            'table' => 'k2_component_' . $component['code'] . '_category',
            'type'  => [
                'input',
                'hidden'
            ]
        ]
    ]);

    foreach ($list as $item) {
        $admin->data['field']['category'][] = [
            'code' => 'category.' . $item['code'],
            'name' => $item['name'],
        ];
    }
}

$list = $fieldObj->getList([
    'filter' => [
        'table' => 'k2_component_' . $component['code'],
        'type'  => [
            'input',
            'hidden'
        ]
    ]
]);

foreach ($list as $item) {
    $admin->data['field']['element'][] = [
        'code' => 'element.' . $item['code'],
        'name' => $item['name'],
    ];
}

$fields = [
    [
        'title'  => 'Настройки',
        'fields' => [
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
                    'name'     => 'site',
                    'disabled' => ''
                ],
                'option'   => $sites
            ],
            [
                'element'  => 'select',
                'required' => true,
                'title'    => 'Компонент',
                'prop'     => [
                    'name'     => 'component',
                    'disabled' => ''
                ],
                'option'   => $components
            ]
        ]
    ],
    [
        'title'  => 'Раздел',
        'fields' => [
            [
                'element' => 'textarea',
                'title'   => 'Заголовок окна',
                'note'    => 'Тег &lt;title&gt;',
                'prop'    => [
                    'name'      => 'section_title',
                    'class'     => 'seo-tag-textarea',
                    'data-type' => 'section'
                ]
            ],
            [
                'element' => 'textarea',
                'title'   => 'Заголовок страницы',
                'note'    => 'Тег &lt;h1&gt;',
                'prop'    => [
                    'name'      => 'section_h1',
                    'class'     => 'seo-tag-textarea',
                    'data-type' => 'section'
                ]
            ],
            [
                'element' => 'textarea',
                'title'   => 'Описание страницы',
                'note'    => 'Тег &lt;description&gt;',
                'prop'    => [
                    'name'      => 'section_description',
                    'class'     => 'seo-tag-textarea',
                    'data-type' => 'section'
                ]
            ],
        ]
    ],
];

if ($component['category']) {
    $fields[] = [
        'title'  => 'Категория',
        'fields' => [
            [
                'element' => 'textarea',
                'title'   => 'Заголовок окна',
                'note'    => 'Тег &lt;title&gt;',
                'prop'    => [
                    'name'      => 'category_title',
                    'class'     => 'seo-tag-textarea',
                    'data-type' => 'category'
                ]
            ],
            [
                'element' => 'textarea',
                'title'   => 'Заголовок страницы',
                'note'    => 'Тег &lt;h1&gt;',
                'prop'    => [
                    'name'      => 'category_h1',
                    'class'     => 'seo-tag-textarea',
                    'data-type' => 'category'
                ]
            ],
            [
                'element' => 'textarea',
                'title'   => 'Описание страницы',
                'note'    => 'Тег &lt;description&gt;',
                'prop'    => [
                    'name'      => 'category_description',
                    'class'     => 'seo-tag-textarea',
                    'data-type' => 'category'
                ]
            ],
        ]
    ];
}

$fields[] = [
    'title'  => 'Элемент',
    'fields' => [
        [
            'element' => 'textarea',
            'title'   => 'Заголовок окна',
            'note'    => 'Тег &lt;title&gt;',
            'prop'    => [
                'name'      => 'element_title',
                'class'     => 'seo-tag-textarea',
                'data-type' => 'element'
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Заголовок страницы',
            'note'    => 'Тег &lt;h1&gt;',
            'prop'    => [
                'name'      => 'element_h1',
                'class'     => 'seo-tag-textarea',
                'data-type' => 'element'
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Описание страницы',
            'note'    => 'Тег &lt;description&gt;',
            'prop'    => [
                'name'      => 'element_description',
                'class'     => 'seo-tag-textarea',
                'data-type' => 'element'
            ]
        ],
    ]
];

$admin->showTabsForm(
    [
        'action'  => 'edit.php?id=' . $template['id'],
        'cancel'  => '/k2/admin/module/seo/template/',
        'message' => $templateObj->getError()
    ],
    $fields
);

$admin->run();