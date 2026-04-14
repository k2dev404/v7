<?php

use K2\Admin\Admin;
use K2\System\Application;
use K2\System\Session;
use K2\System\Tools;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/lib/index.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/classes/Admin.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/classes/Menu.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/classes/Table.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/classes/SettingView.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/classes/Form.php');

$admin = Admin::getInstance();
$app = Application::getInstance();
$current = $app->getCurrent();
$request = new Request();
$session = new Session();

$isEditMode = $request->getRequest('edit_mode', $request::TYPE_ASBINT);

if ($request->getPost('action', Request::TYPE_STRING) == 'auth') {
    $userObj = new K2\User\User();
    if ($userObj->authorize($_POST)) {
        Tools::redirect($_SERVER['REQUEST_URI']);
    }
}

if (empty($current['user']['permission_default']['admin']['index'])) {
    include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/templates/auth.php');
    exit;
}

$admin->init();