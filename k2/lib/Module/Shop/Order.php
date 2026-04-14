<?php

namespace K2\Module\Shop;

use K2\DB\DB;
use K2\Field\Field;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Exceptions\CookieException;
use K2\System\Tools;
use K2\User\User;

class Order extends Common
{
    protected string $table = 'k2_module_shop_order';

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'payer',
            'status',
            'price',
            'delivery',
            'delivery_price',
            'payment',
            'text'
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
            $this->setError('Заказ не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function check(array &$fields): bool
    {
        $deliveryObj = new Delivery();
        $payerObj = new Payer();
        $paymentObj = new Payment();
        $statusObj = new Status();

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'payer'    => 'Плательщик',
            'status'   => 'Статус',
            'payment'  => 'Способ оплаты',
            'delivery' => 'Способ доставки',
        ])) {
            return false;
        }

        if (!$payerObj->getById($fields['payer'])) {
            $this->setError($payerObj->getError());

            return false;
        }

        if (!$statusObj->getById($fields['status'])) {
            $this->setError($statusObj->getError());

            return false;
        }

        if (!$paymentObj->getById($fields['payment'])) {
            $this->setError($paymentObj->getError());

            return false;
        }

        if ($fields['delivery']) {
            if (!$delivery = $deliveryObj->getById($fields['delivery'])) {
                $this->setError($deliveryObj->getError());

                return false;
            }

            if ($delivery['address']) {
                $fields['delivery_address'] = true;
            }

            if (!isset($fields['delivery_price'])) {
                $fields['delivery_price'] = $delivery['price'];
            }
        }

        return true;
    }

    /**
     * @throws SystemException|CookieException
     */
    public function add(array $fields): bool|int
    {
        if (!$this->check($fields)) {
            return false;
        }

        $cartObj = new Cart();
        $fieldObj = new Field();
        $payerElementObj = new PayerElement();
        $addressObj = new Address();

        $cart = $cartObj->getCurrent();

        if (!$cart) {
            $this->setError('Корзина пуста');

            return false;
        }

        $price = 0;

        foreach ($cart as $item) {
            if ($item['price']) {
                $price += $item['price'] * $item['quantity'];
            }
        }

        if (!isset($fields['price'])) {
            if ($fields['delivery_price']) {
                $price += $fields['delivery_price'];
            }

            $fields['price'] = $price;
        }

        if(!$fieldObj->checkExtraFields([
            'table'  => $payerElementObj->getTable(),
            'object' => $fields['payer']
        ], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if (!empty($fields['delivery_address'])) {
            if(!$fieldObj->checkExtraFields([
                'table'  => $addressObj->getTable(),
            ], $fields)) {
                $this->setError($fieldObj->getError());

                return false;
            }
        }

        $params = $this->preparationFields($fields);

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись заказа');

            return false;
        }

        $fields['order'] = $id;

        $payerElementObj->add($fields);

        if (!empty($fields['delivery_address'])) {
            $addressObj->add($fields);
        }

        foreach ($cart as $item) {
            $this->db->update($cartObj->getTable(), [
                'order' => $id
            ], [
                'id' => $item['id']
            ]);
        }

        return $id;
    }

    /**
     * @throws SystemException|CookieException
     */
    public function update($id, array $fields, $calc = false): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $cartObj = new Cart();

        $fields = Tools::arrayMerge($entity, $fields);

        if ($calc) {
            $fields['delivery_price'] = 0;
        }

        if (!$this->check($fields)) {
            return false;
        }

        if ($calc) {
            $price = 0;
            $cart = $cartObj->getList([
                'filter' => [
                    'order' => $entity['id']
                ]
            ]);

            foreach ($cart as $item) {
                if ($item['price']) {
                    $price += $item['price'] * $item['quantity'];
                }
            }

            if (!empty($fields['delivery_price'])) {
                $price += $fields['delivery_price'];
            }

            $fields['price'] = $price;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            $params['date_updated'] = DB::raw('NOW()');
            $params['user_updated'] = User::getId();

            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись заказа');

                return false;
            }
        }

        return true;
    }

    /**
     * @throws SystemException|CookieException
     */
    public function delete($id): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $cartObj = new Cart();
        $addressObj = new Address();
        $payerElementObj = new PayerElement();

        $list = $cartObj->getList([
            'filter' => [
                'order' => $entity['id']
            ]
        ]);

        foreach ($list as $item) {
            $cartObj->delete($item['id']);
        }

        $list = $addressObj->getList([
            'filter' => [
                'order' => $entity['id']
            ]
        ]);

        foreach ($list as $item) {
            $addressObj->delete($item['id']);
        }

        $list = $payerElementObj->getList([
            'filter' => [
                'order' => $entity['id']
            ]
        ]);

        foreach ($list as $item) {
            $payerElementObj->delete($item['id']);
        }

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }
}