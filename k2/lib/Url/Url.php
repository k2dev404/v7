<?php

namespace K2\Url;

use K2\Component\Component;
use K2\Component\Category;
use K2\Section\Container;
use K2\Section\Section;
use K2\Site\Site;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Registry;
use K2\System\Tools;

class Url extends Common
{
    protected string $table = 'k2_url';

    protected function getFields(): array
    {
        return [
            'site',
            'section',
            'container',
            'component',
            'category',
            'code',
            'url',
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
    public function getAll()
    {
        $result = Registry::get('url');

        if (!$result) {
            foreach ($this->getList() as $item) {
                $result[$item['code']] = $item;
            }

            Registry::set('url', $result);
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function getById(int $id)
    {
        foreach ($this->getAll() as $item) {
            if ($item['id'] == $id) {
                return $item;
            }
        }

        $this->setError('Ссылка не найдена');

        return false;
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code)
    {
        $result = [];

        $all = $this->getAll();

        if (!empty($all[$code])) {
            $result = $all[$code];
            $result['url'] = $all[$code]['url'];
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function set(string $code, array $fields)
    {
        $all = $this->getAll();

        $all[$code] = $fields;

        Registry::set('url', $all);
    }

    /**
     * @throws SystemException
     */
    public function respective(string $code, array &$fields)
    {
        if ($url = $this->getByCode($code)) {
            $fields['url'] = $url['url'];
        }
    }

    /**
     * @throws SystemException
     */
    public function respectiveElement(array $component, array $container, array &$items)
    {
        $url = '';

        if (!empty($items['category'])) {
            if ($entity = $this->getByCode('b' . $component['id'] . 'c' . $items['category'])) {
                $url = $entity['url'];
            }
        } else {
            if ($entity = $this->getByCode('s' . $items['section'])) {
                $url = $entity['url'];
            }
        }

        if (!empty($container['element_template'])) {
            if ($container['element_template'] == 1) {
                $url .= $items['id'] . '.html';
            }

            if ($container['element_template'] == 2) {
                $url .= $items['code'] . '.html';
            }
        }

        $items['url'] = $url;
    }

    public function getCode(array $fields = []): string
    {
        $result = '';

        if (!empty($fields['category'])) {
            if (empty($fields['component'])) {
                return '';
            }

            $result = 'b' . $fields['component'] . 'c' . $fields['category'];
        } else if (!empty($fields['section'])) {
            $result = 's' . $fields['section'];
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields)
    {
        $this->trim($fields);

        if (!$this->check($fields)) {
            return false;
        }

        $list = [];
        foreach ($this->getList() as $item) {
            $list[$item['code']] = $item;
        }

        if (!empty($list[$fields['code']])) {
            $id = $list[$fields['code']]['id'];
            if ($this->update($id, $fields)) {
                return $id;
            }

            return false;
        }

        $params = [
            'site'      => $fields['site'],
            'section'   => $fields['section'],
            'container' => $fields['container'] ?? '',
            'component'     => $fields['component'] ?? '',
            'category'  => $fields['category'] ?? '',
            'code'      => $fields['code'] ?? '',
            'url'       => $fields['url'] ?? '',
        ];

        $id = $this->db->insert($this->getTable(), $params);

        if (!$id) {
            $this->setError('Не удается создать запись ссылки');

            return false;
        }

        $this->set($fields['code'], $params);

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

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись ссылки');

                return false;
            }
        }

        $this->set($fields['code'], $fields);

        return true;
    }

    private function check(array &$fields): bool
    {
        if (!$this->checkFields($fields, [
            'url'     => 'Оригинальная ссылка',
            'site'    => 'Сайт',
            'section' => 'Раздел',
        ])) {
            return false;
        }

        if (!$code = $this->getCode($fields)) {
            $this->setError('Неверный символьный код');

            return false;
        }

        $fields['code'] = $code;

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): bool
    {
        foreach ($this->getAll() as $item) {
            if ($item['id'] == $id) {
                return $this->deleteByCode($item['code']);
            }
        }

        return false;
    }

    /**
     * @throws SystemException
     */
    public function deleteByCode(string $code): bool
    {
        if (!$entity = $this->getByCode($code)) {
            return false;
        }

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        Registry::delete('url');

        return true;
    }

    /**
     * @throws SystemException
     */
    public function checkUrl(string $url, array $fields = []): bool
    {
        $url = trim($url);

        $code = $this->getCode($fields);

        foreach ($this->getAll() as $item) {
            if ($item['url'] == $url && $item['code'] != $code && $item['site'] == $fields['site']) {
                return false;
            }
        }

        return true;
    }

    public function checkCode(string $url): bool
    {
        if (!preg_match("#^[a-z0-9\-_]+$#", trim($url))) {
            $this->setError('В символическом коде допускаются латинские буквы, цифры, тире и нижнее подчеркивание');

            return false;
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function getGenerateUrl(string $type, array $options, array $fields = []): string
    {
        $site = $options['site'] ?? [];
        $section = $options['section'] ?? [];
        $category = $options['category'] ?? [];
        $container = $options['container'] ?? [];
        $component = $options['component'] ?? [];

        $result = '';

        if ($type == 'category') {
            if (empty($container['category_template'])) {
                return '';
            }

            $base = [];

            if ($site['section_index'] != $section['id']) {
                $base = explode('/', $section['url']);
            }

            if ($container['category_template'] == 1) {
                $base[] = $fields['code'];

                $result = '/' . implode('/', Tools::arrayClear($base)) . '/';
            }

            if ($container['category_template'] == 2) {
                if ($category) {
                    $categoryObj = new Category();

                    foreach ($categoryObj->getBack($component['code'], $fields['parent']) as $item) {
                        $base[] = $item['code'];
                    }
                }

                $base[] = $fields['code'];

                $result = '/' . implode('/', Tools::arrayClear($base)) . '/';
            }
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function reindexCategory(int $container, array $filter = []): bool
    {
        $sectionObj = new Section();
        $containerObj = new Container();
        $componentObj = new Component();
        $siteObj = new Site();

        if (!$container = $containerObj->getById($container)) {
            $this->setError($containerObj->getError());

            return false;
        }

        $filter['container'] = $container['id'];

        $component = $componentObj->getById($container['component']);
        $section = $sectionObj->getById($container['section']);
        $site = $siteObj->getById($section['site']);

        $categoryObj = new Category();

        if (!$container['category_template']) {
            $this->db->delete($this->getTable(), $filter);

            return true;
        }

        $list = $categoryObj->getList($component['code'], [
            'filter' => $filter,
            'select' => [
                'id',
                'name',
                'code',
                'parent'
            ]
        ]);

        foreach ($list as $item) {
            if (!strlen($item['code'])) {
                $item['code'] = $this->getTranslation($item['name']);
            }

            $params = [
                'site'      => $site['id'],
                'component'     => $component['id'],
                'section'   => $section['id'],
                'container' => $container['id'],
                'category'  => $item['id'],
                'url'       => $this->getGenerateUrl('category', [
                    'site'      => $site,
                    'section'   => $section,
                    'container' => $container,
                    'category'  => $item,
                    'component'     => $component,
                ], $item)
            ];

            $this->add($params);
        }

        return true;
    }

    public function getTranslation(string $text): string
    {
        $word = [
            'а' => 'a',
            'б' => 'b',
            'в' => 'v',
            'г' => 'g',
            'д' => 'd',
            'е' => 'e',
            'ё' => 'yo',
            'ж' => 'zh',
            'з' => 'z',
            'и' => 'i',
            'й' => 'j',
            'к' => 'k',
            'л' => 'l',
            'м' => 'm',
            'н' => 'n',
            'о' => 'o',
            'п' => 'p',
            'р' => 'r',
            'с' => 's',
            'т' => 't',
            'у' => 'u',
            'ф' => 'f',
            'х' => 'x',
            'ц' => 'cz',
            'ч' => 'ch',
            'ш' => 'sh',
            'щ' => 'shh',
            'ы' => 'y',
            'э' => 'e',
            'ю' => 'y',
            'я' => 'ya'
        ];

        $result = mb_strtolower($text, 'UTF-8');
        $result = strtr($result, $word);
        $result = trim($result);
        $result = preg_replace("#[^0-9a-z-_ ]#i", '', $result);
        $result = preg_replace("#\s+#", '-', $result);
        $result = str_replace(' ', '-', $result);

        return $result;
    }
}