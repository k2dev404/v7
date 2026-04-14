<?php

namespace K2\Module\Seo;

use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Sitemap extends Common
{
    protected string $table = 'k2_module_seo_sitemap';

    protected function getFields(): array
    {
        return [
            'active',
            'name',
            'site',
            'file',
            'robot',
            'maxlink',
            'delay',
            'priority',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'     => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1
            ],
            'name'   => [
                'name'     => 'Название',
                'active'   => 1,
                'sortable' => 1
            ],
            'active' => [
                'name'     => 'Активность',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'checkbox'
            ],
            'site'   => [
                'name'     => 'Сайт',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'site'
            ],
            'file'   => [
                'name'     => 'Файл',
                'active'   => 0,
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
    public function getById(int $id): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            return $result;
        } else {
            $this->setError('Sitemap не найден');

            return false;
        }
    }

    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'site' => 'Сайт',
            'file' => 'Файл'
        ])) {
            return false;
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        if (!$this->check($fields)) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись Sitemap');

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

        $fields = Tools::arrayMerge($entity, $fields);

        if (!$this->check($fields)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись Sitemap');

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
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }
}