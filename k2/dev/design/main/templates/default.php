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

    <main>
        <section class="flex section-slider">
            <div class="box">
                <picture>
                    <source media="(max-width: 699px)" srcset="/assets/images/mobile/slider.jpg">
                    <source media="(min-width: 700px)" srcset="/assets/images/slider.jpg">
                    <img src="/assets/images/slider.jpg" alt="">
                </picture>
            </div>
        </section>

        <?= $this->result['catalog'] ?>

        <section class="section-about">
            <div class="box">
                <div class="title">О нас</div>
                <?= $this->result['about'] ?>
            </div>
        </section>

        <section class="section-delivery">
            <div class="box">
                <div class="title">Доставка и оплата</div>

                <?php $this->includeComponent('delivery'); ?>
            </div>
        </section>

        <section class="section-contact">
            <div class="box">
                <div class="title">Связаться с нами</div>
                <?php $this->includeComponent('contact'); ?>
            </div>
        </section>
    </main>

    <?php $this->includeLayout('footer'); ?>
</div>
</body>
</html>