<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Инструменты');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Инструменты', '/setting/tool/');
$admin->addTabs(
    [
        [
            'title'  => 'Командная PHP-строка',
            'url'    => '/setting/tool/',
            'active' => true
        ],
        [
            'title' => 'Настройки PHP',
            'url'   => '/setting/tool/phpinfo/',
            'no-ajax' => true
        ],
    ]
);

$admin->showFrom(
    [
        'action' => 'code.php',
        'cancel' => '/k2/admin/setting/',
        'button' => '<input type="submit" name="apply" value="Выполнить" class="btn form-sub-apply" onclick="return k2.phpcodeapply()">'
    ],
    [
        [
            'element' => 'textarea',
            'title'   => 'PHP код',
            'prop'    => [
                'name'  => 'code',
                'style' => 'height: 300px'
            ]
        ]
    ]
);

$admin->run();