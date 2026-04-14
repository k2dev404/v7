<?php

namespace K2\System;

use K2\Site\Site;
use K2\System\Exceptions\CookieException;
use K2\System\Exceptions\SystemException;
use K2\User\User;

class Application
{
    private static ?Application $instance = null;
    private array $prop = [];
    private static string|null $documentRoot = null;
    private string $devDir;
    public string $content = '';
    private array $current = [];
    public mixed $result;

    private function __construct()
    {
        $this->devDir = self::getDocumentRoot() . '/k2/dev/';
    }

    public static function getInstance(): ?Application
    {
        if (self::$instance === null) {
            self::$instance = new Application();
        }

        return self::$instance;
    }

    public static function getDocumentRoot(): string
    {
        if (self::$documentRoot !== null) {
            return self::$documentRoot;
        }

        $requestObj = new Request();
        $server = $requestObj->getServer();

        if (!empty($server['DOCUMENT_ROOT'])) {
            $root = $server['DOCUMENT_ROOT'];
        } else {
            $root = dirname(__DIR__, 3);
        }

        self::$documentRoot = str_replace('\\', '/', rtrim($root, '/\\'));

        return self::$documentRoot;
    }

    public static function getRequestBase(): string
    {
        $requestObj = new Request();
        $server = $requestObj->getServer();

        $result = '';

        if (!empty($server['REQUEST_URI'])) {
            $result = explode('?', $server['REQUEST_URI'])[0];
        }

        return $result;
    }

    public static function cleanBuffer(): string
    {
        $content = ob_get_contents();

        ob_end_clean();

        return $content;
    }

    public function getDevDir(): string
    {
        return $this->devDir;
    }

    /**
     * @throws SystemException
     * @throws CookieException
     */
    public function init(): void
    {
        $setting = [];

        $list = Setting::getInstance()->getList();
        foreach ($list as $item) {
            $setting[$item['code']] = $item['value'];
        }

        $this->setCurrent('setting', $setting);

        if (str_starts_with(self::getRequestBase(), '/k2/admin/')) {
            $this->setCurrent('admin_mode', 1);
        }

        $userObj = new User();
        $userObj->automaticAuthorize();

        if (empty($this->current['user'])) {
            $this->setCurrent('user', []);
        }

        $siteObj = new Site();

        $site = [];
        foreach ($siteObj->getList() as $item) {
            if (!$site) {
                $site = $item;

                continue;
            }

            if ($item['domain'] == $_SERVER['HTTP_HOST']) {
                $site = $item;

                break;
            }

            if ($item['alias'] && in_array($_SERVER['HTTP_HOST'], explode("\r\n", $item['alias']))) {
                $site = $item;

                break;
            }
        }

        $this->setCurrent('site', $site);
    }

    public function setDesign($template): void
    {
        $this->setProp('design', $template);
    }

    public function getDesign()
    {
        return $this->getProp('design');
    }

    public function setProp($key, $value): void
    {
        $this->prop[$key] = $value;
    }

    public function getProp($key)
    {
        if (array_key_exists($key, $this->prop)) {
            return $this->prop[$key];
        }

        return null;
    }

    public function controller($dir, $result = null, bool $return = false, bool $isChild = false): string
    {
        $path = rtrim($this->devDir . $dir, '/') . '/';

        $ob = new Controller($path);
        $ob->isChild = $isChild;

        if ($return) {
            ob_start();
            $ob->init($result);
            $html = ob_get_contents();
            ob_end_clean();
            return $html;
        } else {
            $ob->init($result);
        }

        return '';
    }

    public function run(): void
    {
        if (!$design = $this->getDesign()) {
            echo $this->content;

            return;
        }

        $this->controller('design/' . $design);
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setCurrent(string $key, $value): void
    {
        $this->current[$key] = $value;
    }

    public function magnetCurrent(array &$current): void
    {
        $this->current = &$current;
    }

    public function getCurrent(): array
    {
        return $this->current;
    }

    public function getProtocol(): string
    {
        $protocol = strtolower(substr($_SERVER['SERVER_PROTOCOL'], 0, 5)) == 'https' ? 'https' : 'http';
        if ($_SERVER['SERVER_PORT'] == 443) {
            $protocol = 'https';
        } elseif (isset($_SERVER['HTTPS']) && (($_SERVER['HTTPS'] == 'on') || ($_SERVER['HTTPS'] == '1'))) {
            $protocol = 'https';
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https' || !empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] == 'on') {
            $protocol = 'https';
        }

        return $protocol;
    }
}