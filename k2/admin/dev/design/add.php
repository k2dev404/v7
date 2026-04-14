<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Design\Design;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны дизайна', '/dev/design/');
$admin->addTabs(
    [
        [
            'title' => 'Шаблоны',
            'url'   => '/dev/design/',
            'active' => true
        ],
        [
            'title'  => 'Слои',
            'url'    => '/dev/design/layout/'
        ]
    ]
);

$designObj = new Design();

if ($request->getPostAll()) {
    if ($id = $designObj->add($request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/design/');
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
        'element' => 'textarea',
        'title'   => 'Контроллер',
        'prop'    => [
            'type'      => 'text',
            'name'      => 'controller',
            'data-code' => 'true'
        ]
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
                'data-code' => 'true',
                'value'     => $item['content'] ?? ''
            ]
        ];
    }
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/dev/design/',
        'message' => $designObj->getError()
    ],
    $fields
);

$admin->run();