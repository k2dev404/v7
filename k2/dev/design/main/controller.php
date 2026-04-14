<?php
/**
 * @var $this Controller
 */

use K2\Component\Element;
use K2\System\Controller;

$elementObj = new Element();

$this->result['about'] = $elementObj->getById('text', 2)['text'];

$this->result['catalog'] = $this->includeComponent('catalog_main', null, true);

$this->template();