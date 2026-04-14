<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\FileManager\File;
use K2\FileManager\Dir;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('file-library');

$fileManagerObj = new File();
$dirManagerObj = new Dir();
$fileObj = new \K2\IO\File();
$dirObj = new \K2\IO\Dir();

$root = Application::getDocumentRoot();

$admin->data['table_head'] = [
    'name'         => [
        'code' => 'name',
        'name' => 'Название',
        'sort' => true
    ],
    'size'         => [
        'code' => 'size',
        'name' => 'Размер',
        'sort' => true
    ],
    'date_created' => [
        'code' => 'date_created',
        'name' => 'Дата создания',
        'sort' => true
    ],
    [
        'code' => 'action',
        'name' => 'Действие'
    ]
];

$requestDir = $request->get('dir', $request::TYPE_ASBINT);

if ($requestDir < 1) {
    $requestDir = 1;
}

$back = $requestDir ? $dirManagerObj->getBack($requestDir) : [];

$admin->data['back'] = $back;
$admin->data['dir'] = $requestDir;

$sort = $admin->data['table_sort'] = ['name' => 'asc'];

$result = [];

$dir = $dirManagerObj->getList([
    'filter' => [
        'parent' => $requestDir
    ]
]);

foreach ($dir as $i => $item) {
    $item['icon'] = '/k2/admin/assets/images/icon/ext/folder.png';
    $item['size_format'] = '-';
    $item['time_format'] = Tools::dateFormat($item['date_created']);

    $result['dir'][] = $item;
}

$file = $fileManagerObj->getList([
    'filter' => [
        'dir' => $requestDir
    ]
]);

foreach ($file as $i => $item) {
    $item['icon'] = $fileObj::getIcon($item['name']);
    $item['size_format'] = $fileObj::getSize(false, $item['size']);
    $item['time_format'] = Tools::dateFormat($item['date_created']);
    $item['is_photo'] = file_exists($root . $item['path']) && $fileObj::isPhoto($root . $item['path']);

    $result['file'][] = $item;
}

$keys = [
    'dir',
    'file'
];

foreach ($keys as $type) {
    if (!empty($result[$type])) {

        global $key, $method;

        $key = key($admin->data['table_sort']);
        $method = $admin->data['table_sort'][$key];

        if ($key == 'name') {
            //natsort($result[$type]);
            if ($method == 'desc') {
                $result[$type] = array_reverse($result[$type]);
            }
        } else {
            usort($result[$type], function ($a, $b) {
                global $key, $method;
                if ($method == 'asc') {
                    return ($b[$key] - $a[$key]);
                } else {
                    return ($a[$key] - $b[$key]);
                }
            });
        }
    }
}

$admin->data['list'] = $result;

$admin->runAjax();