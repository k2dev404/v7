<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\Form\Form;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список форм');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Формы', '/dev/form/');

$formObj = new Form();

$admin->showTable([
    [
        'table' => $formObj->getTable(),
        'list'  => $formObj->getList(),
        'type'  => 'form',
    ]
], $formObj->getSettingFields(), [
    'show_action_panel' => true,
    'url'    => '/k2/admin/dev/form/',
    'button' => '<a href="add.php" class="btn btn-add ajax-link">Добавить форму</a>'
]);

$admin->run();

