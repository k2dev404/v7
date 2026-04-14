<?php

namespace K2\User;

use K2\System\Common;
use K2\System\Exceptions\SystemException;

class Group extends Common
{
    protected string $table = 'k2_user_group';
    protected array $serialize = [
        'permission_default',
        'permission_site',
        'permission_section'
    ];

    protected function getFields(): array
    {
        return [
            'name',
            'permission_default',
            'permission_site',
            'permission_section',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'   => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1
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
        $this->unserializeOptions($options);

        if ($result = $this->db->getList($this->getTable(), $options)) {
            foreach ($result as &$item) {
                foreach ($this->serialize as $key) {
                    if(isset($item[$key]) && !is_array($item[$key])) {
                        $item[$key] = [];
                    }
                }
            }

            return $result;
        }

        return [];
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

        $this->unserializeOptions($options);

        $result = $this->db->getOne($this->getTable(), $options);

        if (!$result) {
            $this->setError('Группа не найдена');

            return false;
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, ['name' => 'Название'])) {
            return false;
        }

        if ($this->db->getOne($this->getTable(), [
            'filter' => [
                'name' => $fields['name']
            ]
        ])) {
            $this->setError('Группа с таким названием уже существует');

            return false;
        }

        $id = $this->db->insert($this->getTable(), [
            'name'               => $fields['name'],
            'permission_default' => !empty($fields['permission_default']) ? $this->serialize($fields['permission_default']) : '',
            'permission_site'    => !empty($fields['permission_site']) ? $this->serialize($fields['permission_site']) : '',
            'permission_section' => !empty($fields['permission_section']) ? $this->serialize($fields['permission_section']) : '',
        ]);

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
        if ($this->db->getOne('k2_user', [
            'filter' => [
                'group' => $id
            ]
        ])) {
            $this->setError('Удаление невозможно. Сперва удалите всех пользователей из этой группы');

            return false;
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        return true;
    }
}