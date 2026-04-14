<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Form\Form;
use K2\Form\Message;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('message');
$admin->setH1('Список сообщений');
$admin->addBreadcrumb('Сообщения', '/message/');

$formObj = new Form();
$formMessageObj = new Message();

if (!$form = $formObj->getById($request->get('form', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/message/');
}

$admin->addBreadcrumb($form['name'], '/message/form/?form=' . $form['id']);
$admin->showTable(
    [
        [
            'table' => $formMessageObj->getTable() . '_' . $form['code'],
            'list'  => $formMessageObj->getList($form['code']),
            'type'  => 'form',
        ]
    ],
    $formMessageObj->getSettingFields(), [
    'show_table_setting' => true,
    'show_action_panel'  => true,
    'show_operation'     => [
        'delete',
        'active',
        'deactive'
    ],
    'url'                => '/k2/admin/message/form/?form=' . $form['id'],
]);

$admin->run();