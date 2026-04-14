<?php

namespace K2\DB;

use K2\Cache\Page;
use K2\DB\Builder\Query;
use K2\System\Config;
use K2\System\Exceptions\SystemException;

class DB
{
    private static ?DB $instance = null;
    private ?\mysqli $connect = null;
    private array $data = [];
    public static bool $debug = false;
    private bool $log = false;
    private int $page = 1;
    private bool $isSetPage = false;
    private bool $imitation = false;
    private bool $imitationNewLine = true;

    private string $lastSql = '';

    public int $maxOffset = 100000000;

    private function __construct()
    {

    }

    public static function getInstance(): ?DB
    {
        if (self::$instance === null) {
            self::$instance = new DB();
        }

        return self::$instance;
    }

    private function setLastSql($sql): void
    {
        $this->lastSql = $sql;
    }

    public function getLastSql(): string
    {
        return $this->lastSql;
    }

    /**
     * @throws SystemException
     */
    private function setConnect(): void
    {
        $config = Config::get('db');

        if (!empty($config['debug']) || !empty($config['log'])) {
            self::$debug = true;

            if (!empty($config['log'])) {
                $this->log = $config['log'];
            }
        }

        $this->connect = new \mysqli($config['host'], $config['user'], $config['password'], $config['database']);
    }

    /**
     * @throws SystemException
     */
    public function getConnect(): ?\mysqli
    {
        if (!$this->connect) {
            $this->setConnect();
        }

        return $this->connect;
    }

    public function setImitation(bool $value = true, bool $addNewLine = false): void
    {
        $this->imitation = $value;
        $this->imitationNewLine = $addNewLine;
    }

