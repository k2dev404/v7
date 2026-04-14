<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Seo\Template;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$templateObj = new Template();

$admin->permission('module', 'seo');
$admin->checkSession();

$id = $request->getRequest('id');

$ids = is_array($id) ? $id : [$id];

foreach ($ids as $id)
{
    $templateObj->update($id, ['active' => 0]);
}

Tools::redirect('/k2/admin/module/seo/template/');