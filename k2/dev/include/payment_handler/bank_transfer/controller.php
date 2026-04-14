<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;
use K2\System\Request;
use K2\System\Tools;

$request = new Request();

if (!$this->result['order'] || !$this->result['handler']) {
    return false;
}

$print = $request->get('print', Request::TYPE_ASBINT);

$this->result['order']['date_created_format'] = Tools::dateFormat($this->result['order']['date_created'], 'd.m.Y');

list($this->result['order']['price_left'], $this->result['order']['price_right']) = explode('.', $this->result['order']['price']);

if ($this->result['fields']) {
    foreach ($this->result['fields'] as &$item) {
        $item = html($item);
    }
}

if ($print) {
    ob_end_clean();
    $this->template('blank');
    exit;
}

$this->template($this->result['template']);