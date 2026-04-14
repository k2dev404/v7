<?php

namespace K2\Select;

use K2\System\Common;
use K2\System\Exceptions\SystemException;

class Select extends Common
{
    protected string $table = 'k2_select';

    protected function getFields(): array
    {
        return [
            'name',
            'code',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'   => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1,
                'align'    => 'center'
            ],
            'name' => [
                'name'     => 'Название',
                'format'   => 'link_edit',
                'active'   => 1,
                'sortable' => 1
            ],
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
    public function getById(int $id, $full = false): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            if ($full) {
                $option = new Option();

                $result['option'] = $option->getList([
                    'filter' => [
                        'select' => $id
                    ]
                ]);
            }

            return $result;
        } else {
            $this->setError('Список не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code, $full = false): bool|array
    {
        if ($result = $this->getEntityByCode($code)) {
            if ($full) {
                $option = new Option();

                $result['option'] = $option->getList([
                    'filter' => [
                        'select' => $result['id']
                    ]
                ]);
            }

            return $result;
        } else {
            $this->setError('Список не найден');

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

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись списка');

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
                $this->setError('Не удалось обновить запись списка');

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
        $option = new Option();

        $this->db->delete($option->getTable(), ['select' => $id]);
        $this->db->delete($this->getTable(), ['id' => $id]);

        return true;
    }
}