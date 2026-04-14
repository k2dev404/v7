<?php

namespace K2\System;

class Encryption
{
    private static string $algorithm = '';

    public static function getAlgorithm()
    {
        if (self::$algorithm) {
            return self::$algorithm;
        }

        $lists = ['sha512', 'sha256', 'md5'];

        foreach ($lists as $value) {
            if (in_array($value, hash_hmac_algos())) {
                self::$algorithm = $value;

                return $value;
            }
        }
    }

    public static function encrypt($value): string
    {
        return hash_hmac(self::getAlgorithm(), $value, Config::get('salt'));
    }
}