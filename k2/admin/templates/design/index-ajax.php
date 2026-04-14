<?php
/**
 * @var $this Admin
 * @var $session Session
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;
?>
<div>
    <div class="ajax-content">
        <?php $this->showBreadcrumb(); ?>
        <h1><?php $this->showH1(); ?></h1>
        <?php $this->showError(); ?>
        <?php $this->showTabs(); ?>
        <div class="content">
            <?php $this->showSub(); ?>
            <?php $this->showContent(); ?>
        </div>
        <?php $this->showAfterContent(); ?>
    </div>
</div>