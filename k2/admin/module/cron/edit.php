<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Cron\Cron;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$cronObj = new Cron();

$admin->permission('module', 'cron');
$admin->setH1('Планировщик');
$admin->addBreadcrumb('Список модулей', '/module/');
$admin->addBreadcrumb('Планировщик', '/module/cron/');

if (!$cron = $cronObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/cron/');
}

if ($post = $request->getPostAll()) {
    if ($cronObj->update($cron['id'], $post)) {
        if ($request->has('apply')) {
            Tools::redirect('?id=' . $cron['id'] . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/cron/');
    }
} else {
    $request->setPostAll($cron);
}

$admin->showFrom(
    [
        'action'  => 'edit.php?id=' . $cron['id'],
        'cancel'  => '/k2/admin/module/cron/',
        'message' => $cronObj->getError()
    ],
    [
        [
            'title' => 'Активность',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'active',
                'value' => 1,
            ]
        ],
        [
            'title'    => 'Метод',
            'note'     => 'Статический метод или функция',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'method'
            ]
        ],
        [
            'title'    => 'Интервал',
            'note'     => 'В секундах, не менее 60',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'interval'
            ]
        ]
    ]
);

$admin->run();