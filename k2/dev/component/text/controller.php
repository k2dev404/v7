<?php
/**
 * @var $this Controller
 */

use K2\Component\Element;
use K2\System\Controller;

$elementObj = new Element();

$this->result['list'] = $elementObj->getList(
    $this->current['component']['code'],
    [
        'filter'  => [
            'active' => 1,
            'container' => $this->current['container']['id']
        ],
        'orderBy' => [
            'sort' => 'asc'
        ]
    ]
);

$this->template('list');