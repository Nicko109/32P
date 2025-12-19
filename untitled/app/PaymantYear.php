<?php

namespace App;

trait PaymantYear
{
    public static function year($a, $b)
    {
        return $a * 12;
    }
}