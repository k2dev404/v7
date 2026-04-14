<?php

namespace K2\Module\Shop;

use K2\System\Application;
use K2\System\Common;
use K2\System\Controller;
use K2\System\Exceptions\SystemException;

class PaymentHandler extends Common
{
    protected string $table = 'k2_module_shop_payment_handler';
    protected array $serialize = ['data'];

    protected function getFields(): array
    {
        return [
            'code',
            'name',
            'text',
            'data',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'   => [
                'name'   => 'id',
                'code'   => 'id',
                'active' => 1
            ],
            'name' => [
                'name'   => 'Название',
                'active' => 1,
                'format' => 'link_edit'
            ],
            'text' => [
                'name'   => 'Описание',
                'active' => 1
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
            $this->setError('Обработчик оплаты не найден');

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
            $this->setError('Обработчик оплаты не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function update(int $id, array $fields): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $params = $this->preparationFields($fields, $entity);

        if ($params) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись обработчика оплаты');

                return false;
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function init(int $order): bool|string
    {
        $payerObj = new Payer();
        $payerElementObj = new PayerElement();
        $paymentObj = new Payment();
        $orderObj = new Order();

        if (!$order = $orderObj->getById($order)) {
            $this->setError($orderObj->getError());

            return false;
        }

        if (!$payer = $payerObj->getById($order['payer'])) {
            $this->setError($payerObj->getError());

            return false;
        }

        if (!$payerElement = $payerElementObj->getList([
            'filter' => [
                'payer' => $payer['id'],
                'order' => $order['id'],
            ]
        ])) {
            $this->setError('Не найден элемент плательщика');

            return false;
        }

        if (!$payment = $paymentObj->getById($order['payment'])) {
            $this->setError($paymentObj->getError());

            return false;
        }

        if (!$payment['handler']) {
            return false;
        }

        if (!$handler = $this->getById($payment['handler'])) {
            return false;
        }

        $dir = Application::getDocumentRoot() . '/k2/dev/include/payment_handler/' . $handler['code'] . '/';

        if (!file_exists($dir . 'controller.php')) {
            $this->setError('Не найден контроллер обработчика оплаты');

            return false;
        }

        $ob = new Controller(Application::getDocumentRoot() . '/k2/dev/include/payment_handler/' . $handler['code'] . '/');

        ob_start();

        $ob->init([
            'order'   => $order,
            'payer'   => $payer,
            'handler' => $handler,
            'fields'  => $payerElement[0]
        ]);

        $html = ob_get_contents();
        ob_end_clean();

        return $html;
    }
}