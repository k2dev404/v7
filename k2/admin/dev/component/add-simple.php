<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Group;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты', '/dev/component/');

$componentObj = new Component();
$componentGroupObj = new Group();

if ($post = $request->getPostAll()) {
    $post['simple'] = 1;

    if ($id = $componentObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/component/');
    }
} else {
    $request->setPost('templates', [
        'default' => [
            'name'    => 'Шаблон',
            'content' => $admin->getControllerTemplate('template.php')
        ]
    ]);

    $request->setPost('controller', $admin->getControllerTemplate());
}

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
            'type' => 'text',
            'name' => 'code'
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

$fields[] = [
    'element' => 'textarea',
    'title'   => 'Контроллер',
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
            'element' => 'textarea',
            'title'   => $item['name'],
            'prop'    => [
                'type'      => 'text',
                'name'      => 'templates[' . $key . '][content]',
                'data-code' => 'true'
            ]
        ];
    }
}

$admin->showFrom(
    [
        'action'  => 'add-simple.php',
        'cancel'  => '/k2/admin/dev/component/',
        'message' => $componentObj->getError()
    ],
    $fields
);

$admin->run();