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
            'title'  => 'Почта',
            'url'    => '/setting/system/email/',
            'active' => true
        ],
        [
            'title' => 'Авторизация',
            'url'   => '/setting/system/auth/'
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
        $settingObj->update($key, $value);
    }

    if ($request->has('apply')) {
        Tools::redirect('/k2/admin/setting/system/email/?complete=1');
    }

    Tools::redirect('/k2/admin/setting/system/email/');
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
            'title' => 'Эл. почта отправителя',
            'prop'  => [
                'type' => 'email',
                'name' => 'email_from',
            ]
        ],
        [
            'title' => 'Эл. почта получателя',
            'note'  => 'Можно несколько, через запятую',
            'prop'  => [
                'type' => 'text',
                'name' => 'email_to',
            ]
        ],
        [
            'title'      => 'SMTP',
            'group_list' => [
                [
                    'title' => 'Использовать SMTP',
                    'prop'  => [
                        'type'  => 'checkbox',
                        'name'  => 'email_smtp_use',
                        'value' => 1,
                    ]
                ],
                [
                    'title' => 'Требуется аутентификация',
                    'prop'  => [
                        'type'  => 'checkbox',
                        'name'  => 'email_smtp_auth',
                        'value' => 1,
                    ]
                ],
                [
                    'title' => 'Сервер',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'email_smtp_host',
                    ]
                ],
                [
                    'title' => 'Номер порта',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'email_smtp_port',
                    ]
                ],
                [
                    'title' => 'Пользователь',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'email_smtp_username',
                    ]
                ],
                [
                    'title' => 'Пароль',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'email_smtp_password',
                    ]
                ],
                [
                    'title' => 'Тип шифрования',
                    'prop'  => [
                        'type' => 'text',
                        'name' => 'email_smtp_secure',
                    ]
                ],
                [
                    'title' => 'Включить отладку SMTP',
                    'prop'  => [
                        'type'  => 'checkbox',
                        'name'  => 'email_smtp_debug',
                        'value' => 1,
                    ]
                ],
            ]
        ]
    ]
);

$admin->run();

