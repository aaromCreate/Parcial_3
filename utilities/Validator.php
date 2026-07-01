<?php

class Validator
{

    public static function required($value)
    {
        return isset($value) && trim($value) !== "";
    }

    public static function email($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}