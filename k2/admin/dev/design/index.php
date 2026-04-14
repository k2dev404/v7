<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Design\Design;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список шаблонов дизайна');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны дизайна', '/dev/design/');
$admin->addTabs(
    [
        [
            'title'  => 'Шаблоны',
            'url'    => '/dev/design/',
            'active' => true
        ],
        [
            'title' => 'Слои',
            'url'   => '/dev/design/layout/'
        ]
    ]
);

$designObj = new Design();

$admin->showTable([
    [
        'table' => $designObj->getTable(),
        'list'  => $designObj->getList(),
    ]
], $designObj->getSettingFields(), [
    'show_action_panel' => true,
    'url'               => '/k2/admin/dev/design/',
    'button'            => '<a href="add.php" class="btn btn-add ajax-link">Добавить шаблон</a>'
]);

$admin->run();