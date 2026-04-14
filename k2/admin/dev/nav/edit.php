<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Nav\Nav;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны навигации', '/dev/nav/');

$navObj = new Nav();

if (!$nav = $navObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/nav/');
}

$admin->addBreadcrumb($nav['name'], '/dev/nav/edit.php?id=' . $nav['id']);

if ($request->getPostAll()) {
    if ($navObj->update($nav['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $nav['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/nav/');
    }
} else {
    $request->setPostAll($nav);
}

$dir = $_SERVER['DOCUMENT_ROOT'] . '/k2/dev/nav/' . $nav['id'] . '/';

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
            'note'    => 'Файл ' . $dir . 'templates/' . $key . '.php',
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
        'action'  => 'edit.php?id=' . $nav['id'],
        'cancel'  => '/k2/admin/dev/nav/',
        'message' => $navObj->getError()
    ],
    $fields
);

$admin->run();

