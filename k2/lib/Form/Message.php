<?php

namespace K2\Form;

use K2\DB\DB;
use K2\Field\Field;
use K2\System\Common;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\User\User;

class Message extends Common
{
    protected string $table = 'k2_form';

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'active'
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
            'active'       => [
                'name'     => 'Активность',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'checkbox'
            ],
            'date_created' => [
                'name'     => 'Дата создания',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'date_time'
            ],
            'date_updated' => [
                'name'     => 'Дата изменения',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'date_time'
            ],
            'user_created' => [
                'name'     => 'Кем создана',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'user'
            ],
            'user_updated' => [
                'name'     => 'Кем изменена',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'user'
            ],
        ];
    }

    /**
     * @throws SystemException
     */
    public function getList(string $table, array $options = []): array
    {
        if ($result = $this->db->getList($this->getTable() . '_' . $table, $options)) {
            return $result;
        }

        return [];
    }

    /**
     * @throws SystemException
     */
    public function getById(string $table, int $id): bool|array
    {
        if ($result = $this->getList($table, [
            'filter' => [
                'id' => $id
            ]
        ])) {
            return $result[0];
        } else {
            $this->setError('Сообщение формы не найдено');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(string $table, array $fields = []): bool|int
    {
        $formObj = new Form();
        $fieldObj = new Field();

        if (!$form = $formObj->getByCode($table)) {
            $this->setError($formObj->getError());

            return false;
        }

        $this->trim($fields);

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable() . '_' . $form['code']], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_ADD_FORM_MESSAGE, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => $this->getTable() . '_' . $form['code']], $fields));

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert('k2_form_' . $form['code'], $params);
        if (!$id) {
            $this->setError('Не удается создать запись сообщения');

            return false;
        }

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_FORM_MESSAGE, $fields);

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update(string $table, int $id, array $fields): bool
    {
        if (!$entity = $this->getById($table, $id)) {
            return false;
        }

        $fieldObj = new Field();

        $this->trim($fields);

        if (!$fieldObj->checkExtraFields(['table' => 'k2_form_' . $table], $fields, $entity)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_UPDATE_FORM_MESSAGE, $fields, $table)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => 'k2_form_' . $table], $fields, $entity));

        $params['user_updated'] = User::getId();
        $params['date_updated'] = DB::raw('now()');

        if ($params) {
            if (!$this->db->update('k2_form_' . $table, $params, ['id' => $id])) {
                $this->setError('Не удалось обновить сообщение формы');

                return false;
            }
        }

        Event::trigger(Event::AFTER_UPDATE_FORM_MESSAGE, $fields, $table);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(string $table, int $id): bool
    {
        if (!$entity = $this->getById($table, $id)) {
            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_DELETE_FORM_MESSAGE, $entity, $table)) {
            $this->setError($error);

            return false;
        }

        $this->db->delete($this->getTable() . '_' . $table, ['id' => $entity['id']]);

        Event::trigger(Event::AFTER_DELETE_FORM_MESSAGE, $entity, $table);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function getContent(string $table, int $id): bool|array
    {
        if (!$entity = $this->getById($table, $id)) {
            return false;
        }

        $fieldObj = new Field();

        $result = [];

        $content = $fieldObj->getContent(['table' => $this->getTable() . '_' . $table], $entity);

        foreach ($content as $item) {
            $result[$item['code']] = [
                'name'  => $item['name'],
                'value' => $item['value_format']
            ];
        }

        return $result;
    }
}