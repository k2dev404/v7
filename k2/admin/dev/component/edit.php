<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Group;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты', '/dev/component/');

$componentObj = new Component();
$componentGroupObj = new Group();

if (!$component = $componentObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/component/');
}

$admin->addBreadcrumb($component['name'], '/dev/component/edit.php?id=' . $component['id']);

$tabs = [
    [
        'title'  => 'Настройки',
        'url'    => '/dev/component/edit.php?id=' . $component['id'],
        'active' => true
    ]
];

if (!$component['simple']) {
    $tabs[] = [
        'title' => 'Поля категорий',
        'url'   => '/dev/component/field/category/?id=' . $component['id'],
    ];

    $tabs[] = [
        'title' => 'Поля элементов',
        'url'   => '/dev/component/field/element/?id=' . $component['id'],
    ];
}

$admin->addTabs($tabs);

$admin->addSub([
        [
            'title'  => 'Основное',
            'url'    => '/dev/component/edit.php?id=' . $component['id'],
            'active' => true
        ],
        [
            'title'   => 'Добавить шаблон',
            'url'     => '/dev/component/field/element/?id=' . $component['id'],
            'prop'    => [
                'onclick' => "return k2.modal.window('/k2/admin/dev/component/template-add.php?id=" . $component['id'] . "', {
				'title': 'Добавить шаблон',
				'type': 'ajax'
			}, function(){
				k2.template.transcription();
			})"
            ],
            'no-ajax' => true
        ],
        [
            'title'   => 'Экспортировать',
            'url'     => '/dev/component/export.php?id=' . $component['id'],
            'no-ajax' => true
        ],
    ]
);

if ($request->getPostAll()) {
    if ($componentObj->update($component['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $component['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/component/');
    }
} else {
    $request->setPostAll($component);
}

$dir = $_SERVER['DOCUMENT_ROOT'] . '/k2/dev/component/' . $component['code'] . '/';

$group = $componentGroupObj->getList();
$optionGroup = [];
foreach ($group as $item) {
    $optionGroup[$item['id']] = $item['name'];
}

$fields = [
    [
        'title'    => 'Название',
        'required' => true,
        'prop'     => [
            'type' => 'text',
            'name' => 'name'
        ]
    ],
    [
        'title'    => 'Символический код',
        'required' => true,
        'prop'     => [
            'type'     => 'text',
            'name'     => 'code',
            'disabled' => true,
        ]
    ],
    [
        'element'  => 'select',
        'title'    => 'Группа',
        'required' => true,
        'option'   => $optionGroup,
        'prop'     => [
            'name' => 'component_group'
        ]
    ],
];

if (!$component['simple']) {
    $fields = array_merge($fields, [
        [
            'title' => 'Отображать категории',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'category',
                'value' => 1,
            ]
        ],
        [
            'title' => 'Добавлять категории в "хлебные крошки"',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'category_breadcrumb',
                'value' => 1,
            ]
        ],
        [
            'title' => 'Добавлять элементы в "хлебные крошки"',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'element_breadcrumb',
                'value' => 1,
            ]
        ]
    ]);
}

$fields[] = [
    'element' => 'textarea',
    'title'   => 'Контроллер',
    'note'    => 'Файл ' . $dir . 'controller.php',
    'prop'    => [
        'type'      => 'text',
        'name'      => 'controller',
        'data-code' => 'true'
    ]
];

if ($templates = $request->getPost('templates', Request::TYPE_ARRAY)) {
    foreach ($templates as $key => $item) {
        $fields[] = [
            'prop' => [
                'type'  => 'hidden',
                'name'  => 'templates[' . $key . '][name]',
                'value' => $item['name']
            ]
        ];

        $fields[] = [
            'element'    => 'textarea',
            'title'      => $item['name'],
            'note'       => 'Файл ' . $dir . 'template/' . $key . '.php',
            'after_name' => '<a name="t' . $key . '"></a><div class="form-item-right"><a href="/k2/admin/dev/component/template-delete.php?id=' . $component['id'] . '&code=' . $key . '&session=' . $session->getId() . '" onclick="return k2.modal.prompt(this)" class="icon-remove-mini icon-close" title="Удалить шаблон"></a><div class="clear"></div></div>',
            'prop'       => [
                'type'      => 'text',
                'name'      => 'templates[' . $key . '][content]',
                'data-code' => 'true',
            ]
        ];
    }
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $component['id'],
        'cancel'  => '/k2/admin/dev/component/',
        'message' => $componentObj->getError()
    ],
    $fields
);

$admin->run();

