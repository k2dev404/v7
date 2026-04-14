<?php

namespace K2\Module\Shop;

use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Delivery extends Common
{
    protected string $table = 'k2_module_shop_delivery';

    protected function getFields(): array
    {
        return [
            'code',
            'active',
            'sort',
            'name',
            'text',
            'price',
            'address',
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
            'text'   => [
                'name'   => 'Описание',
                'active' => 0
            ],
            'price'  => [
                'name'   => 'Стоимость',
                'active' => 0,
                'format' => 'price'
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
            $this->setError('Доставка не найдена');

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
            $this->setError('Доставка не найдена');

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
            $this->setError('Оплата с таким символическим кодом уже существует');

            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!isset($fields['id']) && !isset($fields['sort'])) {
            $sort = 10;
            $list = $this->getList([
                'sort'  => ['desc'],
                'limit' => 1
            ]);

            if ($list) {
                $sort += $list[0]['sort'];
            }

            $fields['sort'] = $sort;
        }

        if (isset($fields['price'])) {
            $fields['price'] = (float)$fields['price'];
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
            $this->setError('Не удается создать запись доставки');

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
                $this->setError('Не удалось обновить запись доставки');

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

        $order = new Order();
        $list = $order->getList([
            'filter' => [
                'delivery' => $entity['id']
            ],
            'select' => [
                'id'
            ],
            'limit'  => 1
        ]);

        if ($list) {
            $this->setError('Удаление невозможно. Существуют заказ с таким способом доставки');

            return  false;
        }

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }
}