<?php

namespace K2\Component;

use K2\DB\DB;
use K2\Field\Field;
use K2\Section\Container;
use K2\System\Application;
use K2\System\Common;
use K2\System\Controller;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Session;
use K2\System\Tools;
use K2\Url\Url;
use K2\User\User;

class Element extends Common
{
    protected string $table = 'k2_component';
    protected bool $pickupButtons = false;

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'section',
            'container',
            'category',
            'active',
            'sort',
            'code',
            'seo_title',
            'seo_h1',
            'seo_description'
        ];
    }

    /**
     * @throws SystemException
     */
    public function getList(string $table, array $options = []): array
    {
        $this->unserializeOptions($options);

        if ($result = $this->db->getList($this->getTable() . '_' . $table, $options)) {
            $componentObj = new Component();
            $component = $componentObj->getByCode($table);

            $containerObj = new Container();
            $containerByKey = Tools::arrayKey($containerObj->getList([
                'filter' => ['component' => $component['id']]
            ]));

            $urlObj = new Url();
            foreach ($result as &$item) {
                if (!empty($item['container'])) {
                    $urlObj->respectiveElement($component, $containerByKey[$item['container']], $item);
                }
            }

            if ($this->pickupButtons) {
                $current = Application::getInstance()->getCurrent();
                $component = new Controller('');

                foreach ($result as &$item) {
                    if (!empty($item['id'])) {
                        $item['buttons'] = [
                            $component->getButtons('delete_element', $item, $current),
                            $component->getButtons('edit_element', $item, $current),
                        ];
                    }
                }
            }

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
            $this->setError('Элемент не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $table, string $code): bool|array
    {
        if ($result = $this->getList($table, [
            'filter' => [
                'code' => $code
            ]
        ])) {
            return $result[0];
        } else {
            $this->setError('Элемент не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(string $table, array $fields): bool|int
    {
        $componentObj = new Component();
        $fieldObj = new Field();
        $containerObj = new Container();
        $urlObj = new Url();

        if (!$component = $componentObj->getByCode($table)) {
            $this->setError($componentObj->getError());

            return false;
        }

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'container' => 'Связанный раздел'
        ])) {
            return false;
        }

        if (!$container = $containerObj->getById($fields['container'])) {
            $this->setError($containerObj->getError());

            return false;
        }

        if ($container['element_template'] > 1) {
            if (!$this->checkFields($fields, [
                'code' => 'Символический код'
            ])) {
                return false;
            }
        }

        if (!empty($fields['code'])) {
            if (!Tools::checkSymbolCode($fields['code'])) {
                $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

                return false;
            }

            if (!$urlObj->checkUrl($fields['code'])) {
                $this->setError('Задайте другой символический код');

                return false;
            }

            if ($this->getList($component['code'], [
                'filter' => [
                    'code' => $fields['code']
                ]
            ])) {
                $this->setError('Элемент с таким символическим кодом уже существует');

                return false;
            }
        }

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable() . '_' . $component['code']], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        $fields['section'] = $container['section'];

        if ($error = Event::trigger(Event::BEFORE_ADD_ELEMENT, $fields, $table)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => $this->getTable() . '_' . $component['code']], $fields));

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert($this->getTable() . '_' . $component['code'], $params);
        if (!$id) {
            $this->setError('Не удается создать запись элемента');

            return false;
        }

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_ELEMENT, $fields, $table);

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
        $containerObj = new Container();
        $urlObj = new Url();

        $this->trim($fields);

        $fields = Tools::arrayMerge($entity, $fields);

        if (!$container = $containerObj->getById($fields['container'])) {
            $this->setError('Неверно указан связанный раздел');

            return false;
        }

        if ($container['element_template'] > 1) {
            if (!$this->checkFields($fields, [
                'code' => 'Символический код',
            ])) {
                return false;
            }
        }

        if (!empty($fields['code'])) {
            if (!Tools::checkSymbolCode($fields['code'])) {
                $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

                return false;
            }

            if ($this->getList($table, [
                'filter' => [
                    'code' => $fields['code'],
                    'id !=' => $fields['id'] ?? 0
                ]
            ])) {
                $this->setError('Элемент с таким символическим кодом уже существует');

                return false;
            }

            if (!$urlObj->checkUrl($fields['code'])) {
                $this->setError('Задайте другой символический код');

                return false;
            }
        }

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable() . '_' . $table], $fields, $entity)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_UPDATE_ELEMENT, $fields, $table)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => $this->getTable() . '_' . $table], $fields, $entity));

        if ($params) {
            $params['date_updated'] = DB::raw('NOW()');
            $params['user_updated'] = User::getId();

            if (!$this->db->update($this->getTable() . '_' . $table, $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись элемента');

                return false;
            }
        }

        Event::trigger(Event::AFTER_UPDATE_ELEMENT, $fields, $table);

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

        $fieldObj = new Field();
        $urlObj = new Url();
        $componentObj = new Component();

        if ($error = Event::trigger(Event::BEFORE_DELETE_ELEMENT, $entity, $table)) {
            $this->setError($error);

            return false;
        }

        $component = $componentObj->getByCode($table);

        $fieldObj->deleteRelativeFiles([
            'table'   => $this->getTable() . '_' . $table,
            'element' => $entity['id']
        ]);

        $urlObj->deleteByCode('b' . $component['id'] . 'e' . $entity['id']);

        $this->db->delete($this->getTable() . '_' . $table, ['id' => $id]);

        Event::trigger(Event::AFTER_DELETE_ELEMENT, $entity, $table);

        return true;
    }

    public function pickupButtons()
    {
        $this->pickupButtons = true;
    }
}