<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\Site\Site;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Setting;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$siteObj = new Site();
$userSettingObj = new Setting();

if (!$site = $siteObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$userSettingObj->save($current['user']['id'], 'site_active', $site['id']);

Tools::redirect('/k2/admin/');