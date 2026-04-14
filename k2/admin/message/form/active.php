<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Form;
use K2\Form\Message;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('message');
$admin->checkSession();

$formObj = new Form\Form();
$messageObj = new Message();

$id = $request->getRequest('id');

if ($form = $formObj->getById($request->getRequest('form', Request::TYPE_ASBINT))) {
    $ids = is_array($id) ? $id : [$id];

    foreach ($ids as $value) {
        $messageObj->update($form['code'], $value, ['active' => 1]);
    }

    Tools::redirect('/k2/admin/message/form/?form=' . $form['id']);
}

Tools::redirect('/k2/admin/message/');