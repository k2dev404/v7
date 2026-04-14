<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

foreach ($this->result['list'] as $item) {
    echo $item['text'];
}