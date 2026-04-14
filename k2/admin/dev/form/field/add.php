<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Form\Form;
use K2\Field\Field;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Формы', '/dev/form/');

$formObj = new Form();
$fieldObj = new Field();

if (!$form = $formObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/form/');
}

$admin->addBreadcrumb($form['name'], '/dev/form/field/?id=' . $form['id']);

$admin->addTabs(
    [
        [
            'title' => 'Настройки',
            'url'   => '/dev/form/edit.php?id=' . $form['id']
        ],
        [
            'title'  => 'Поля',
            'url'    => '/dev/form/field/?id=' . $form['id'],
            'active' => true
        ],
    ]
);

if ($post = $request->getPostAll()) {
    $post['table'] = 'k2_form_' . $form['code'];

    if ($id = $fieldObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/form/field/?id=' . $form['id']);
    } else {
        $admin->setError($fieldObj->getError());
    }
}

$admin->data['form'] = $form;

$admin->run();