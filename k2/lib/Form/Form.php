<?php

namespace K2\Form;

use K2\IO\Dir;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Request;
use K2\System\Tools;

class Form extends Common
{
    protected string $table = 'k2_form';

    protected function getFields(): array
    {
        return [
            'code',
            'name',
            'captcha',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'   => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1,
                'align'    => 'center'
            ],
            'name' => [
                'name'     => 'Название',
                'format'   => 'link_edit',
                'active'   => 1,
                'sortable' => 1
            ],
            'code' => [
                'name'     => ' Символический код',
                'active'   => 1,
                'sortable' => 1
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
    public function getById(int $id, $full = false): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            if ($full) {
                $this->fullInfo('form', $result);
            }

            return $result;
        } else {
            $this->setError('Форма не найдена');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code, $full = false): bool|array
    {
        if ($result = $this->db->getOne($this->getTable(), [
            'filter' => [
                'code' => $code
            ]
        ])) {
            if ($full) {
                $this->fullInfo('component', $result);
            }

            return $result;
        }

        $this->setError('Форма не найдена');

        return false;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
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
                'code' => $fields['code']
            ]
        ])) {
            $this->setError('Форма с таким символическим кодом уже существует');

            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!$this->rewriteFilesEntity('/k2/dev/form/', $fields, true)) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись компонента');

            return false;
        }

        $sql = "CREATE TABLE `k2_form_" . $params['code'] . "` (
					`id` int(11) NOT NULL AUTO_INCREMENT,
					`date_created` datetime NOT NULL default '0000-00-00 00:00:00',
					`date_updated` datetime NOT NULL default '0000-00-00 00:00:00',
					`user_created` int(11) NOT NULL,
					`user_updated` int(11) NOT NULL,
					`active` tinyint(1) NOT NULL,
					PRIMARY KEY (`id`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

        $this->db->getQueryResult($sql);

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

        $this->trim($fields);

        $fields['code'] = $entity['code'];

        if (!$this->rewriteFilesEntity('/k2/dev/form/', $fields)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись формы');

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

        $this->db->delete($this->getTable(), ['id' => $id]);
        $this->db->delete('k2_field', ['table' => 'k2_form_' . $entity['code']]);
        $this->db->delete('k2_user_setting_view', ['code' => 'k2_form' . $entity['id']]);

        $this->db->drop('k2_form_' . $entity['code']);

        $root = Application::getDocumentRoot();

        Dir::delete($root . '/k2/dev/form/' . $entity['code']);

        return true;
    }

    public function check(array $fields, array $options = [], string $template = 'Заполните поле "%field%"'): array|bool|string
    {
        $request = new Request();

        if (!$options) {
            $options = $request->getPostAll();
        }

        foreach ($fields as $key => $name) {
            $field = '';
            if (isset($options[$key]) && !is_array($options[$key])) {
                $field = trim($options[$key]);
            }

            if ($field === '') {
                return str_replace('%field%', $name, $template);
            }
        }

        return false;
    }
}