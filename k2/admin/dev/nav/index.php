<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Nav\Nav;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список шаблонов навигации');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны навигации', '/dev/nav/');

$navObj = new Nav();

$admin->showTable([
    [
        'table' => $navObj->getTable(),
        'list'  => $navObj->getList(),
    ]
], $navObj->getSettingFields(), [
    'show_action_panel' => true,
    'url'               => '/k2/admin/dev/nav/',
    'button'            => '<a href="add.php" class="btn btn-add ajax-link">Добавить шаблон</a>'
]);

$admin->run();