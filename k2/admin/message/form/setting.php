<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Admin\SettingView;
use K2\Form\Form;
use K2\Form\Message;
use K2\System\Tools;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('message');

$formObj = new Form();
$formMessageObj = new Message();
$settingViewObj = new SettingView();

if (!$form = $formObj->getById($request->get('form', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/message/');
}

$action = $request->getRequest('action', $request::TYPE_STRING);

if ($action == 'save') {
    $settingViewObj->save($formMessageObj->getTable() . '_' . $form['code'], $request->getPostAll());
    Tools::redirect('/k2/admin/message/form/?form=' . $form['id']);
}

if ($action == 'reset') {
    $settingViewObj->reset($formMessageObj->getTable() . '_' . $form['code']);
    Tools::redirect('/k2/admin/message/form/?form=' . $form['id']);
}

$settingViewObj->show([
    $formMessageObj->getTable() . '_' . $form['code']
],
    $formMessageObj->getSettingFields()
);