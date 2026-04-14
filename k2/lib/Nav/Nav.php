<?php

namespace K2\Nav;

use K2\DB\DB;
use K2\IO\Dir;
use K2\Section\Section;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Nav extends Common
{
    protected string $table = 'k2_nav';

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
                'name'     => 'Символический код',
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
                $this->fullInfo('nav', $result);
            }

            return $result;
        } else {
            $this->setError('Шаблон навигации не найден');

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
                $this->fullInfo('nav', $result);
            }

            return $result;
        } else {
            $this->setError('Шаблон навигации не найден');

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

        if (!$this->rewriteFilesEntity('/k2/dev/nav/', $fields, true)) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись шаблона навигации');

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

        if (!$this->rewriteFilesEntity('/k2/dev/nav/', $fields)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись шаблона навигации');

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
        Dir::delete($root . '/k2/dev/nav/' . $entity['code']);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function showSectionMenu(string $code, array $filter = [])
    {
        $app = Application::getInstance();
        $section = new Section();

        $current = $app->getCurrent();

        $list = $section->getList([
            'filter'  => $filter,
            'orderBy' => ['sort' => 'asc']
        ]);

        if ($list) {
            foreach ($list as &$item) {
                if ($current['section']['id'] == $item['id']) {
                    $item['current'] = true;
                }
            }

            $app->controller('nav/' . $code, $list);
        }
    }

    public function showSimpleMenu(string $code, array $result = [])
    {
        $app = Application::getInstance();
        $uri = Application::getRequestBase();

        if ($result) {
            foreach ($result as &$item) {
                if (!empty($item['url']) && str_starts_with($uri, $item['url'])) {
                    $item['current'] = true;
                }
            }

            $app->controller('nav/' . $code, $result);
        }
    }

    public function showPagination(string $code, array $params = [])
    {
        $db = DB::getInstance();
        $data = $db->getData();

        if (!empty($data['page']['total'])) {
            $url = $params['url'] ?? '';
            $weight = $params['width'] ?? 7;

            $ob = new Pagination($data['page']['total'], $data['page']['size'], $data['page']['current'], $url, $weight);
            $result = $ob->getCalculate();

            $app = Application::getInstance();
            $app->controller('nav/' . $code, $result);
        }
    }
}