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
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$sectionObj = new Section();
$designObj = new Design();
$siteObj = new Site();
$fieldObj = new Field();

$requestSection = $request->get('section', $request::TYPE_ASBINT);

$section = [];

if ($requestSection) {
    if (!$section = $sectionObj->getById($requestSection)) {
        Tools::redirect('/k2/admin/');
    }

    $back = $sectionObj->getBack($section['id']);
    foreach ($back as $item) {
        $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
    }
}

$admin->permission('section');
$admin->setH1('Добавление');


if ($post = $request->getPostAll()) {
    $post['site'] = $admin->data['site_active']['id'];
    $post['parent'] = $request->get('section', Request::TYPE_ASBINT);

    if ($id = $sectionObj->add($post)) {
        $sectionObj->resort($post['site']);

        if ($request->has('apply')) {
            Tools::redirect('/k2/admin/section/edit.php?section=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/section/?id=' . $id);
    }
} else {
    $request->setPost('active', 1);
}

$design = $designObj->getList();
$site = $siteObj->getById($admin->data['site_active']['id']);

$inheritDesign = !empty($section['design_show']) ? $section['design_show'] : $site['design'];

$optionDesign = [
    0 => 'Наследовать'
];

foreach ($design as $item) {
    if ($item['id'] == $inheritDesign) {
        $optionDesign[0] .= ' (' . $item['id'] . '. ' . $item['name'] . ')';
        break;
    }
}

foreach ($design as $item) {
    $optionDesign[$item['id']] = $item['id'] . '. ' . $item['name'];
}

$admin->showTabsForm(
    [
        'action'  => 'add.php?section=' . $requestSection,
        'message' => $sectionObj->getError(),
        'button'  => '<input type="submit" name="save" value="Сохранить" class="btn form-sub-apply">'
    ],
    [
        [
            'title'  => 'Основные',
            'fields' =>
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
                        'title'         => 'Название',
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
                    ],
                    [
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
                    ],
                    [
                        'element' => 'select',
                        'title'   => 'Макет дизайна',
                        'option'  => $optionDesign,
                        'prop'    => [
                            'name' => 'design'
                        ]
                    ]
                ]
        ],
        [
            'title'  => 'Дополнительные',
            'fields' => [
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
    $fieldObj->getList([
        'filter' => [
            'table' => 'k2_section'
        ]
    ])
);

$admin->run();