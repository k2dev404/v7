<?php

namespace K2\System;

use JetBrains\PhpStorm\NoReturn;

class Tools
{
    const TYPE_ASBINT = 'absint';
    const TYPE_BOOL = 'bool';
    const TYPE_STRING = 'string';
    const TYPE_ARRAY = 'array';

    public static function getClearValue($value, $type = null, $default = null, bool $htmlspecialchars = false)
    {
        $clear = null;
        $check = null;
        $def = null;

        if (is_null($value) && !is_null($default)) {
            $value = $default;
        }

        if ($type == self::TYPE_ASBINT) {
            $clear = abs((int)$value);
            $check = preg_match("#^[0-9]+$#", (string)$value) && (int)$value == $value;
            $def = 0;
        }

        if ($type == self::TYPE_BOOL) {
            $clear = (bool)($value);
            $check = (bool)$value;
            $def = false;
        }

        if ($type == self::TYPE_STRING) {
            $clear = trim((string)$value);
            $check = !is_array($value);
            $def = '';
        }

        if ($type == self::TYPE_ARRAY) {
            $clear = (array)$value;
            $check = is_array($value);
            $def = [];
        }

        $result = $value;

        if (!is_null($type)) {
            if ($check) {
                $result = $clear;
            } else {
                $result = $def;
            }
        }

        if ($htmlspecialchars && $type == self::TYPE_STRING) {
            return htmlspecialchars($result);
        }

        return $result;
    }

    public static function arrayMerge(array $array1, array $array2, $sub = false): array
    {
        $result = $array1;

        foreach ($array2 as $key => $item) {
            if (is_array($item)) {
                if ($sub) {
                    foreach ($item as $itemKey => $value) {
                        if (!is_array($result[$key])) {
                            $result[$key] = [];
                        }

                        $result[$key][$itemKey] = $value;
                    }
                } else {
                    $result[$key] = $item;
                }
            } else {
                $result[$key] = $item;
            }
        }

        return $result;
    }

    public static function arrayKey(array $array, string $key = 'id'): array
    {
        $result = [];

        foreach ($array as $item) {
            $result[$item[$key]] = $item;
        }

        return $result;
    }

    public static function arrayClear(array $array): array
    {
        $result = [];

        foreach ($array as $item) {
            $item = trim($item);

            if ($item) {
                $result[] = $item;
            }
        }

        return $result;
    }

    private static function arraySortApply(array $first, array $second, string $key): bool
    {
        return $first[$key] > $second[$key];
    }

    public static function arraySort(array $array, string $key = 'sort', bool $reverse = false): array
    {
        array_multisort(array_column($array, $key), SORT_ASC, $array);

        if ($reverse) {
            $array = array_reverse($array);
        }

        return $array;
    }

    public static function toArray($text, $separation = ','): array
    {
        $result = $text;
        if (!is_array($text)) {
            $result = explode($separation, (string)$text);
        }

        return self::arrayClear($result);
    }

    public static function lowerKey($array): array
    {
        $new = [];

        if (is_array($array)) {
            foreach ($array as $key => $item) {
                $new[strtolower($key)] = $item;
            }
        }

        return $new;
    }

    public static function lastKey($array): int|string|null
    {
        $key = 0;

        if (is_array($array)) {
            end($array);
            $key = key($array);
        }

        return $key;
    }

    public static function generatePassword(int $length = 10, string $symbols = ',.#!*%$:-^@{}[]()_+=<>?&0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'): string
    {
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= substr(str_shuffle($symbols), 0, 1);
        }

        return $result;
    }

    #[NoReturn] public static function redirect(string $path = '/', int $status = 302): void
    {
        header('Location: ' . $path, true, $status);

        exit;
    }

    public static function urlQuery(array $get = [], array $delete = []): string
    {
        $url = $_GET;

        if ($get) {
            foreach ($get as $key => $value) {
                $url[$key] = $value;
            }
        }

        if ($delete) {
            foreach ($delete as $item) {
                unset($url[$item]);
            }
        }

        $result = Application::getRequestBase();

        if ($url) {
            $result .= '?' . http_build_query($url);
        }

        return $result;
    }

    public static function dateFormat($date, $template = 'd.m.Y H:i'): string
    {
        $month = [
            'января',
            'февраля',
            'марта',
            'апреля',
            'мая',
            'июня',
            'июля',
            'августа',
            'сентября',
            'октября',
            'ноября',
            'декабря'
        ];

        $list = [
            'y' => 0,
            'm' => 0,
            'd' => 0,
            'h' => 0,
            'i' => 0,
            's' => 0,
        ];

        if (preg_match("#^(\d{4})-(\d{2})-(\d{2})(\s(\d{2}):(\d{2}):(\d{2}))?#", $date, $find)) {
            $list['y'] = $find[1];
            $list['m'] = $find[2];
            $list['d'] = $find[3];

            if (count($find) == 8) {
                $list['h'] = $find[5];
                $list['i'] = $find[6];
                $list['s'] = $find[7];
            }
        }

        if (preg_match("#^(\d{2})\.(\d{2})\.(\d{4})(\s(\d{2}):(\d{2}))?#", $date, $find)) {
            $list['y'] = $find[3];
            $list['m'] = $find[2];
            $list['d'] = $find[1];

            if (count($find) == 6) {
                $list['h'] = $find[5];
                $list['i'] = $find[6];
                $list['s'] = $find[7];
            }
        }

        if (empty((int)$list['y']) || empty((int)$list['m']) || empty((int)$list['d'])) {
            return false;
        }

        $template = str_replace('month', $month[(int)$list['m'] - 1], $template);
        $result = date($template, mktime($list['h'], $list['i'], $list['s'], $list['m'], $list['d'], $list['y']));

        return $result;
    }

    public static function request(string $url, $options = [])
    {
        $root = Application::getDocumentRoot();

        $cookie = tempnam($root . '/k2/tmp/', 'cookie');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

        $content = curl_exec($ch);
        $status = curl_getinfo($ch);
        curl_close($ch);
        if (!empty($options['gzip'])) {
            $content = gzinflate(substr($content, 10));
        }

        @unlink($cookie);

        if (in_array($status['http_code'], [
            301,
            302
        ])) {
            [$arHeader] = explode("\r\n\r\n", $content, 2);
            preg_match("/(Location:|URI:)[^(\n)]*/", $arHeader, $arMatch);
            $newUrl = trim(str_replace($arMatch[1], '', $arMatch[0]));
            $parse = parse_url($newUrl);

            return (isset($parse)) ? self::request($newUrl, $options) : '';
        } else {
            $result = explode("\r\n\r\n", $content, 2)[1];

            if ($status['http_code'] == 200 || !empty($options['return_content'])) {
                return $result;
            }
        }

        return '';
    }

    public static function checkSymbolCode(string $code): bool
    {
        return (bool)preg_match("#^[a-z0-9_\-]+$#", $code);
    }

    public static function generateDescription(array $options): string
    {
        $result[] = '<?php';
        $result[] = 'return [';

        if (isset($options['templates']) && is_array($options['templates'])) {
            $result[] = '    \'templates\' => [';
            foreach ($options['templates'] as $key => $value) {
                $key = str_replace([
                    "'",
                    '\\'
                ], [
                    "\\'",
                    '\\\\'
                ], $key);
                $value = str_replace([
                    "'",
                    '\\'
                ], [
                    "\\'",
                    '\\\\'
                ], $value);

                $result[] = '        \'' . $key . '\' => \'' . $value . '\',';
            }
            $result[] = '    ]';
        }

        $result[] = '];';

        return implode("\r\n", $result);
    }
}