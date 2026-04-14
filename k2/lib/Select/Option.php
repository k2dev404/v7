<?php

namespace K2\Select;

use K2\System\Common;
use K2\System\Exceptions\SystemException;

class Option extends Common
{
    protected string $table = 'k2_select_option';

    protected function getFields(): array
    {
        return [
            'select',
            'name',
            'code',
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
    public function getById(int $id): bool|array
    {
        $options = [
            'filter' => [
                'id' => $id
            ]
        ];

        $result = $this->db->getOne($this->getTable(), $options);

        if (!$result) {
            $this->setError('Элемент списка не найден');

            return false;
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function add(int $select, array $fields): bool|array
    {
        if (!$this->checkFields($fields, ['name' => 'Название'])) {
            return false;
        }

        $id = $this->db->insert($this->getTable(), [
            'select' => $select,
            'name'   => $fields['name'],
            'code'   => $fields['code'] ?? '',
            'sort'   => $fields['sort'] ?? '',
        ]);

        if (!$id) {
            $this->setError('Не удается добавить запись элемента списка');

            return false;
        }

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update(int $id, array $fields): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись элемента списка');

                return false;
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id)
    {
        $this->db->delete($this->getTable(), ['id' => $id]);
    }
}