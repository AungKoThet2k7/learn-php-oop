<?php

class Aa
{

    public $b = "bb";
    public static $c = "cc";
    public static function x()
    {
        return "xx";
    }

    public function y()
    {
        return "yy";
    }
}

echo Aa::x();
echo Aa::$b;
