<?php

namespace K2\Module\Shop;

use K2\DB\DB;
use K2\System\Common;
use K2\System\Cookie;
use K2\System\Exceptions\CookieException;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\User\User;

class Cart extends Common
{
    protected string $table = 'k2_module_shop_cart';
    protected array $serialize = [
        'data',
        'data_tmp'
    ];

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'order',
            'sort',
            'session',
            'name',
            'component',
            'element',
            'code',
            'article',
            'price',
            'quantity',
            'data',
            'data_tmp'
        ];
    }

    /**
     * @throws SystemException|CookieException
     */
    public function getList(array $options = [], bool $current = false): array
    {
        $this->unserializeOptions($options);

        if ($current) {
            $userId = User::getId();

            if ($userId) {
                $options['filter']['user_created'] = User::getId();
            } else {
                $options['filter']['session'] = $this->getUserSession();
            }
        }

        if ($result = $this->db->getList($this->getTable(), $options)) {
            return $result;
        }

        return [];
    }

    /**
     * @throws SystemException
     */
    public function getById(int $id): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            return $result;
        } else {
            $this->setError('Элемент корзины не найден');

            return false;
        }
    }

    /**
     * @throws CookieException
     */
    private function getUserSession()
    {
        $cookieObj = new Cookie();
        $cookieObj->setValidation(true);

        if ($session = $cookieObj->get('k2_session')) {
            if (strlen($session) == 32) {
                return $session;
            }
        }

        $session = md5(uniqid());

        $cookieObj->set('k2_session', $session, 31556926);

        return $session;
    }

    public function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name'     => 'Название товара',
            'quantity' => 'Количество',
            'code'     => 'Код'
        ])) {
            return false;
        }

        if ($fields['quantity'] < 1) {
            $this->setError('Задайте верное количество');

            return false;
        }

        if (!empty($fields['data']) && is_array($fields['data'])) {
            foreach ($fields['data'] as $key => $value) {
                if (!strlen($key) || !strlen($value)) {
                    unset($fields['data'][$key]);
                }
            }
        }

        if (!empty($fields['data_tmp']) && is_array($fields['data_tmp'])) {
            foreach ($fields['data_tmp'] as $key => $value) {
                if (!strlen($key) || !strlen($value)) {
                    unset($fields['data_tmp'][$key]);
                }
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

        if ($checkCart = $this->getList([
            'filter' => [
                'code'  => $fields['code'],
                'order' => 0
            ]
        ], true)) {
            $this->update($checkCart[0]['id'], [
                'quantity' => $checkCart[0]['quantity'] + $fields['quantity']
            ]);

            return $checkCart[0]['id'];
        }

        $params = $this->preparationFields($fields);

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();
        $params['session'] = $this->getUserSession();

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись элемента корзины');

            return false;
        }

        return $id;
    }

    /**
     * @throws SystemException|CookieException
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
            $params['date_updated'] = DB::raw('NOW()');
            $params['user_updated'] = User::getId();
            $params['session'] = $this->getUserSession();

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

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function clear()
    {
        if ($list = $this->getCurrent()) {
            foreach ($list as $item) {
                $this->delete($item['id']);
            }
        }
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function getCurrent(): array
    {
        return $this->getList([
            'filter' => [
                'order' => 0
            ],
            'orderBy' => [
                'sort' => 'asc'
            ]
        ], true);
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function getSum(): string
    {
        $result = 0;

        foreach ($this->getCurrent() as $item) {
            if ($item['price']) {
                $result += $item['price'] * $item['quantity'];
            }
        }

        return $result;
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function getQuantity(): string
    {
        return count($this->getCurrent());
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function bind(): bool
    {
        $userId = User::getId();

        if (!$userId) {
            return false;
        }

        $this->db->update($this->getTable(), [
            'user_created' => $userId
        ], [
            'order' => 0,
            'user_created' => 0,
            'session' => $this->getUserSession()
        ]);

        return true;
    }
}