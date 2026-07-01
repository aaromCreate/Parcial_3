<?php

class Signature
{

    public static function generate($data)
    {
        $key = "secret_key_rrhh";

        $payload = implode("|", $data);
        return hash_hmac("sha256", $payload, $key);
    }

    public static function verify($data, $signature)
    {
        return self::generate($data) === $signature;
    }
}