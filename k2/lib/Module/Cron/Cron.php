<?php

namespace K2\Module\Cron;

use Exception;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Cron extends Common
{
    protected string $table = 'k2_module_cron';

    protected function getFields(): array
    {
        return [
            'active',
            'method',
            'interval',
            'last_exec'
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'           => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1,
                'method'   => 'desc'
            ],
            'active'      => [
                'name'     => 'Активность',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'checkbox'
            ],
            'method'       => [
                'name'     => 'Метод',
                'active'   => 1,
                'sortable' => 1
            ],
            'interval'       => [
                'name'     => 'Интервал',
                'active'   => 1,
                'sortable' => 1
            ],
            'last_exec' => [
                'name'     => 'Дата запуска',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'date_time'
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
            $this->setError('Задача не найдена');

            return false;
        }
    }

    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'method'   => 'Метод',
            'interval' => 'Интервал'
        ])) {
            return false;
        }

        if ($fields['interval'] < 60) {
            $fields['interval'] = 60;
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
            $this->setError('Не удается создать запись задачи');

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
                $this->setError('Не удалось обновить запись задачи');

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
     * @throws Exception
     */
    public function exec()
    {
        $list = $this->getList([
            'filter' => [
                'active' => 1
            ]
        ]);

        foreach ($list as $item) {
            if ($item['last_exec'] !== '0000-00-00 00:00:00') {
                $ob = new \DateTime($item['last_exec']);
                $ob->modify('+' . $item['interval'] . ' second');

                if ($ob->getTimestamp() > time()) {
                    continue;
                }
            }

            try {
                eval($item['method'] . ';');
            } catch (\Throwable $e) {
                continue;
            }

            $this->update($item['id'], [
                'last_exec' => date('Y-m-d H:i:s')
            ]);
        }
    }
}