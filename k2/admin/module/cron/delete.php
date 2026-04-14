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
$admin->checkSession();

$id = $request->getRequest('id');

$ids = is_array($id) ? $id : [$id];

foreach ($ids as $id)
{
    $cronObj->delete($id);
}

Tools::redirect('/k2/admin/module/cron/');