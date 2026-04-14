<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$settingObj = new K2\System\Setting();

$admin->permission('setting');
$admin->setH1('Системные настройки');
$admin->addBreadcrumb('Настройки', '/setting/system/');
$admin->addTabs(
    [
        [
            'title' => 'Почта',
            'url'   => '/setting/system/email/'
        ],
        [
            'title'  => 'Авторизация',
            'url'    => '/setting/system/auth/',
            'active' => true
        ],
        [
            'title' => 'Прочее',
            'url'   => '/setting/system/other/'
        ]
    ]
);

$code = [];
foreach ($settingObj->getList() as $item) {
    $code[$item['code']] = $item['value'];
}

if ($request->getPostAll()) {
    foreach ($request->getPostAll() as $key => $value) {
        if ($value) {
            if ($key == 'auth_time' && $value < 1) {
                $value = 1;
            }
        }

        $settingObj->update($key, $value);
    }

    if ($request->has('apply')) {
        Tools::redirect('/k2/admin/setting/system/auth/?complete=1');
    }

    Tools::redirect('/k2/admin/setting/system/auth/');
} else {
    $request->setPostAll($code);
}

$admin->showFrom(
    [
        'action'  => '',
        'cancel'  => '/k2/admin/setting/',
        'message' => $settingObj->getError(),
        'button'  => '<input type="submit" name="apply" value="Сохранить" class="btn form-sub-apply">'
    ],
    [
        [
            'title' => 'Время действия авторизации(в минутах)',
            'prop'  => [
                'type' => 'text',
                'name' => 'auth_time',
            ]
        ],
        [
            'title' => 'Регистрировать пользователей только с уникальной эл. почтой',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'auth_unique_email',
                'value' => 1,
            ]
        ]
    ]
);

$admin->run();