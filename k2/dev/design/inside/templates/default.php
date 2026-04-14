<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<!doctype html>
<html lang="ru">
<head>
    <?php $this->includeLayout('head'); ?>
</head>
<body>
<div class="wrapper">
    <?php $this->includeLayout('header'); ?>
    <main class="inner">
        <div class="box">
            <?php $this->showBreadcrumb('breadcrumb'); ?>
            <div class="h1-main">
                <h1><?php $this->showH1(); ?></h1>
            </div>
            <?php $this->showContent(); ?>
        </div>
    </main>
    <?php $this->includeLayout('footer'); ?>
</div>
</body>
</html>