<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Cron\Cron;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$cronObj = new Cron();

$admin->permission('module', 'cron');
$admin->setH1('Планировщик');
$admin->addBreadcrumb('Список модулей', '/module/');
$admin->addBreadcrumb('Планировщик', '/module/cron/');

$action = $request->getPost('action', Request::TYPE_STRING);
$type = $request->getPost('type', Request::TYPE_STRING);

$admin->showTable([
    [
        'table' => $cronObj->getTable(),
        'list'  => $cronObj->getList(),
        'type'  => 'module_cron',
    ]
], $cronObj->getSettingFields(), [
    'show_table_setting' => true,
    'show_action_panel'  => true,
    'url'                => '/k2/admin/module/cron/page/',
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить</a>'
]);

$admin->setAfterContent('
<div class="message-down-info">
    Для работы планировщика необходимо добавить в crontab вызов скрипта<br>
    ' . \K2\System\Application::getDocumentRoot() . '/k2/cron.php
</div>
');

$admin->run();

