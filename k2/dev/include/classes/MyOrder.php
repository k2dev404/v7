<?php

namespace Project;

use K2\Component\Element;
use K2\Email\Email;
use K2\System\Application;
use K2\System\Common;
use K2\System\Tools;

class MyOrder extends Common
{
    private array $current;

    public function __construct()
    {
        $this->current = Application::getInstance()->getCurrent();
    }

    public function getOrder(int $id): array
    {
        $elementObj = new Element();

        if ($list = $elementObj->getList('orders', [
            'filter' => [
                'id'           => $id,
                'active'       => 1,
                'user_created' => $this->current['user']['id'],
            ]
        ])) {
            return $list[0];
        }

        $this->setError('Задача не найдена');

        return [];
    }

    public function getList(): array
    {
        $elementObj = new Element();

        $users = \getUsers();

        $replies = [];
        $list = Tools::arrayKey($elementObj->getList('replies', [
            'filter'  => [
                'user_to' => $this->current['user']['id']
            ],
            'orderBy' => [
                'id' => 'asc'
            ]
        ]));

        foreach ($list as $item) {
            if (empty($users[$item['user_created']])) {
                continue;
            }

            $item['_user'] = $users[$item['user_created']];

            if ((int)$item['date_created']) {
                $item['_date'] = Tools::dateFormat($item['date_created'], 'd.m.Y');
            }

            $replies[$item['order']][] = $item;
        }

        $list = $elementObj->getList('orders', [
            'filter'  => [
                'active'       => 1,
                'user_created' => $this->current['user']['id']
            ],
            'orderBy' => [
                'id' => 'desc'
            ]
        ]);

        foreach ($list as &$item) {
            if ((int)$item['date_deadline']) {
                $item['_date'] = Tools::dateFormat($item['date_deadline'], 'd.m.Y');
            }

            if (!empty($replies[$item['id']])) {
                $item['_replies'] = $replies[$item['id']];
            }
        }

        return $list;
    }

    public function getReplies(): array
    {
        $elementObj = new Element();

        $users = \getUsers();

        $result = [];
        $list = Tools::arrayKey($elementObj->getList('replies', [
            'filter'  => [
                'user_to' => $this->current['user']['id']
            ],
            'orderBy' => [
                'id' => 'asc'
            ]
        ]));

        foreach ($list as $item) {
            if (empty($users[$item['user_created']])) {
                continue;
            }

            $item['_user'] = $users[$item['user_created']];

            if ((int)$item['date_created']) {
                $item['_date'] = Tools::dateFormat($item['date_created'], 'd.m.Y');
            }

            $result[$item['order']][] = $item;
        }

        return $result;
    }

    public function add($post): bool
    {
        $elementObj = new Element();
        $emailObj = new Email();

        if ($id = $elementObj->add('orders', [
            'active'        => 1,
            'container'     => 53,
            'name'          => $post['name'],
            'text'          => getHtmlView($post['text']),
            'price_from'    => $post['price_from'],
            'price_to'      => $post['price_to'],
            'date_deadline' => $post['date_deadline'],
        ])) {
            $order = $elementObj->getById('orders', $id);

            $emailObj->send('material', [
                'subject'    => 'Добавлен заказ',
                'user_email' => $this->current['user']['email'],
                'user_name'  => $this->current['user']['name'],
                'name'       => $post['name'],
                'text'       => $post['text'],
                'user_link'  => getSiteLink() . '/k2/admin/user/edit.php?id=' . $this->current['user']['id'],
                'edit_link'  => getSiteLink() . '/k2/admin/section/content/element/edit.php?section=' . $order['section'] . '&container=' . $order['container'] . '&category=' . $order['category'] . '&id=' . $order['id']
            ], true);

            return true;
        } else {
            $this->setError($elementObj->getError());
        }

        return false;
    }

    public function update(int $id, $post): bool
    {
        $elementObj = new Element();
        $emailObj = new Email();

        if (!$order = $this->getOrder($id)) {
            return false;
        }

        if (!empty($order['worker'])) {
            $this->setError('Невозможно отредактировать заказ, т.к. исполнитель уже выбран');

            return false;
        }

        if ($elementObj->update('orders', $order['id'], [
            'name'          => $post['name'],
            'text'          => getHtmlView($post['text']),
            'price_from'    => $post['price_from'],
            'price_to'      => $post['price_to'],
            'date_deadline' => $post['date_deadline'],
        ])) {
            $emailObj->send('material', [
                'subject'    => 'Отредактирован заказ',
                'user_email' => $this->current['user']['email'],
                'user_name'  => $this->current['user']['name'],
                'name'       => $post['name'],
                'text'       => $post['text'],
                'user_link'  => getSiteLink() . '/k2/admin/user/edit.php?id=' . $this->current['user']['id'],
                'edit_link'  => getSiteLink() . '/k2/admin/section/content/element/edit.php?section=' . $order['section'] . '&container=' . $order['container'] . '&category=' . $order['category'] . '&id=' . $order['id']
            ], true);

            return true;
        } else {
            $this->setError($elementObj->getError());
        }

        return true;
    }

    public function delete(int $id): bool
    {
        $elementObj = new Element();

        if (!$order = $this->getOrder($id)) {
            return false;
        }

        if (!empty($order['worker'])) {
            $this->setError('Невозможно снять с публикации заказ, т.к. исполнитель уже выбран');

            return false;
        }

        $elementObj->update('orders', $order['id'], ['active' => 0]);

        return true;
    }

    public function setWorker(int $id, int $worker): bool
    {
        $elementObj = new Element();
        $emailObj = new Email();

        if (!$order = $this->getOrder($id)) {
            return false;
        }

        if (!empty($order['worker'])) {
            $this->setError('Исполнитель уже выбран');

            return false;
        }

        $replies = $this->getReplies();

        if (empty($replies[$order['id']])) {
            $this->setError('Исполнитель не найден');

            return false;
        }

        foreach ($replies[$order['id']] as $reply) {
            if ($reply['_user']['active'] && $reply['_user']['id'] == $worker) {
                $elementObj->update('orders', $order['id'], ['worker' => $worker]);

                $emailObj->send('set_worker', [
                    'order_name' => $order['name'],
                    'order_link' => getSiteLink() . $order['url'],
                    'email'      => $reply['_user']['email'],
                ], true);

                return true;
            }
        }

        $this->setError('Исполнитель не найден, возможно он был деактивирован');

        return false;
    }
}