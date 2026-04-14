<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Select\Select;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('select');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Списки', '/setting/select/');

$selectObj = new Select();

if (!$select = $selectObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/setting/select/');
}

$admin->addBreadcrumb($select['name'], '/setting/select/edit.php?id=' . $select['id']);
$admin->addTabs(
    [
        [
            'title'  => 'Настройки',
            'url'    => '/setting/select/edit.php?id=' . $select['id'],
            'active' => true
        ],
        [
            'title' => 'Элементы',
            'url'   => '/setting/select/option/?id=' . $select['id'],
        ]
    ]
);

if ($request->getPostAll()) {
    if ($selectObj->update($select['id'], $request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $select['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/setting/select/');
    }
} else {
    $request->setPostAll($select);
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $select['id'],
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