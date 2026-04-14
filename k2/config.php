<?php
return [
    'db' => [
        'host' => 'localhost',
        'user' => 'root',
        'password' => '',
        'database' => 'k2cms_v7',
        'port' => null,
        'debug' => true,
        'log' => false
    ],
    'io' => [
        'dir_chmod' => 0755,
        'file_chmod' => 0644,
    ],
    'cache' => [
        'type' => 'file',
    ],
    'memcache' => [
        'host' => 'localhost',
        'port' => 11211
    ],
    'cookie' => [
        'domain' => '.' . (!empty($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : ''),
        'expires' => 31536000,
        'path' => '/',
        'secure' => false,
        'same_site' => 'lax',
        'validation' => true,
    ],
    'error_handler' => [
        'debug' => true,
        'error_reporting' => 0,
        'log' => false
    ],
    'salt' => ',8[UY-yf'
];