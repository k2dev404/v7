<?php

namespace K2\Component;

use K2\System\Common;
use K2\System\Exceptions\SystemException;

class Group extends Common
{
    protected string $table = 'k2_component_group';

    protected function getFields(): array
    {
        return [
            'name',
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
        if ($result = $this->getEntityById($id)) {
            return $result;
        } else {
            $this->setError('Группа не найдена');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        if (!$this->checkFields($fields, ['name' => 'Название'])) {
            return false;
        }

        if (!isset($fields['sort'])) {
            $fields['sort'] = 10;

            $list = $this->getList([
                'limit'   => 1,
                'orderBy' => [
                    'sort' => 'desc'
                ]
            ]);

            if ($list) {
                $fields['sort'] = $list[0]['sort'] + 10;
            }
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись группы');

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
                $this->setError('Не удалось обновить запись группы');

                return false;
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): bool
    {
        $componentObj = new Component();

        $list = $componentObj->getList([
            'filter' => [
                'component_group' => $id
            ],
            'limit'  => 1
        ]);

        if ($list) {
            $this->setError('Удаление невозможно. Сперва удалите все компоненты этой группы');

            return false;
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        return true;
    }
}