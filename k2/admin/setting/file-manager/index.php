<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\IO\File;
use K2\System\Application;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('file-manager');
$admin->setH1('Файловый менеджер');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Файловый менеджер', '/setting/file-manager/');

$root = Application::getDocumentRoot();

$dir = '/';
$admin->data['dir_format'] = base64_encode($dir);

if ($getDir = $request->get('dir', Request::TYPE_STRING)) {
    $path = $real = base64_decode($getDir);

    if (!str_starts_with(realpath($root . $real), realpath($root))) {
        $path = $real = '/';
    }

    if (file_exists($root . $real)) {
        $dir = $real;

        $back = '';
        $exp = explode('/', $path);

        foreach ($exp as $i => $item) {
            if (trim($item)) {
                $back .= '/' . $item;
                $name = $item;

                $admin->data['dir_format'] = base64_encode($back . '/');
                $admin->addBreadcrumb($name, '/setting/file-manager/?dir=' . $admin->data['dir_format']);
            }
        }
    }
}


$files = $result = [];

foreach (scandir($root . $dir) as $item) {
    if (in_array($item, [
        '.',
        '..'
    ])) {
        continue;
    }

    if (is_dir($root . $dir . $item)) {
        $files[] = $dir . $item . '/';
    } else {
        $files[] = $dir . $item;
    }
}

if ($files) {
    foreach ($files as $file) {
        $type = str_ends_with($file, '/') ? 'dir' : 'file';

        $item = [];
        $item['path'] = $file;
        $item['path_format'] = base64_encode($file);
        $item['time'] = filemtime($root . $file);
        $item['time_format'] = date('d.m.Y, H:i', $item['time']);
        $item['name'] = $item['name_format'] = basename($file);

        $item['chmod'] = substr(sprintf('%o', fileperms($root . $file)), -3);

        if ($type == 'dir') {
            $item['size'] = 0;
            $item['size_format'] = '-';
            $item['icon'] = '/k2/admin/assets/images/icon/ext/folder.png';

            $result['dir'][] = $item;
        } else {
            $item['size'] = filesize($root . $file);
            $item['size_format'] = File::getSize(false, $item['size']);
            $item['icon'] = File::getIcon($item['name']);
            $item['is_photo'] = File::isPhoto($root . $file);
            if ($item['is_photo']) {
                $arSize = getimagesize($root . $file);
                $item['width'] = $arSize[0];
                $item['height'] = $arSize[1];
            }

            $result['file'][] = $item;
        }
    }
}

$admin->setTableHead([
    'name'  => [
        'code' => 'name',
        'name' => 'Название',
        'sort' => true
    ],
    'size'  => [
        'code' => 'size',
        'name' => 'Размер',
        'sort' => true
    ],
    'time'  => [
        'code' => 'time',
        'name' => 'Дата изменения',
        'sort' => true
    ],
    'chmod' => [
        'code' => 'chmod',
        'name' => 'Права',
        'sort' => true
    ],
    [
        'code' => 'action',
        'name' => 'Действие'
    ]
], ['name' => 'asc']);

foreach ([
             'dir',
             'file'
         ] as $type) {
    if (empty($result[$type])) {
        continue;
    }

    global $key, $method;

    $key = key($admin->data['table_sort']);
    $method = $admin->data['table_sort'][$key];

    if ($key == 'name') {
        if (!empty($result[$type])) {
            //natsort($arr);
        }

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

$admin->data['list'] = $result;

$admin->run();

