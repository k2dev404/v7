<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты', '/dev/component/');

$componentObj = new Component();
$fieldObj = new Field();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/dev/component/');
}

$code = preg_replace("#k2_component_(.+)_category#", "\\1", $field['table']);

if (!$component = $componentObj->getByCode($code)) {
    Tools::redirect('/k2/admin/dev/component/');
}

$admin->addBreadcrumb($component['name'], '/dev/component/field/category/?id=' . $component['id']);
$admin->addBreadcrumb($field['name'], '/dev/component/field/category/edit.php?id=' . $field['id']);
$admin->addTabs(
    [
        [
            'title' => 'Настройки',
            'url'   => '/dev/component/edit.php?id=' . $component['id']
        ],
        [
            'title'  => 'Поля категорий',
            'url'    => '/dev/component/field/category/?id=' . $component['id'],
            'active' => true
        ],
        [
            'title' => 'Поля элементов',
            'url'   => '/dev/component/field/element/?id=' . $component['id'],
        ]
    ]
);

if ($request->getPostAll()) {
    if ($fieldObj->update($field['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $field['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/component/field/category/?id=' . $component['id']);
    }
} else {
    $request->setPostAll($field);
}

$admin->data['field'] = $field;
$admin->data['component'] = $component;

$admin->run();

