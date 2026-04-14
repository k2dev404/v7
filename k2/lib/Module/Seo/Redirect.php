<?php

namespace K2\Module\Seo;

use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Redirect extends Common
{
    protected string $table = 'k2_module_seo_redirect';

    protected function getFields(): array
    {
        return [
            'active',
            'site',
            'from',
            'to'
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
            'from'   => [
                'name'     => 'Откуда',
                'active'   => 1,
                'sortable' => 1
            ],
            'to'     => [
                'name'     => 'Куда',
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
            $this->setError('Перенаправление не найдено');

            return false;
        }
    }

    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'site' => 'Сайт',
            'from' => 'Откуда',
            'to'   => 'Куда'
        ])) {
            return false;
        }

        if (preg_match("#https?://.*?(/.+)$#", $fields['from'], $match)) {
            $fields['from'] = $match[1];
        }

        if (preg_match("#https?://.*?(/.+)$#", $fields['to'], $match)) {
            $fields['to'] = $match[1];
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
                'site' => $fields['site'],
                'from' => $fields['from']
            ]
        ])) {
            $this->setError('Такая ссылка уже существует');

            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись перенаправления');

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
                'site' => $fields['site'],
                'from'  => $fields['from'],
                'id !=' => $entity['id']
            ]
        ])) {
            $this->setError('Такая ссылка уже существует');

            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись перенаправления');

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

    /**
     * @throws SystemException
     */
    public function apply()
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();

        $list = $this->getList([
            'filter' => [
                'site' => $current['site']['id'],
                'active'  => 1
            ]
        ]);

        foreach ($list as $item) {
            $from = $item['from'];

            if (str_ends_with($from, '*')) {
                $from = substr($from, 0, -1);
                if ($from != $_SERVER['REQUEST_URI'] && str_starts_with($_SERVER['REQUEST_URI'], $from)) {
                    Tools::redirect($item['to']);
                }
            }

            if ($from == $_SERVER['REQUEST_URI']) {
                Tools::redirect($item['to']);
            }
        }
    }
}