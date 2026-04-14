<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

$this->addCss('/assets/css/common.css');
$this->addCss('/assets/css/header.css');
$this->addCss('/assets/css/footer.css');

$this->addCss('/assets/css/slider.css');
$this->addCss('/assets/css/catalog.css');
$this->addCss('/assets/css/contact.css');
$this->addCss('/assets/css/about.css');
$this->addCss('/assets/css/delivery.css');
$this->addCss('/assets/css/inner.css');
$this->addCss('/assets/css/product.css');
$this->addCss('/assets/css/fancybox.css');
$this->addCss('/assets/css/order.css');
$this->addCss('/assets/css/cart.css');
$this->addCss('/assets/css/delay.css');
$this->addCss('/assets/css/swiper-bundle.min.css');

$this->addJs('/assets/js/jquery-3.7.1.min.js');
$this->addJs('/assets/js/swiper-bundle.min.js');
$this->addJs('/assets/js/fancybox.umd.js');
$this->addJs('/assets/js/jquery.maskedinput.min.js');

$this->addJs('/assets/js/main.js');

$this->addHeadTag('<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">');
$this->addHeadTag('<meta http-equiv="X-UA-Compatible" content="ie=edge">');

$this->addHeadTag('<link rel="preconnect" href="https://fonts.googleapis.com">');
$this->addHeadTag('<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>');
$this->addHeadTag('<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">');
$this->addHeadTag('<link href="https://fonts.googleapis.com/css2?family=Neucha&display=swap" rel="stylesheet">');

$this->showHead();