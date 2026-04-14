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
$admin->setH1('Редактирование');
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

if (!$design = $designObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/design/');
}

$admin->addBreadcrumb($design['name'], '/dev/design/edit.php?id=' . $design['id']);

if ($post = $request->getPostAll()) {
    if ($designObj->update($design['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $design['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/design/');
    }
} else {
    $request->setPostAll($design);
}

$dir = $_SERVER['DOCUMENT_ROOT'] . '/k2/dev/design/' . $design['id'] . '/';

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
        'element' => 'textarea',
        'title'   => 'Контроллер',
        'note'    => 'Файл ' . $dir . 'controller.php',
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
            'note'    => 'Файл ' . $dir . 'template/' . $key . '.php',
            'prop'    => [
                'type'      => 'text',
                'name'      => 'templates[' . $key . '][content]',
                'data-code' => 'true',
                'value'     => $item['content'] ?? '',
            ]
        ];
    }
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $design['id'],
        'cancel'  => '/k2/admin/dev/design/',
        'message' => $designObj->getError()
    ],
    $fields
);

$admin->run();