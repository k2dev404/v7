<?php

namespace K2\Module\Shop;

use K2\Field\Field;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Payer extends Common
{
    protected string $table = 'k2_module_shop_payer';

    protected function getFields(): array
    {
        return [
            'code',
            'active',
            'sort',
            'name'
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'     => [
                'name'   => 'id',
                'active' => 1
            ],
            'name'   => [
                'name'   => 'Название',
                'active' => 1,
                'format' => 'link_edit'
            ],
            'code'   => [
                'name'     => 'Символический код',
                'active'   => 1,
                'sortable' => 1
            ],
            'active' => [
                'name'   => 'Активность',
                'active' => 1,
                'format' => 'checkbox'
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
            $this->setError('Плательщик не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code): bool|array
    {
        if ($result = $this->getEntityByCode($code)) {
            return $result;
        } else {
            $this->setError('Плательщик не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name' => 'Название',
            'code' => 'Символический код'
        ])) {
            return false;
        }

        if ($this->db->getOne($this->getTable(), [
            'filter' => [
                'code' => $fields['code'],
                'id !=' => $fields['id'] ?? 0
            ]
        ])) {
            $this->setError('Плательщик с таким символическим кодом уже существует');

            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!isset($fields['id']) && !isset($fields['sort'])) {
            $sort = 10;
            $list = $this->getList([
                'sort' => ['desc'],
                'limit' => 1
            ]);

            if ($list) {
                $sort += $list[0]['sort'];
            }

            $fields['sort'] = $sort;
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
            $this->setError('Не удается создать запись плательщика');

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
                $this->setError('Не удалось обновить запись плательщика');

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

        $orderObj = new Order();
        $payerElementObj = new PayerElement();
        $fieldObj = new Field();

        $list = $orderObj->getList([
            'filter' => [
                'payer' => $entity['id']
            ],
            'select' => [
                'id'
            ],
            'limit'  => 1
        ]);

        if ($list) {
            $this->setError('Удаление невозможно. Существуют заказ с таким плательщиком');

            return  false;
        }

        $list = $fieldObj->getList([
            'filter' => [
                'table'   => $payerElementObj->getTable(),
                'object' => $entity['id']
            ]
        ]);

        foreach ($list as $item)
        {
            $fieldObj->delete($item['id']);
        }

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }
}