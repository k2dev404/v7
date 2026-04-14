<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Field\Field;
use K2\Component\Group;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Импорт');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Компоненты', '/dev/component/');
$admin->addBreadcrumb('Импорт', '/dev/component/import/');

$componentObj = new Component();
$fieldObj = new Field();
$componentGroupObj = new Group();

if ($request->getPostAll()) {
    if ($id = $componentObj->import($request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/component/');
    }
}

$group = $componentGroupObj->getList();
$optionGroup = [];
foreach ($group as $item) {
    $optionGroup[$item['id']] = $item['name'];
}

$admin->showFrom(
    [
        'action'  => 'import.php',
        'cancel'  => '/k2/admin/dev/component/',
        'message' => $componentObj->getError()
    ],
    [
        [
            'element'  => 'select',
            'title'    => 'Группа',
            'required' => true,
            'option'   => $optionGroup,
            'prop'     => [
                'name' => 'component_group',
            ]
        ],
        [
            'title'    => 'Символический код',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'code'
            ]
        ],
        [
            'title'    => 'Файл',
            'required' => true,
            'prop'     => [
                'name' => 'file',
                'type' => 'file'
            ]
        ],
    ]
);

$admin->run();