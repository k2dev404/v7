<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Admin\SettingView;
use K2\Email\Email;
use K2\Module\Cron\Cron;
use K2\System\Tools;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');

$entityObj = new Email();
$settingViewObj = new SettingView();

$action = $request->getRequest('action', $request::TYPE_STRING);

if ($action == 'save') {
    $settingViewObj->save($entityObj->getTable(), $request->getPostAll());
    Tools::redirect('/k2/admin/dev/email/');
}

if ($action == 'reset') {
    $settingViewObj->reset($entityObj->getTable());
    Tools::redirect('/k2/admin/dev/email/');
}

$settingViewObj->show([
    $entityObj->getTable()
], $entityObj->getSettingFields(),
    [
        'hidden_preview' => true
    ]
);