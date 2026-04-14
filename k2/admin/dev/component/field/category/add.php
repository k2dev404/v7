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
$admin->setH1('Добавление');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты', '/dev/component/');

$componentObj = new Component();
$fieldObj = new Field();

if (!$component = $componentObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/component/');
}

$admin->addBreadcrumb($component['name'], '/dev/component/edit.php?id=' . $component['id']);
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

if ($post = $request->getPostAll()) {
    $post['table'] = 'k2_component_' . $component['code'] . '_category';

    if ($id = $fieldObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/component/field/category/?id=' . $component['id']);
    } else {
        $admin->setError($fieldObj->getError());
    }
}

$admin->data['component'] = $component;

$admin->run();

