<?php

namespace K2\FileManager;

use K2\DB\DB;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\User\User;

class Dir extends Common
{
    protected string $table = 'k2_dir';

    protected function getFields(): array
    {
        return [
            'date_created',
            'user_created',
            'date_updated',
            'user_updated',
            'name',
            'parent',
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
        }

        $this->setError('Папка не найдена');

        return false;
    }

    /**
     * @throws SystemException
     */
    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name' => 'Название',
        ])) {
            return false;
        }

        if (empty($fields['parent'])) {
            $fields['parent'] = 1;
        }

        if ($this->db->getOne($this->getTable(), [
            'filter' => [
                'name'   => $fields['name'],
                'parent' => $fields['parent'],
                'id !='   => $fields['id'] ?? 0,
            ]
        ])) {
            $this->setError('Папка с таким название уже существует');

            return false;
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields = []): bool|int
    {
        if (!$this->check($fields)) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись папки');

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

        $fields = Tools::arrayMerge($entity, $fields);

        if (!$this->check($fields)) {
            return false;
        }

        $params = $this->preparationFields($fields, $entity);

        if ($params) {
            $params['date_created'] = DB::raw('NOW()');
            $params['user_created'] = User::getId();

            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись папки');

                return false;
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): int
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $fileObj = new File();

        $list = $this->getList([
            'filter' => [
                'parent' => $entity['id'],
            ]
        ]);

        foreach ($list as $item) {
            $this->delete($item['id']);
        }

        $list = $fileObj->getList([
            'filter' => [
                'dir' => $entity['id'],
            ]
        ]);

        if ($list) {
            foreach ($list as $item) {
                $fileObj->delete($item['id']);
            }
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        return true;
    }

    private function backArray($id, $list, $result = [])
    {
        if (!empty($list[$id])) {
            $result[] = $list[$id];

            $result = $this->backArray($list[$id]['parent'], $list, $result);
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function getBack(int $id): array
    {
        $list = $this->getList([
            'filter' => [
                'id' => $id
            ]
        ]);

        if (!$list) {
            return [];
        }

        $list = Tools::arrayKey($list);

        $dir = $list[$id];

        if (!$dir) {
            return [];
        }

        return array_reverse($this->backArray($dir['parent'], $list, [$dir]));
    }
}