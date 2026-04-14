<?php

namespace K2\Web;

use K2\IO\File;
use K2\System\Application;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use MatthiasMullie\Minify;

class Js
{
    private static ?Js $instance = null;
    private array $data = [];
    public bool $glue = false;
    public bool $minify = false;

    private function __construct()
    {

    }

    public static function getInstance(): ?Js
    {
        if (self::$instance === null) {
            self::$instance = new Js();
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
            throw new SystemException(sprintf('Файл скриптов не найден %s', $full));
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
            'sort' => $sort,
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
            return '<script src="' . $this->glue() . '"></script>' . PHP_EOL;
        }

        foreach ($this->data['file'] as $item) {
            $result .= '<script src="' . $item['file'] . '?' . $item['time'] . '"></script>' . PHP_EOL;
        }

        return $result;
    }

    private function minify($file): string
    {
        $minifier = new Minify\JS($file);
        $result = $minifier->minify();

        $result = preg_replace("#/\*.*?\*/#s", '', $result);
        $result = trim($result);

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

        $pathFull = '/k2/cache/js/' . $hexFile . '.js';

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

                if ($this->minify) {
                    $content = $this->minify($root . $item['file']);
                } else {
                    $content = file_get_contents($root . $item['file']);
                }

                $result[] = $content;
                $result[] = '';
            }

            File::create($root . $pathFull, implode(PHP_EOL, $result));
        }

        return $pathFull . '?' . $hexAll;
    }
}