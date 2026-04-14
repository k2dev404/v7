<?php

namespace K2\Module\Seo;

use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Template extends Common
{
    protected string $table = 'k2_module_seo_template';

    protected function getFields(): array
    {
        return [
            'active',
            'site',
            'component',
            'section_title',
            'section_h1',
            'section_description',
            'category_title',
            'category_h1',
            'category_description',
            'element_title',
            'element_h1',
            'element_description'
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
            'component'  => [
                'name'     => 'Компонент',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'component'
            ],
            'site'  => [
                'name'     => 'Сайт',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'site'
            ],
            'active' => [
                'name'     => 'Активность',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'checkbox'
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
            $this->setError('Шаблон не найден');

            return false;
        }
    }

    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'site'  => 'Сайт',
            'component' => 'Компонент'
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

        if ($this->getList([
            'filter' => [
                'site'  => $fields['site'],
                'component' => $fields['component']
            ]
        ])) {
            $this->setError('Такой шаблон уже существует');

            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись шаблона');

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

        if ($this->getList([
            'filter' => [
                'site'  => $fields['site'],
                'component' => $fields['component'],
                'id !='  => $entity['id']
            ]
        ])) {
            $this->setError('Такой шаблон уже существует');

            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись шаблона');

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

    private function fieldValue(string $template): string
    {
        return preg_replace_callback("#{(.*?)}#", function ($v) {
            $current = Application::getInstance()->getCurrent();

            list($type, $field, $op) = explode('.', $v[1]);

            $result = $current[$type][$field] ?? '';

            if ($op == 'lower') {
                $result = mb_strtolower($result, 'UTF-8');
            }

            return $result;
        }, $template);
    }

    /**
     * @throws SystemException
     */
    public function apply()
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();

        if (empty($current['component'])) {
            return false;
        }

        $field = [
            'title',
            'h1',
            'keywords',
            'description'
        ];

        $list = $this->getList([
            'site'   => $current['site']['id'],
            'active' => 1,
            'component'  => $current['component']['id']
        ]);
        foreach ($list as $item) {
            foreach ($field as $key) {
                if (isset($current['element'])) {
                    if (!isset($current['element']['seo_' . $key]) && isset($item['element_' . $key])) {
                        $app->setProp($key, $this->fieldValue($item['element_' . $key]));
                    }
                } else if (isset($current['category'])) {
                    if (!isset($current['category']['seo_' . $key]) && isset($item['category_' . $key])) {
                        $app->setProp($key, $this->fieldValue($item['category_' . $key]));
                    }
                } else {
                    if (!isset($current['section']['seo_' . $key]) && isset($item['section_' . $key])) {
                        $app->setProp($key, $this->fieldValue($item['section_' . $key]));
                    }
                }
            }
        }
    }
}