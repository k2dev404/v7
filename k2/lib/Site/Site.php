<?php

namespace K2\Site;

use K2\Field\Field;
use K2\Section\Section;
use K2\System\Common;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Registry;
use K2\System\Tools;

class Site extends Common
{
    protected string $table = 'k2_site';

    protected function getFields(): array
    {
        return [
            'active',
            'name',
            'domain',
            'https',
            'root',
            'design',
            'alias',
            'section_index',
            'section_not_found',
            'permission',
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
    public function getById(int $id)
    {
        $result = Registry::get('site-' . $id);

        if (!$result) {
            $result = $this->db->getOne($this->getTable(), [
                'filter' => [
                    'id' => $id
                ]
            ]);

            if (!$result) {
                $this->setError('Сайт не найден');

                return false;
            }

            Registry::set('site-' . $id, $result);
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        $sectionObj = new Section();

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name'   => 'Название',
            'design' => 'Макет дизайна'
        ])) {
            return false;
        }

        if (!empty($fields['alias'])) {
            $fields['alias'] = implode("\r\n", Tools::arrayClear(explode("\r\n", $fields['alias'])));
        }

        $fieldObj = new Field();

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable()], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_ADD_SITE, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => $this->getTable()], $fields));

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись сайта');

            return false;
        }

        $sectionHome = $sectionObj->add([
            'active'  => 1,
            'site'    => $id,
            'name'    => 'Стартовая страница',
            'code'    => 'home',
            'url_fix' => '/'
        ]);

        $section404 = $sectionObj->add([
            'site' => $id,
            'name' => 'Страница не найдена',
            'code' => '404'
        ]);

        $sectionObj->resort($id);

        $this->update($id, [
            'section_index'     => $sectionHome,
            'section_not_found' => $section404
        ]);

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_SITE, $fields);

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

        $fieldObj = new Field();
        $sectionObj = new Section();

        $this->trim($fields);

        if (!empty($fields['alias'])) {
            $fields['alias'] = implode("\r\n", Tools::arrayClear(explode("\r\n", $fields['alias'])));
        }

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable()], $fields, $entity)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_UPDATE_SITE, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => $this->getTable()], $fields, $entity));

        if ($params) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись списка');

                return false;
            }
        }

        Registry::delete('site-' . $id);

        if (!empty($params['design'])) {
            $list = $sectionObj->getList([
                'filter' => [
                    'site'   => $entity['id'],
                    'level'  => 1,
                    'design' => 0,
                ]
            ]);

            foreach ($list as $item) {
                $sectionObj->update($item['id'], []);
            }
        }

        Event::trigger(Event::AFTER_UPDATE_SITE, $fields);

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
        $sectionObj = new Section();

        if ($error = Event::trigger(Event::BEFORE_DELETE_SITE, $entity)) {
            $this->setError($error);

            return false;
        }

        $list = $sectionObj->getList([
            'filter' => [
                'site'   => $entity['id'],
                'level'  => 1,
            ]
        ]);

        foreach ($list as $item)
        {
            $sectionObj->delete($item['id']);
        }

        $fieldObj->deleteRelativeFiles([
            'table'   => $this->getTable(),
            'element' => $entity['id']
        ]);

        $this->db->delete('k2_user_setting', [
            'code'  => 'site_active',
            'value' => $entity['id']
        ]);

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        Registry::delete('site-' . $entity['id']);

        Event::trigger(Event::AFTER_DELETE_SITE, $entity);

        return true;
    }
}