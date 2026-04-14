<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Module\Seo\Generate;
use K2\Module\Seo\Sitemap;
use K2\System\Request;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$sitemapObj = new Sitemap();

header('Content-type: application/json; charset=utf-8');

if (!$modSession = $session->get('k2ModSeoStart')) {
    exit;
}

$json = [];

$generateObj = new Generate();
$result = $generateObj->start($modSession['id'], $modSession['hex']);

if ($result == 'progress') {
    $json = [
        'step'  => 'progress',
        'total' => $generateObj->totalComplete()
    ];
} else if ($result == 'complete') {
    $json = [
        'step' => 'complete',
        'path' => $generateObj->config['domain'] . '/' . $generateObj->config['file'],
        'name' => $generateObj->config['file']
    ];
} else {
    $json = ['error' => 'Ошибка'];
}

echo json_encode($json);