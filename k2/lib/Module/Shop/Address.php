<?php

namespace K2\Module\Shop;

use K2\DB\DB;
use K2\Field\Field;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\User\User;

class Address extends Common
{
    protected string $table = 'k2_module_shop_address';

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'order'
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
            $this->setError('Адрес не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        $fieldObj = new Field();
        $orderObj = new Order();

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'order' => 'Номер заказа',
        ])) {
            return false;
        }

        $list = $fieldObj->getList([
            'filter' => [
                'table' => $this->getTable()
            ]
        ]);

        if (!$list) {
            $this->setError('Отсутствуют поля адреса');

            return false;
        }

        if (!$orderObj->getById($fields['order'])) {
            $this->setError($orderObj->getError());

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => $this->getTable()], $fields));

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись адреса доставки');

            return false;
        }

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update(int $id, array $fields): bool
    {
        $fieldObj = new Field();

        if (!$entity = $this->getById($id)) {
            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => $this->getTable()], $fields, $entity));

        if ($params) {
            $params['date_updated'] = DB::raw('NOW()');
            $params['user_updated'] = User::getId();

            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись адреса доставки');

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

        $fieldObj = new Field();
        $fieldObj->deleteRelativeFiles([
            'table'   => $this->getTable(),
            'element' => $entity['id']
        ]);

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }
}