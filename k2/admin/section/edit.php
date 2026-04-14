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
use K2\User\User;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$sectionObj = new Section();
$designObj = new Design();
$siteObj = new Site();
$fieldObj = new Field();
$userObj = new User();

if (!$section = $sectionObj->getById($request->get('section', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$admin->setH1($section['name']);

$back = $sectionObj->getBack($section['id']);
foreach ($back as $item) {
    $admin->addBreadcrumb($item['name'], '/section/?id=' . $item['id']);
}

$admin->permission('section');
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
            'title'  => 'Настройки',
            'url'    => '/section/edit.php?section=' . $section['id'],
            'active' => true
        ],
        [
            'title' => 'Функционал',
            'url'   => '/section/container/?section=' . $section['id']
        ],
        [
            'title' => 'Права доступа',
            'url'   => '/section/permission.php?section=' . $section['id']
        ]
    ]
);

if ($request->getPostAll()) {
    if ($sectionObj->update($section['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?section=' . $section['id'] . '&complete=1&tab=' . $_POST['tab']);
        }

        Tools::redirect('/k2/admin/section/?id=' . $section['id']);
    }
} else {
    $request->setPostAll($section);
}

$design = $designObj->getList();
$site = $siteObj->getById($section['site']);

$inheritDesign = $site['design'];

if (isset($back[count($back) - 2])) {
    if ($back[count($back) - 2]['design_show']) {
        $inheritDesign = $back[count($back) - 2]['design_show'];
    }
}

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

$users = Tools::arrayKey($userObj->getList([
    'select' => [
        'id',
        'login'
    ]
]));

$info = '<p><span class="form-info-item-title">Дата создания:</span>' . Tools::dateFormat($section['date_created']);

if (!empty($users[$section['user_created']])) {
    $info .= '<a href="/k2/admin/user/edit.php?id=' . $section['user_created'] . '" class="form-info-login">' . html($users[$section['user_created']]['login']) . '</a>';
}

$info .= '</p>';

if ($date = Tools::dateFormat($section['date_updated'])) {
    $info .= '<p><span class="form-info-item-title">Дата изменения:</span>' . Tools::dateFormat($date);

    if (!empty($users[$section['user_updated']])) {
        $info .= '<a href="/k2/admin/user/edit.php?id=' . $section['user_updated'] . '" class="form-info-login">' . html($users[$section['user_updated']]['login']) . '</a>';
    }

    $info .= '</p>';
}

$site = $admin->data['site_active'];

$url = 'http' . opt($site['https'], 's') . '://' . ($site['domain'] ?: $_SERVER['HTTP_HOST']) . $section['url'];

$info .= '<p><a href="' . $url . '" target="_blank">' . $url . '</a></p>';

$admin->showTabsForm(
    [
        'action'  => 'edit.php?section=' . $section['id'],
        'message' => $sectionObj->getError(),
        'button'  => '<input type="submit" name="apply" value="Сохранить" class="btn form-sub-apply">'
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
                            'lock' => true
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
                            'lock' => true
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
            'info'   => $info,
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