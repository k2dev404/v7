<?php

namespace K2\System;

use K2\System\Exceptions\SystemException;

class Setting extends Common
{
    protected string $table = 'k2_setting';
    private static ?Setting $instance = null;

    public static function getInstance(): ?Setting
    {
        if (self::$instance === null) {
            self::$instance = new Setting();
        }

        return self::$instance;
    }

    /**
     * @throws SystemException
     */
    public function getList(array $options = []): array
    {
        return $this->getEntityList($options);
    }

    /**
     * @throws SystemException
     */
    public function add(string $code, string $value)
    {
        return $this->db->insert($this->getTable(), [$code => $value]);
    }

    /**
     * @throws SystemException
     */
    public function update(string $code, string $value)
    {
        return $this->db->update($this->getTable(), ['value' => $value], ['code' => $code]);
    }
}