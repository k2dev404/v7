<?php

namespace K2\Module\Seo;

use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Page extends Common
{
    protected string $table = 'k2_module_seo_page';

    protected function getFields(): array
    {
        return [
            'active',
            'site',
            'url',
            'title',
            'h1',
            'description',
            'text'
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'          => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1
            ],
            'url'         => [
                'name'     => 'Ссылка',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'link',
                'target'   => 'blank'
            ],
            'active'      => [
                'name'     => 'Активность',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'checkbox'
            ],
            'site'        => [
                'name'     => 'Сайт',
                'active'   => 1,
                'sortable' => 1,
                'format'   => 'site'
            ],
            'title'       => [
                'name'     => 'Заголовок окна',
                'active'   => 0,
                'sortable' => 1
            ],
            'h1'          => [
                'name'     => 'Заголовок страницы',
                'active'   => 0,
                'sortable' => 1
            ],
            'description' => [
                'name'     => 'Описание страницы',
                'active'   => 0,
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
    public function getById(int $id): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            return $result;
        } else {
            $this->setError('Ссылка не найдена');

            return false;
        }
    }

    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'url'  => 'Ссылка',
            'site' => 'Сайт'
        ])) {
            return false;
        }

        if (preg_match("#https?://.*?(/.+)$#", $fields['url'], $match)) {
            $fields['url'] = $match[1];
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        if (!$this->check($fields)) {
            return false;
        }

        if ($this->getList([
            'filter' => [
                'site' => $fields['site'],
                'url'  => $fields['url']
            ]
        ])) {
            $this->setError('Такая ссылка уже существует');

            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись ссылки');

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

        if ($this->getList([
            'filter' => [
                'site' => $fields['site'],
                'url'  => $fields['url'],
                'id !=' => $entity['id']
            ]
        ])) {
            $this->setError('Такая ссылка уже существует');

            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись ссылки');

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

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function apply()
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();

        $list = $this->getList([
            'filter' => [
                'site' => $current['site']['id'],
                'active'  => 1
            ]
        ]);

        foreach ($list as $item) {
            $find = false;

            $url = $item['url'];

            if (str_ends_with($url, '*')) {
                $url = substr($url, 0, -1);
                if (str_starts_with($_SERVER['REQUEST_URI'], $url)) {
                    $find = true;
                }
            }

            if ($url == $_SERVER['REQUEST_URI']) {
                $find = true;
            }

            if ($find) {
                $keys = [
                    'title',
                    'h1',
                    'keywords',
                    'description',
                    'text'
                ];

                foreach ($keys as $key) {
                    if (!empty($item[$key])) {
                        $app->setProp($key, $item[$key]);
                    }
                }

                break;
            }
        }
    }
}