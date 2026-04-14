<?php

namespace K2\Module;

use K2\System\Common;
use K2\System\Exceptions\SystemException;

class Module extends Common
{
    protected string $table = 'k2_module';
    protected array $serialize = [
        'setting',
        'permission'
    ];

    protected function getFields(): array
    {
        return [
            'code',
            'name',
            'text',
            'active',
            'system',
            'version',
            'setting',
            'permission',
            'sort',
        ];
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
    public function getByCode(string $code): bool|array
    {
        $options = [
            'filter' => [
                'code' => $code
            ]
        ];

        $this->unserializeOptions($options);

        $result = $this->db->getOne($this->getTable(), $options);

        if (!$result) {
            $this->setError('Модуль не найден');

            return false;
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function update(string $code, array $fields): bool
    {
        if (!$entity = $this->getByCode($code)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['code' => $code])) {
                $this->setError('Не удалось обновить запись модуля');

                return false;
            }
        }

        return true;
    }
}