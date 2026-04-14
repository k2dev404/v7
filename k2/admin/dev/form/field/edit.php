<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Form\Form;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Формы', '/dev/form/');

$formObj = new Form();
$fieldObj = new Field();

if (!$field = $fieldObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/dev/form/');
}

$code = preg_replace("#k2_form_(.+)#", "\\1", $field['table']);

if (!$form = $formObj->getByCode($code)) {
    Tools::redirect('/k2/admin/dev/form/');
}

$admin->addBreadcrumb($form['name'], '/dev/form/field/?id=' . $form['id']);
$admin->addBreadcrumb($field['name'], '/dev/form/field/edit.php?id=' . $field['id']);
$admin->addTabs(
    [
        [
            'title' => 'Настройки',
            'url'   => '/dev/form/edit.php?id=' . $form['id']
        ],
        [
            'title'  => 'Список полей',
            'url'    => '/dev/form/field/?id=' . $form['id'],
            'active' => true
        ]
    ]
);

if ($request->getPostAll()) {
    if ($fieldObj->update($field['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $field['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/form/field/?id=' . $form['id']);
    }
} else {
    $request->setPostAll($field);
}

$admin->data['field'] = $field;
$admin->data['form'] = $form;

$admin->run();