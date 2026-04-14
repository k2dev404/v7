<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Поля', '/dev/field/');
$admin->addBreadcrumb('Для пользователей', '/dev/field/user/');
$admin->addTabs(
    [
        [
            'title' => 'Для сайта',
            'url'   => '/dev/field/site/'
        ],
        [
            'title' => 'Для разделов',
            'url'   => '/dev/field/section/',
        ],
        [
            'title'  => 'Для пользователей',
            'url'    => '/dev/field/user/',
            'active' => true
        ]
    ]
);

$fieldObj = new K2\Field\Field();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/dev/field/user/');
}

$admin->addBreadcrumb($field['name'], '/dev/field/user/edit.php?id=' . $field['id']);

if ($request->getPostAll()) {
    if ($fieldObj->update($field['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $field['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/field/user/');
    }
}

$admin->data['field'] = $field;

$admin->run();