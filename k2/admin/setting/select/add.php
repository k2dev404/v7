<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('select');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Списки', '/setting/select/');

$selectObj = new K2\Select\Select();

if ($request->getPostAll()) {
    if ($id = $selectObj->add($request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/setting/select/');
    }
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/setting/select/',
        'message' => $selectObj->getError()
    ],
    [
        [
            'title'    => 'Название',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'name'
            ]
        ],
        [
            'title' => 'Символический код',
            'prop'  => [
                'type' => 'text',
                'name' => 'code'
            ]
        ],
    ]
);

$admin->run();