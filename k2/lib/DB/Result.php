<?php

namespace K2\DB;

use K2\System\Request;

class Result
{
    public array $result = [];
    public int $size = 0;
    public int $total = 0;
    public int $page = 0;

    public function __construct(int $size = 10)
    {
        if ($size) {
            $this->size = $size;
        }
    }

    public function add(array $list): void
    {
        $this->result = array_merge($this->result, $list);
    }

    public function sort(string $key, string $method = 'asc'): void
    {
        function sortByKey($keys, $method): \Closure
        {
            return function ($a, $b) use ($keys, $method) {
                foreach ($keys as $k) {
                    if (isset($a[$k]) && isset($b[$k]) && $a[$k] != $b[$k]) {
                        if ($k == '.is_category') {
                            return strnatcmp($b[$k], $a[$k]);
                        }

                        if ($method == 'desc') {
                            return strnatcmp($b[$k], $a[$k]);
                        }

                        return strnatcmp($a[$k], $b[$k]);
                    }
                }

                return 0;
            };
        }

        usort($this->result, sortByKey([
            '.is_category',
            $key
        ], $method));
    }

    public function get(string $key, string $method = 'asc', int $size = 0): array
    {
        $requestObj = new Request();

        $this->sort($key, $method);

        if ($size < 1) {
            return $this->result;
        }

        $list = [];

        if (!$page = $requestObj->get('page', Request::TYPE_ASBINT, 1)) {
            $page = 1;
        }

        $start = 0;
        $total = count($this->result);

        if ($page > 1) {
            $start = $page * $size - $size;
        }

        if ($start >= $total) {
            $start = 0;
            $page = 1;
        }

        $this->total = $total;
        $this->page = $page;

        for ($i = $start; $i < $start + $size; $i++) {
            if (isset($this->result[$i])) {
                $list[] = $this->result[$i];
            } else {
                break;
            }
        }

        return $list;
    }
}