<?php

class Sanitizer
{

    public static function text($value)
    {
        return ucwords(strtolower(trim($value)));
    }
}