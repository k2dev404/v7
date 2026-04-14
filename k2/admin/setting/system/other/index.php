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
            'title' => 'Авторизация',
            'url'   => '/setting/system/auth/'
        ],
        [
            'title' => 'Прочее',
            'url'   => '/setting/system/other/',
            'active' => true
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
        Tools::redirect('/k2/admin/setting/system/other/?complete=1');
    }

    Tools::redirect('/k2/admin/setting/system/other/');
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
            'title' => 'Подсветку кода в шаблонах',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'code_highlighter',
                'value' => 1
            ]
        ],
        [
            'title' => 'Объединять файлы css',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'glue_css',
                'value' => 1
            ]
        ],
        [
            'title' => 'Минимизировать файлы css',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'minify_css',
                'value' => 1
            ]
        ],
        [
            'title' => 'Объединять файлы js',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'glue_js',
                'value' => 1
            ]
        ],
        [
            'title' => 'Конвертировать изображения в формат webp',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'convert_webp',
                'value' => 1
            ]
        ],
    ]
);

$admin->run();