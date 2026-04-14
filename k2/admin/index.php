<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->run();