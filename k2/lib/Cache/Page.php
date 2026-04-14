<?php

namespace K2\Cache;

use K2\IO\Dir;
use K2\System\Application;
use K2\System\Common;
use K2\DB\DB;
use K2\System\Config;
use K2\System\Exceptions\SystemException;

class Page extends Common
{
    protected string $table = 'k2_module_cache_page';
    public static bool $isActive = false;

    protected function getFields(): array
    {
        return [
            'date',
            'table',
            'url',
        ];
    }

    private function getIgnoreTables(): array
    {
        return [
            'k2_dir',
            'k2_email',
            'k2_field',
            'k2_file',
            'k2_form',
            'k2_mode_cache_page',
            'k2_module',
            'k2_module_seo_page',
            'k2_module_seo_redirect',
            'k2_module_seo_setting',
            'k2_module_seo_sitemap',
            'k2_module_seo_sitemap_xml',
            'k2_module_seo_template',
            'k2_module_shop_address',
            'k2_module_shop_cart',
            'k2_module_shop_delivery',
            'k2_module_shop_order',
            'k2_module_shop_payer',
            'k2_module_shop_payer_element',
            'k2_module_shop_payment',
            'k2_module_shop_payment_handler',
            'k2_module_shop_status',
            'k2_permission_default',
            'k2_permission_type',
            'k2_setting',
            'k2_system',
            'k2_user',
            'k2_user_group',
            'k2_user_setting',
            'k2_user_setting_view'
        ];
    }

    public function getConfig(): array
    {
        $file = Application::getDocumentRoot() . '/k2/cache-page/enable.php';
        $config = Application::getDocumentRoot() . '/k2/cache-page/config.php';

        if (!file_exists($file) || !file_exists($config)) {
            return [];
        }

        return include $config;
    }

    private function compare($url, $list): bool
    {
        foreach ($list as $item) {
            if (str_ends_with($item, '*')) {
                if (str_starts_with($url, substr($item, 0, -1))) {
                    return true;
                }
            } else if ($url == $item) {
                return true;
            }
        }

        return false;
    }

    public function isAvailable(): bool
    {
        if (!$config = $this->getConfig()) {
            return false;
        }

        if (empty($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'GET') {
            return false;
        }

        if ($_GET) {
            return false;
        }

        if (!empty($_COOKIE['k2_auth'])) {
            return false;
        }

        $path = Application::getRequestBase();

        if (!$this->compare($path, $config['enable']) || ($config['disable'] && $this->compare($path, $config['disable']))) {
            return false;
        }

        return true;
    }

    private function getFilePath(string $url, bool $full = false): string
    {
        $exp = explode('/', $url);

        foreach ($exp as $key => $value) {
            if ($key) {
                $exp[$key] = preg_replace("#[^a-z0-9\-_]#", '-', $value);
            }
        }

        if ($full) {
            $ext = $exp[count($exp) - 1];

            if (strlen($ext)) {
                $exp[count($exp) - 1] = str_replace('-html', '.html', $ext);
            } else {
                $exp[count($exp) - 1] = 'index.html';
            }

            $result = Application::getDocumentRoot() . '/k2/cache-page/data/' . implode('/', $exp);
        } else {
            $result = implode('/', array_splice($exp, 0, -1));
        }

        return $result;
    }

    public function show(): bool
    {
        if (!$this->isAvailable()) {
            return false;
        }

        self::$isActive = true;

        DB::$debug = true;

        $file = $this->getFilePath($_SERVER['HTTP_HOST'] . Application::getRequestBase(), true);

        if (file_exists($file)) {
            echo file_get_contents($file);

            return true;
        }

        return false;
    }

    private function getQueries(): array
    {
        $result = [];

        $data = DB::getInstance()->getData();

        $ignore = $this->getIgnoreTables();

        if (empty($data['stat']['queries'])) {
            return $result;
        }

        foreach ($data['stat']['queries'] as $item) {
            $find = false;
            foreach ($ignore as $table) {
                if (str_contains($item['query'], $table)) {
                    $find = true;

                    break;
                }
            }

            if ($find) {
                continue;
            }

            if (!preg_match("#FROM `k2_(.+?)`#", $item['query'], $match)) {
                continue;
            }

            $result[] = $match[1];
        }

        return array_unique($result);
    }

    /**
     * @throws SystemException
     */
    public function remember($content): bool
    {
        if (!self::$isActive) {
            return false;
        }

        $app = Application::getInstance();
        $current = $app->getCurrent();
        $fileObj = new \K2\IO\File();

        if (empty($current['status']) || $current['status'] !== 200) {
            return false;
        }

        $tables = $this->getQueries();

        $path = $_SERVER['HTTP_HOST'] . Application::getRequestBase();

        foreach ($tables as $table) {
            $this->add([
                'table' => $table,
                'url'   => $path
            ]);
        }

        $file = $this->getFilePath($path, true);

        $fileObj::create($file, $content);

        return true;
    }

    /**
     * @throws SystemException
     */
    public static function clearing(): bool
    {
        $ob = new self();

        if (!$ob->getConfig()) {
            return false;
        }

        $db = DB::getInstance();

        $config = Config::get('db');

        $ignore = $ob->getIgnoreTables();

        $delete = [];

        $list = $db->getQueryResult("SHOW TABLE STATUS FROM `" . $config['database'] . "`;");

        foreach ($list as $item) {
            if (in_array($item['Name'], $ignore)) {
                continue;
            }

            $data = $item['Update_time'] ?: $item['Create_time'];
            $table = str_replace('k2_', '', $item['Name']);

            $list = $ob->getList([
                'filter' => [
                    'table' => $table,
                    'date <' => $data
                ],
                'select' => [
                    'url'
                ]
            ]);

            foreach ($list as $row) {
                $delete[$row['url']] = true;
            }
        }

        if (!$delete) {
            return false;
        }

        foreach ($delete as $key => $none) {
            $file = $ob->getFilePath($key, true);

            $ob->db->delete($ob->getTable(), ['url' => $key]);

            if (file_exists($file)) {
                unlink($file);
            }
        }

        return true;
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
    public function add(array $fields): bool|int
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'table' => 'Таблица',
            'url'   => 'Ссылка'
        ])) {
            return false;
        }

        if ($this->getList([
            'filter' => [
                'table' => $fields['table'],
                'url'   => $fields['url'],
            ]
        ])) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $params['date'] = DB::raw('NOW()');

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись страницы кеша');

            return false;
        }

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function delete(string $table): bool
    {
        $this->db->delete($this->getTable(), ['table' => $table]);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function clear(): void
    {
        Dir::clear(Application::getDocumentRoot() . '/k2/cache-page/data/');

        $this->db->query('TRUNCATE TABLE k2_module_cache_page;');
    }
}