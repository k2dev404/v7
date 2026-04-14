<?php

namespace K2\Section;

use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\Url\Url;

class Container extends Common
{
    protected string $table = 'k2_section_container';

    protected function getFields(): array
    {
        return [
            'section',
            'component',
            'active',
            'name',
            'sort',
            'category_template',
            'element_template',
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
            $this->setError('Связанный раздел не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(int $section, array $fields): bool|int
    {
        $this->trim($fields);

        $sectionObj = new Section();

        if (!$section = $sectionObj->getById($section)) {
            $this->setError($sectionObj->getError());

            return false;
        }

        if (empty($fields['component'])) {
            $this->setError('Укажите компонент');

            return false;
        }

        if (!$this->checkFields($fields, [
            'name' => 'Название',
        ])) {
            return false;
        }

        if (!isset($fields['sort'])) {
            $fields['sort'] = 10;

            $list = $this->getList([
                'filter'  => [
                    'section' => $section['id']
                ],
                'limit'   => 1,
                'orderBy' => [
                    'sort' => 'desc'
                ]
            ]);

            if ($list) {
                $fields['sort'] = $list[0]['sort'] + 10;
            }
        }

        $fields['section'] = $section['id'];

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись связанного раздела');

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

        $this->trim($fields);

        $params = $this->preparationFields($fields, $entity);

        unset($params['component']);

        if ($params) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись связанного раздела');

                return false;
            }
        }

        if (isset($params['category_template'])) {
            $urlObj = new Url();
            $urlObj->reindexCategory($entity['id']);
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

        $componentObj = new Component();
        $categoryObj = new Category();
        $elementObj = new Element();

        if ($entity['component']) {
            $component = $componentObj->getById($entity['component']);

            if (!$component['simple']) {
                $list = $categoryObj->getList($component['code'], [
                    'filter' => [
                        'container' => $entity['id'],
                        'parent'    => 0,
                    ],
                    'select' => [
                        'id'
                    ]
                ]);

                foreach ($list as $item) {
                    $categoryObj->delete($component['code'], $item['id']);
                }

                $list = $elementObj->getList($component['code'], [
                    'filter' => [
                        'container' => $entity['id'],
                    ],
                    'select' => [
                        'id'
                    ]
                ]);

                foreach ($list as $item) {
                    $elementObj->delete($component['code'], $item['id']);
                }
            }
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        return true;
    }
}