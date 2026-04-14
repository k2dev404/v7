<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\Form\Form;
use K2\Form\Message;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('message');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Сообщения', '/message/');

$formObj = new Form();
$formMessageObj = new Message();
$fieldObj = new Field();

if (!$form = $formObj->getById($request->get('form', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/message/');
}

if (!$message = $formMessageObj->getById($form['code'], $request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/message/');
}

$admin->addBreadcrumb($form['name'], '/message/form/?form=' . $form['id']);

if ($request->getPostAll()) {
    if ($formMessageObj->update($form['code'], $message['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?form=' . $form['id'] . '&id=' . $message['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/message/form/?form=' . $form['id']);
    }
} else {
    $request->setPostAll($message);
}

$admin->showFrom(
    [
        'action'  => 'edit.php?form=' . $form['id'] . '&id=' . $message['id'],
        'cancel'  => '/k2/admin/message/form/?form=' . $form['id'],
        'message' => $formMessageObj->getError()
    ],
    [
        [
            'title' => 'Активность',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'active',
                'value' => 1,
            ]
        ]
    ],
    $fieldObj->getList([
        'filter' => [
            'table' => 'k2_form_' . $form['code']
        ]
    ])
);

$admin->run();