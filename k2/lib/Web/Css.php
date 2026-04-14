<?php

namespace K2\Web;

use K2\IO\File;
use K2\System\Application;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use MatthiasMullie\Minify;

class Css
{
    private static ?Css $instance = null;
    private array $data = [];
    public bool $glue = false;
    public bool $minify = false;

    private function __construct()
    {

    }

    public static function getInstance(): ?Css
    {
        if (self::$instance === null) {
            self::$instance = new Css();
        }

        return self::$instance;
    }

    /**
     * @throws SystemException
     */
    public function add(string $path): void
    {
        $full = Application::getDocumentRoot() . $path;

        if (!file_exists($full)) {
            throw new SystemException(sprintf('Файл стилей не найден %s', $full));
        }

        $back = debug_backtrace();

        $sort = !empty($this->data['file']) ? count($this->data['file']) : 0;

        if (!empty($back[1]['file']) && !str_contains($back[1]['file'], 'design')) {
            $sort += 1000;
        }

        $time = filemtime($full);

        $this->data['file'][] = [
            'file' => $path,
            'time' => $time,
            'sort' => $sort
        ];
    }

    /**
     * @throws SystemException
     */
    public function get(): string
    {
        $result = '';

        if (!array_key_exists('file', $this->data)) {
            return '';
        }

        $this->data['file'] = Tools::arraySort($this->data['file']);

        if ($this->glue) {
            return '<link href="' . $this->glue() . '" rel="stylesheet">' . PHP_EOL;
        }

        foreach ($this->data['file'] as $item) {
            $result .= '<link href="' . $item['file'] . '?' . $item['time'] . '" rel="stylesheet">' . PHP_EOL;
        }

        return $result;
    }

    public static function replaceUrls($url, $quote, $path): string
    {
        if (mb_strpos($url, '://') !== false || mb_strpos($url, 'data:') !== false || mb_substr($url, 0, 1) == '#') {
            return $quote . $url . $quote;
        }

        $url = trim(stripslashes($url), "'\" \r\n\t");
        if (mb_substr($url, 0, 1) == '/') {
            return $quote . $url . $quote;
        }

        return $quote . $path . '/' . $url . $quote;
    }

    private function getFixedIncludes($path, $content): string
    {
        $path = dirname($path);

        $result = preg_replace_callback('#([;\s:]*(?:url|@import)\s*\(\s*)(\'|"|)(.+?)(\2)\s*\)#is',
            function ($matches) use ($path) {
                return $matches[1] . $this->replaceUrls($matches[3], $matches[2], addslashes($path)) . ')';
            },
            $content
        );

        $result = preg_replace_callback('#(\s*@import\s*)([\'"])([^\'"]+)(\2)#is',
            function ($matches) use ($path) {
                return $matches[1] . $this->replaceUrls($matches[3], $matches[2], addslashes($path));
            },
            $result
        );

        return $result;
    }

    private function minify($file): string
    {
        $minifier = new Minify\Css($file);
        $content = $minifier->minify();

        $result = preg_replace("#/\*.*?\*/#s", '', $content);

        return $result;
    }

    /**
     * @throws SystemException
     */
    private function glue(): string
    {
        $root = Application::getDocumentRoot();

        $hexFile = $hexAll = '';
        foreach ($this->data['file'] as $item) {
            $hexFile .= $item['file'];
            $hexAll .= implode('', $item);
        }

        $hexFile = md5($hexFile);
        $hexAll = md5($hexAll);

        $pathFull = '/k2/cache/css/' . $hexFile . '.css';

        $replace = true;
        if (file_exists($root . $pathFull)) {
            $fp = @fopen($root . $pathFull, 'r');
            if ($fp) {
                if (($buffer = fgets($fp, 50)) !== false) {
                    if (preg_match("#/\* (.+) \*/#", $buffer, $match)) {
                        if ($match[1] == $hexAll) {
                            $replace = false;
                        }
                    }
                }
                fclose($fp);
            }
        }

        if ($replace) {
            $result = [];
            $result[] = '/* ' . $hexAll . ' */';
            foreach ($this->data['file'] as $item) {
                $result[] = '/* ' . $item['file'] . ' */';
                $result[] = '';

                if ($this->minify && false) {
                    $content = $this->minify($root . $item['file']);
                } else {
                    $content = file_get_contents($root . $item['file']);
                }

                $content = $this->getFixedIncludes($item['file'], $content);

                $result[] = $content;
                $result[] = '';
            }

            File::create($root . $pathFull, implode(PHP_EOL, $result));
        }

        return $pathFull . '?' . $hexAll;
    }
}