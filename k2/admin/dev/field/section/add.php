<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Поля', '/dev/field/');
$admin->addBreadcrumb('Для разделов', '/dev/field/section/');
$admin->addTabs(
    [
        [
            'title' => 'Для сайта',
            'url'   => '/dev/field/site/',
        ],
        [
            'title'  => 'Для разделов',
            'url'    => '/dev/field/section/',
            'active' => true
        ],
        [
            'title' => 'Для пользователей',
            'url'   => '/dev/field/user/',
        ]
    ]
);

$fieldObj = new K2\Field\Field();

if ($request->getPostAll()) {
    $post = $request->getPostAll();
    $post['table'] = 'k2_section';

    if ($id = $fieldObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/field/section/?id=' . $id);
    } else {
        $admin->setError($fieldObj->getError());
    }
}

$admin->run();


