<?php

namespace K2\Component;

use K2\DB\DB;
use K2\Field\Field;
use K2\Section\Container;
use K2\System\Common;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\Url\Url;
use K2\User\User;

class Category extends Common
{
    protected string $table = 'k2_component';

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'section',
            'container',
            'parent',
            'active',
            'sort',
            'code',
            'level',
            'left',
            'right',
            'seo_title',
            'seo_h1',
            'seo_description'
        ];
    }

    /**
     * @throws SystemException
     */
    public function getList(string $table, array $options = []): array
    {
        if ($result = $this->db->getList($this->getTable() . '_' . $table . '_category', $options)) {
            $componentObj = new Component();
            $component = $componentObj->getByCode($table);

            $urlObj = new Url();

            foreach ($result as &$item) {
                $urlObj->respective('b' . $component['id'] . 'c' . $item['id'], $item);
            }

            return $result;
        }

        return [];
    }

    /**
     * @throws SystemException
     */
    public function getById(string $table, int $id): bool|array
    {
        if ($result = $this->getList($table, [
            'filter' => [
                'id' => $id
            ]
        ])) {
            return $result[0];
        } else {
            $this->setError('Категория не найдена');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(string $table, array $fields): bool|int
    {
        $componentObj = new Component();
        $fieldObj = new Field();
        $containerObj = new Container();
        $urlObj = new Url();

        if (!$component = $componentObj->getByCode($table)) {
            $this->setError($componentObj->getError());

            return false;
        }

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'container' => 'Связанный раздел'
        ])) {
            return false;
        }

        if (!$container = $containerObj->getById($fields['container'])) {
            $this->setError($containerObj->getError());

            return false;
        }

        if ($container['category_template'] > 1) {
            if (!$this->checkFields($fields, [
                'code' => 'Символический код'
            ])) {
                return false;
            }
        }

        if (!empty($fields['code'])) {
            if (!Tools::checkSymbolCode($fields['code'])) {
                $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

                return false;
            }

            if (!$urlObj->checkUrl($fields['code'])) {
                $this->setError('Задайте другой символический код');

                return false;
            }

            if ($this->getList($component['code'], [
                'filter' => [
                    'code' => $fields['code']
                ]
            ])) {
                $this->setError('Раздел с таким символическим кодом уже существует');

                return false;
            }
        }

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable() . '_' . $component['code'] . '_category'], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        $fields['section'] = $container['section'];

        if ($error = Event::trigger(Event::BEFORE_ADD_CATEGORY, $fields, $table)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => $this->getTable() . '_' . $component['code'] . '_category'], $fields));

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert($this->getTable() . '_' . $component['code'] . '_category', $params);
        if (!$id) {
            $this->setError('Не удается создать запись элемента');

            return false;
        }

        $this->resort($table);

        if ($container['category_template']) {
            $urlObj->reindexCategory($container['id'], [
                'id' => $id
            ]);
        }

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_CATEGORY, $fields, $table);

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update(string $table, int $id, array $fields): bool
    {
        if (!$entity = $this->getById($table, $id)) {
            return false;
        }

        $fieldObj = new Field();
        $containerObj = new Container();
        $urlObj = new Url();

        $fields = Tools::arrayMerge($entity, $fields);

        $this->trim($fields);

        if (!$container = $containerObj->getById($fields['container'])) {
            $this->setError($containerObj->getError());

            return false;
        }

        if ($container['category_template'] > 1) {
            if (!$this->checkFields($fields, [
                'code' => 'Символический код'
            ])) {
                return false;
            }
        }

        if (!empty($fields['code'])) {
            if (!Tools::checkSymbolCode($fields['code'])) {
                $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

                return false;
            }

            if (!$urlObj->checkUrl($fields['code'])) {
                $this->setError('Задайте другой символический код');

                return false;
            }

            if ($this->getList($table, [
                'filter' => [
                    'code' => $fields['code'],
                    'id !=' => $entity['id']
                ]
            ])) {
                $this->setError('Раздел с таким символическим кодом уже существует');

                return false;
            }
        }

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable() . '_' . $table . '_category'], $fields, $entity)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        $fields['section'] = $container['section'];

        if ($error = Event::trigger(Event::BEFORE_UPDATE_CATEGORY, $fields, $table, $id)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => $this->getTable() . '_' . $table . '_category'], $fields, $entity));

        if ($params) {
            $params['date_created'] = DB::raw('NOW()');
            $params['user_created'] = User::getId();

            if (!$this->db->update($this->getTable() . '_' . $table . '_category', $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись категории');

                return false;
            }
        }

        if ($fields['section'] != $entity['section'] || $fields['container'] != $entity['container'] || $fields['parent'] != $entity['parent'] || $fields['code'] != $entity['code']) {
            $this->resort($table);
            if ($container['category_template']) {
                $urlObj->reindexCategory($container['id']);
            }
        }

        Event::trigger(Event::AFTER_UPDATE_CATEGORY, $fields, $table, $id);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(string $table, int $id): bool
    {
        if (!$entity = $this->getById($table, $id)) {
            return false;
        }

        $fieldObj = new Field();
        $urlObj = new Url();
        $componentObj = new Component();
        $elementObj = new Element();

        if ($error = Event::trigger(Event::BEFORE_DELETE_CATEGORY, $entity, $table)) {
            $this->setError($error);

            return false;
        }

        $component = $componentObj->getByCode($table);

        $list = $this->getChild($table, $entity['id'], [], ['id']);
        foreach ($list as $item) {
            $this->delete($table, $item['id']);
        }

        $list = $elementObj->getList($table, [
            'filter' => [
                'category' => $entity['id']
            ]
        ]);

        foreach ($list as $item) {
            $elementObj->delete($table, $item['id']);
        }

        $fieldObj->deleteRelativeFiles([
            'table'   => $this->getTable() . '_' . $table . '_category',
            'element' => $entity['id']
        ]);

        $urlObj->deleteByCode('b' . $component['id'] . 'c' . $entity['id']);
        $this->db->delete($this->getTable() . '_' . $table . '_category', ['id' => $id]);

        Event::trigger(Event::AFTER_DELETE_CATEGORY, $entity, $table);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function getBack(string $table, int $id, array $filter = [], array $select = []): array
    {
        $list = $this->getList($table, [
            'filter' => [
                'id' => $id
            ],
            'select' => [
                'id',
                'left',
                'right'
            ]
        ]);

        if (!$list) {
            return [];
        }

        $filter['left <='] = $list[0]['left'];
        $filter['right >='] = $list[0]['right'];

        $result = $this->getList($table, [
            'filter'  => $filter,
            'orderBy' => [
                'left' => 'asc'
            ],
            'select'  => $select
        ]);

        return $result ?: [];
    }

    /**
     * @throws SystemException
     */
    public function getChild(string $table, int $id, array $filter = [], array $select = []): array
    {
        $list = $this->getList($table, [
            'filter' => [
                'id' => $id
            ],
            'select' => [
                'id',
                'left',
                'right'
            ]
        ]);

        if (!$list) {
            return [];
        }

        $filter['left >'] = $list[0]['left'];
        $filter['right <'] = $list[0]['right'];

        $result = $this->getList($table, [
            'filter'  => $filter,
            'orderBy' => [
                'left' => 'asc'
            ],
            'select'  => $select
        ]);

        return $result ?: [];
    }

    /**
     * @throws SystemException
     */
    public function resort(string $table)
    {
        $list = $this->getList($table, [
            'select'  => [
                'id',
                'parent',
                'level',
                'sort'
            ],
            'orderBy' => [
                'sort' => 'asc'
            ]
        ]);

        $list = array_merge([
            [
                'id'     => 0,
                'parent' => -1
            ]
        ], $list);

        $result = [];

        foreach ($list as $item) {
            $result[$item['id']] = $item;
            $result[$item['id']]['children'] = [];
        }

        foreach ($list as $item) {
            if ($item['parent'] > -1) {
                $result[$item['parent']]['children'][] = $item['id'];
            }
        }

        $n = 0;
        $this->resortData($result, 0, 0, $n);

        $sort = 10;
        foreach ($result as $item) {
            if ($item['id']) {
                $this->db->update('k2_component_' . $table . '_category', [
                    'level' => $item['level'],
                    'left'  => $item['left'],
                    'right' => $item['right'],
                    'sort'  => $sort,
                ], ['id' => $item['id']]);

                $sort += 10;
            }
        }
    }

    private function resortData(&$arr, $id, $level, &$n)
    {
        $arr[$id]['level'] = $level;
        $arr[$id]['left'] = $n++;

        foreach ($arr[$id]['children'] as $item) {
            $this->resortData($arr, $item, $level + 1, $n);
        }

        $arr[$id]['right'] = $n++;
    }
}