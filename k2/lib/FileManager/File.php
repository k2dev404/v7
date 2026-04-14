<?php

namespace K2\FileManager;

use K2\DB\DB;
use K2\IO\Dir;
use K2\IO\Photo;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Registry;
use K2\System\Tools;
use K2\User\User;

class File extends Common
{
    protected string $table = 'k2_file';

    protected function getFields(): array
    {
        return [
            'date_created',
            'user_created',
            'date_updated',
            'user_updated',
            'name',
            'path',
            'type',
            'size',
            'width',
            'height',
            'dir',
            'alt',
            'sort'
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

        $this->setError('Файл не найден');

        return false;
    }

    /**
     * @throws SystemException
     */
    public function add(array $file, array $options = []): bool|int
    {
        $root = Application::getDocumentRoot();

        if (empty($file['tmp_name']) || !file_exists($file['tmp_name'])) {
            $this->setError('Укажите правильный путь к файлу');

            return false;
        }

        if (empty($file['name'])) {
            $file['name'] = pathinfo($file['tmp_name'], PATHINFO_BASENAME);
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $filename = md5(microtime()) . '.' . $ext;

        if (!empty($options['original'])) {
            $filename = pathinfo($file['name'], PATHINFO_FILENAME) . '.' . $ext;
        }

        for ($i = 0; $i < 1000; $i++) {
            if ($i) {
                $dir = Tools::generatePassword(3, '0123456789abcdefghijklmnopqrstuvwxyz') . '/';
            } else {
                $dir = substr(md5($filename), 0, 3) . '/';
            }

            $full = $root . '/files/original/' . $dir . $filename;

            if (!file_exists(\K2\IO\File::convertCharset($full))) {
                break;
            }
        }

        if (empty($full)) {
            return false;
        }

        $current = Application::getInstance()->getCurrent();

        \K2\IO\File::create($full, file_get_contents($file['tmp_name']));

        if (!empty($options['resize']['width']) || !empty($options['resize']['height'])) {
            $photoObj = new Photo();
            $photoObj->resize('/files/original/' . $dir . $filename, $options['resize']);

            clearstatcache();
        }

        $full = \K2\IO\File::convertCharset($full);

        $info = @getimagesize($full);

        $params = $this->preparationFields([
            'date_created' => DB::raw('NOW()'),
            'user_created' => User::getId(),
            'name'         => $file['name'],
            'path'         => '/files/original/' . $dir . $filename,
            'type'         => $info['mime'] ?? '',
            'size'         => filesize($full),
            'width'        => $info[0] ?? '',
            'height'       => $info[1] ?? '',
            'dir'          => $options['dir'] ?? '',
            'alt'          => $options['alt'] ?? '',
            'sort'         => $options['sort'] ?? '',
        ]);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись файла');

            return false;
        }

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update($id, array $fields): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $current = Application::getInstance()->getCurrent();

        $fields['date_updated'] = DB::raw('NOW()');
        $fields['user_updated'] = User::getId();

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись файла');

                return false;
            }
        }

        Registry::delete('files');

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete($id): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $root = Application::getDocumentRoot();

        $dir = str_replace('original', 'preview', substr($entity['path'], 0, (0 - (strlen(pathinfo($entity['name'], PATHINFO_EXTENSION)) + 1))));

        $preview = $root . dirname(str_replace('original', 'preview', $entity['path']));

        if (is_dir($preview)) {
            $list = Dir::getList($root . dirname(str_replace('original', 'preview', $entity['path'])));

            foreach ($list as $item) {
                if (str_starts_with($item, $dir)) {
                    $this->delete($item);
                }
            }
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        \K2\IO\File::delete($root . $entity['path']);

        Registry::delete('files');

        return false;
    }
}