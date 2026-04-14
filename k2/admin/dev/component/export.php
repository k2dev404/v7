<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');

$componentObj = new Component();

if (!$component = $componentObj->getById($request->get('id', $request::TYPE_ASBINT), true)) {
    Tools::redirect('/k2/admin/dev/component/');
}

$export = $componentObj->export($component['id']);

$root = Application::getDocumentRoot();

$content = file_get_contents($root . $export, 'rb');

header('Cache-Control: None');
header('Last-Modified: ' . date('D, d M Y H:i:s \G\M\T'));
header('Pragma: no-cache');
header('Accept-Ranges: bytes');
header('Content-Disposition: attachment; filename="k2_export_component_' . $component['code'] . '.zip"');
header('Content-Length: ' . mb_strlen($content));
header('Content-Type: application/octet-stream');
header('Proxy-Connection: close');
header('');

echo $content;

k2\IO\File::delete($root . $export);