<?php

namespace K2\System;

use K2\DB\DB;
use K2\IO\File;
use K2\System\Exceptions\SystemException;

class Common
{
    protected ?DB $db;
    protected string $error = '';

    public function __construct()
    {
        $this->db = DB::getInstance();
    }

    public function getTable(): string
    {
        return $this->table ?? '';
    }

    protected function getFields(): array
    {
        return [];
    }

    /**
     * @throws SystemException
     */
    public function getEntityList(array $options = []): array
    {
        if (isset($this->table)) {
            $this->unserializeOptions($options);

            if ($result = $this->db->getList($this->table, $options)) {
                return $result;
            }
        }

        return [];
    }

    /**
     * @throws SystemException
     */
    public function getEntityById(int $id): bool|array
    {
        if (isset($this->table)) {
            $options = [
                'filter' => [
                    'id' => $id
                ]
            ];

            $this->unserializeOptions($options);

            return $this->db->getOne($this->getTable(), $options);
        }

        return false;
    }

    /**
     * @throws SystemException
     */
    public function getEntityByCode(string $code): bool|array
    {
        if (isset($this->table)) {
            $options = [
                'filter' => [
                    'code' => $code
                ]
            ];

            $this->unserializeOptions($options);

            return $this->db->getOne($this->table, $options);
        }

        return false;
    }

    protected function fullInfo(string $type, &$entity): void
    {
        $root = Application::getDocumentRoot();

        $entity['controller'] = File::read($root . '/k2/dev/' . $type . '/' . $entity['code'] . '/controller.php');

        $description_file = $root . '/k2/dev/' . $type . '/' . $entity['code'] . '/description.php';

        if (file_exists($description_file)) {
            $description = include $description_file;

            if (isset($description['templates'])) {
                $entity['templates'] = [];

                foreach ($description['templates'] as $key => $name) {
                    $entity['templates'][$key] = [
                        'name'    => $name,
                        'content' => File::read($root . '/k2/dev/' . $type . '/' . $entity['code'] . '/templates/' . $key . '.php')
                    ];
                }
            }
        }
    }

    protected function setError($text): void
    {
        $this->error = $text;
    }

    public function getError(): string
    {
        return $this->error;
    }

    public function unserializeOptions(array &$options = []): void
    {
        if (!empty($this->serialize)) {
            $options['unserialize'] = $this->serialize;
        }
    }

    public function checkFields(array $fields, array $options = [], string $template = 'Заполните поле "%field%"'): bool
    {
        foreach ($options as $key => $name) {
            $field = '';
            if (isset($fields[$key]) && !is_array($fields[$key])) {
                $field = trim($fields[$key]);
            }

            if ($field === '') {
                $this->setError(str_replace('%field%', $name, $template));

                return false;
            }
        }

        return true;
    }

    protected function arraySlim(array $fields): array
    {
        $result = [];

        foreach ($fields as $key => $value) {
            if (is_array($value)) {
                $value = serialize($value);
            } else if (!is_object($value)) {
                $value = trim((string)$value);
            }

            $result[$key] = $value;
        }

        return $result;
    }

    public function serialize($value)
    {
        if (is_array($value)) {
            return serialize($value);
        }

        return $value;
    }

    public function trim(array &$fields): void
    {
        foreach ($fields as $key => $value) {
            if (!is_array($value)) {
                $fields[$key] = trim($value);
            }
        }
    }

    public function preparationFields(array $fields, array $entity = []): array
    {
        $original = $this->getFields();

        $entity = $this->arraySlim($entity);
        $fields = $this->arraySlim($fields);

        $result = [];

        foreach ($fields as $key => $value) {
            if (isset($entity[$key]) && $entity[$key] === $value) {
                continue;
            }

            $result[$key] = $value;
        }

        foreach ($result as $key => $value) {
            if (!in_array($key, $original)) {
                unset($result[$key]);
            }

            if (!empty($this->serialize) && in_array($key, $this->serialize) && isset($result[$key]) && is_array($result[$key])) {
                $result[$key] = serialize($result[$key]);
            }
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function rewriteFilesEntity(string $path, array $fields, bool $default = false): bool
    {
        $controller = !empty($fields['controller']) ? (string)$fields['controller'] : '';
        $templates = !empty($fields['templates']) ? (array)$fields['templates'] : [];

        $files = [];

        if ($default || strlen($controller)) {
            $files['/controller.php'] = $controller;
        }

        if ($default || !empty($templates)) {
            $description = [];

            foreach ($templates as $key => $item) {
                if (!Tools::checkSymbolCode($key)) {
                    $this->setError('Название шаблона должно состоять из набора символов a-z0-9_');

                    return false;
                }

                if (isset($item['name'])) {
                    $description['templates'][$key] = $item['name'];
                    $files['/templates/' . $key . '.php'] = $item['content'];
                }
            }

            $files['/description.php'] = Tools::generateDescription($description);
        }

        if (isset($fields['templates']) && !$templates) {
            $files['/description.php'] = Tools::generateDescription(['templates' => []]);
        }

        $root = Application::getDocumentRoot();

        foreach ($files as $key => $content) {
            File::create($root . $path . $fields['code'] . $key, $content);
        }

        return true;
    }
}