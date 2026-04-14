<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;
use K2\Form\Form;
use K2\Cache\Cache;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Формы', '/dev/form/');

$formObj = new Form();
$cacheObj = new Cache();

if (!$form = $formObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/form/');
}

$admin->addBreadcrumb($form['name'], '/dev/form/edit.php?id=' . $form['id']);
$admin->addTabs(
    [
        [
            'title'  => 'Настройки',
            'url'    => '/dev/form/edit.php?id=' . $form['id'],
            'active' => true
        ],
        [
            'title' => 'Поля',
            'url'   => '/dev/form/field/?id=' . $form['id'],
        ],
    ]
);

if ($post = $request->getPostAll()) {
    if ($formObj->update($form['id'], $post)) {
        $cacheObj->clear('/admin/');
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $form['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/form/');
    }
} else {
    $request->setPostAll($form);
}

$dir = $_SERVER['DOCUMENT_ROOT'] . '/k2/dev/form/' . $form['code'] . '/';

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
        'disabled' => true,
        'prop'     => [
            'type' => 'text',
            'name' => 'code'
        ]
    ],
    [
        'title' => 'Проверять captcha',
        'prop'  => [
            'type'  => 'checkbox',
            'name'  => 'captcha',
            'value' => 1,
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
                'type' => 'hidden',
                'name' => 'templates[' . $key . '][name]'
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
            ]
        ];
    }
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $form['id'],
        'cancel'  => '/k2/admin/dev/form/',
        'message' => $formObj->getError()
    ],
    $fields
);

$admin->run();
