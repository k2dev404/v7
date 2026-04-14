<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Email\Email;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список шаблонов писем');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны писем', '/dev/email/');

$emailObj = new Email();

$admin->showTable([
    [
        'table' => $emailObj->getTable(),
        'list'  => $emailObj->getList(),
    ]
], $emailObj->getSettingFields(), [
    'show_table_setting' => true,
    'show_action_panel'  => true,
    'show_copy_element' => true,
    'url'                => '/k2/admin/dev/email/',
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить шаблон</a>'
]);

$admin->run();