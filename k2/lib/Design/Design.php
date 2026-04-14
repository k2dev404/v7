<?php

namespace K2\Design;

use K2\IO\Dir;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Design extends Common
{
    protected string $table = 'k2_design';

    protected function getFields(): array
    {
        return [
            'code',
            'name',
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
                $this->fullInfo('design', $result);
            }

            return $result;
        } else {
            $this->setError('Шаблон дизайна не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code, $full = false): bool|array
    {
        if ($result = $this->getEntityByCode($code)) {
            if ($full) {
                $this->fullInfo('design', $result);
            }

            return $result;
        } else {
            $this->setError('Шаблон дизайна не найден');

            return false;
        }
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

        $options = [
            'filter' => [
                'code' => $fields['code']
            ]
        ];

        if ($this->db->getOne($this->getTable(), $options)) {
            $this->setError('Шаблон навигации с таким символическим кодом уже существует');

            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!$this->rewriteFilesEntity('/k2/dev/design/', $fields, true)) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись шаблона дизайна');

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

        $this->trim($fields);

        $fields['code'] = $entity['code'];

        if (!$this->rewriteFilesEntity('/k2/dev/design/', $fields)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись шаблона дизайна');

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

        $root = Application::getDocumentRoot();
        Dir::delete($root . '/k2/dev/design/' . $entity['code']);

        return true;
    }
}