    public function setCurrentPage($value): void
    {
        if ($value < 0) {
            $value = 1;
        }

        if ($value > $this->maxOffset) {
            $value = $this->maxOffset;
        }

        $this->isSetPage = true;
        $this->page = (int)$value;
    }

    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @throws SystemException
     */
    public function query(string $sql, int $size = 0)
    {
        $result = null;

        $connect = $this->getConnect();

        if (self::$debug) {
            $time = microtime(1);

            if (!array_key_exists('stat', $this->data)) {
                $this->data['stat'] = [
                    'total' => 0
                ];
            }
        }

        if ($size) {
            if (!$this->isSetPage) {
                $this->setCurrentPage($_REQUEST['page'] ?? 1);
            }

            $start = 0;

            if ($this->page > 1) {
                $start = $this->page * $size - $size;
            }

            $sqlReplace = preg_replace("#^(select)#i", "\\1 SQL_CALC_FOUND_ROWS", $sql);
            $sqlReplace .= ' LIMIT ' . $start . ', ' . $size;

            $result = $this->query($sqlReplace);

            if (!$this->imitation) {
                $total = $this->query('SELECT FOUND_ROWS()')->fetch_assoc()['FOUND_ROWS()'];

                if ($total && $start >= $total) {
                    $this->setCurrentPage(1);
                    $this->setLastSql($sql);

                    return $this->query($sql, $size);
                }

                $this->data['page'] = [
                    'total' => $total,
                    'size' => $size,
                    'current' => $this->page
                ];
            }
        } else {
            if (!$this->imitation) {
                $this->setLastSql($sql);
                $result = $connect->query($sql);
            } else {
                echo $sql;
                if ($this->imitationNewLine) {
                    echo PHP_EOL;
                }
            }

            if (self::$debug) {
                $now = sprintf('%f', microtime(1) - $time);
                $backtrace = debug_backtrace();

                $this->data['stat']['total'] += $now;
                $this->data['stat']['queries'][] = [
                    'query' => $sql,
                    'time' => $now,
                    'backtrace' => $backtrace
                ];

                if ($this->log) {
                    $log = new Logger();
                    $log->add([
                        'query' => $sql,
                        'time' => $now,
                        'backtrace' => $backtrace
                    ]);
                }
            }
        }

        if ($connect->error) {
            throw new SystemException($connect->error . '<hr>Query: ' . $sql);
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function getList(string $table, array $options = []): ?array
    {
        $builder = new Query($this->getConnect());

        $builder->select($table);

        if (array_key_exists('select', $options)) {
            $builder->from($options['select']);
        }

        if (array_key_exists('filter', $options)) {
            foreach ($options['filter'] as $key => $value) {
                if (is_array($value) && isset($value['operation'])) {
                    $slice = $value;
                    $operation = $slice['operation'];
                    unset($slice['operation']);

                    $builder->where(function ($q) use ($builder, $slice, $operation) {
                        foreach ($slice as $key => $value) {
                            if (is_array($value)) {
                                foreach ($value as $subKey => $subValue) {
                                    $parse = self::parse($subKey, $subValue);

                                    if ($operation == 'and') {
                                        $q->andWhere($parse['key'], $parse['operation'], $parse['value']);
                                    } else {
                                        $q->orWhere($parse['key'], $parse['operation'], $parse['value']);
                                    }
                                }
                            } else {
                                $parse = self::parse($key, $value);

                                if ($operation == 'and') {
                                    $q->andWhere($parse['key'], $parse['operation'], $parse['value']);
                                } else {
                                    $q->orWhere($parse['key'], $parse['operation'], $parse['value']);
                                }
                            }
                        }

                        return $builder;
                    });

                    continue;
                }

                $parse = $this->parse($key, $value);

                $builder->where($parse['key'], $parse['operation'], $parse['value']);
            }
        }

        if (array_key_exists('orderBy', $options)) {
            foreach ($options['orderBy'] as $key => $value) {
                $builder->orderBy($key, $value);
            }
        }

        $size = 0;

        if (array_key_exists('size', $options)) {
            $size = $options['size'];
        } else {
            if (array_key_exists('limit', $options)) {
                if (is_array($options['limit'])) {
                    $builder->limit($options['limit'][0], $options['limit'][1]);
                } else {
                    $builder->limit($options['limit']);
                }
            }
        }

        $result = $this->getQueryResult($builder->build(), $size);

        if (array_key_exists('unserialize', $options) && is_array($options['unserialize'])) {
            foreach ($result as &$item) {
                foreach ($options['unserialize'] as $key) {
                    if (!empty($item[$key])) {
                        try {
                            $item[$key] = unserialize($item[$key]);
                        } catch (\Throwable) {
                            $item[$key] = [];
                        }
                    }
                }
            }
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function getOne(string $table, array $options = []): array
    {
        $result = [];

        $options['limit'] = 1;

        if ($list = $this->getList($table, $options)) {
            $result = $list[0];
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function getQueryResult(string $sql, int $size = 0): ?array
    {
        $result = $this->query($sql, $size);

        if ($result instanceof \mysqli_result) {
            $list = [];
            while ($row = $result->fetch_assoc()) {
                $list[] = $row;
            }

            $result->free();

            return $list;
        }

        return null;
    }

    /**
     * @throws SystemException
     */
    public function getChecksum(string $table): string
    {
        $sql = [];
        foreach ($this->getQueryResult("CHECKSUM TABLE `" . $table . "`") as $row) {
            $sql[] = $row['Checksum'];
        }

        return implode(', ', $sql);
    }

    /**
     * @throws SystemException
     */
    public function update(string $table, array $fields, array $where = []): int|string
    {
        $builder = new Query($this->getConnect());

        foreach ($fields as $key => $value) {
            if (is_null($value)) {
                $fields[$key] = DB::raw('null');
            }
        }

        $builder->update($table, $fields);

        foreach ($where as $key => $value) {
            $parse = $this->parse($key, $value);

            $builder->where($parse['key'], $parse['operation'], $parse['value']);
        }

        $this->query($builder->build());

        return $this->getConnect()->affected_rows;
    }

    /**
     * @throws SystemException
     */
    public function insert(string $table, array $fields = []): int|string
    {
        $builder = new Query($this->getConnect());

        $builder->insert($table, $fields);

        $this->query($builder->build());

        return $this->getConnect()->insert_id;
    }

    /**
     * @throws SystemException
     */
    public function drop(string $table): int|string
    {
        $builder = new Query($this->getConnect());
        $builder->drop($table);

        $this->query($builder->build());

        return $this->getConnect()->insert_id;
    }

    /**
     * @throws SystemException
     */
    public function delete(string $table, array $where = []): int|string
    {
        $builder = new Query($this->getConnect());

        $builder->delete($table);

        foreach ($where as $key => $value) {
            $parse = $this->parse($key, $value);

            $builder->where($parse['key'], $parse['operation'], $parse['value']);
        }

        $this->query($builder->build());

        return $this->getConnect()->affected_rows;
    }

    private function getParseResult($field, $operation, $values): array
    {
        if (is_array($values)) {
            $operation = $operation == '!=' ? 'not in' : 'in';

            $newValues = [];

            foreach ($values as $value) {
                $newValues[] = is_null($value) ? Query::raw('NULL') : $value;
            }

            $values = $newValues;

            return [
                'key' => $field,
                'operation' => $operation,
                'value' => $values
            ];
        }

        if (str_contains($operation, '%')) {
            $key = $operation;

            $operation = 'like';

            if (str_contains($operation, '!')) {
                $operation = 'not like';
            }

            if (in_array($key, ['%', '%%', '!%', '!%%'])) {
                $values = '%' . $values . '%';
            }

            if (in_array($key, ['^%', '!^%'])) {
                $values = '%' . $values;
            }

            if (in_array($key, ['$%', '!$%'])) {
                $values = $values . '%';
            }
        }

        if (is_null($values)) {
            $values = Query::raw('NULL');
        }

        return [
            'key' => $field,
            'operation' => $operation,
            'value' => $values
        ];
    }

    /**
     * @throws SystemException
     */
    private function parse($field, $value): array
    {
        $operations = [
            '!=',
            '>=',
            '<=',
            '=',
            '<>',
            '>',
            '<',
            '%',
            '%%',
            '^%',
            '$%',
            '!^%',
            '!%',
            '!$%',
        ];

        $exp = explode(' ', trim($field));

        $key = $exp[0];
        $operation = '=';

        if (!empty($exp[1])) {
            if (in_array($exp[1], $operations)) {
                $operation = $exp[1];
            } else {
                throw new SystemException(sprintf('Неизвестный оператор сравнения "%s"', $exp[1]));
            }
        }

        return $this->getParseResult($key, $operation, $value);
    }

    /**
     * @throws SystemException
     */
    public static function escape($text): string
    {
        $db = self::getInstance();

        return trim($db->getConnect()->escape_string((string)$text));
    }

    public static function raw($value): \stdClass
    {
        $ob = new \stdClass();
        $ob->value = $value;

        return $ob;
    }

    /**
     * @throws SystemException
     */
    public function close(): void
    {
        $this->getConnect()->close();
    }
}