<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');

phpinfo();