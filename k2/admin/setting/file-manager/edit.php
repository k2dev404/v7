<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Application;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('file-manager');

$root = Application::getDocumentRoot();

$path = base64_decode($request->get('path', Request::TYPE_STRING));

if (!file_exists($root . $path)) {
    exit;
}

$dir = dirname($root . $path);

$action = $request->getPost('action', Request::TYPE_STRING);
$rename = $request->getPost('name', Request::TYPE_STRING);

if ($action == 'save') {
    file_put_contents($root . $path, $request->getPost('content'));
    echo time();

    exit;
} else {
    $content = file_get_contents($root . $path);

    if (strlen($content) && !preg_match('//u', $content)) {
        $admin->data['disable_editor'] = true;
    }

    $admin->data['content'] = $content;
}

$admin->data['highlighter_mode'] = '';

$lang = [
    'css'   => 'css',
    'php.?' => 'php',
    'xml'   => 'xml',
    'js'    => 'javascript',
    'html?' => 'htmlmixed'
];

$base = basename($path);

foreach ($lang as $key => $item) {
    if (preg_match("#\." . $key . "#i", $base)) {
        $admin->data['highlighter_mode'] = $item;
        break;
    }
}

$admin->runAjax();