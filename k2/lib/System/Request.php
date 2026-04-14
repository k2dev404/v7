<?php

namespace K2\System;

class Request
{
    const TYPE_ASBINT = 'absint';
    const TYPE_BOOL = 'bool';
    const TYPE_STRING = 'string';
    const TYPE_ARRAY = 'array';

    public function has(string $name): bool
    {
        return isset($_REQUEST[$name]);
    }

    public function get(string $name, $type = null, $default = null, bool $htmlspecialchars = false): mixed
    {
        $value = $_GET[$name] ?? null;

        return Tools::getClearValue($value, $type, $default, $htmlspecialchars);
    }

    public function getPost(string $name, $type = null, $default = null, bool $htmlspecialchars = false): mixed
    {
        $value = $_POST[$name] ?? null;

        return Tools::getClearValue($value, $type, $default, $htmlspecialchars);
    }

    public function getRequest(string $name, $type = null, $default = null, bool $htmlspecialchars = false): mixed
    {
        $value = $_REQUEST[$name] ?? null;

        return Tools::getClearValue($value, $type, $default, $htmlspecialchars);
    }

    public function getServer(): array
    {
        return !empty($_SERVER) ? $_SERVER : [];
    }

    public function getAll(): array
    {
        return $_GET;
    }

    public function getPostAll(): array
    {
        return $_POST;
    }

    public function setPostAll(array $select): void
    {
        $_POST = $select;
    }

    public function setPost(string $key, $value): void
    {
        $_POST[$key] = $value;
    }
}