<?php

namespace App;

class Money
{
public function say($personName, $personPosition, $personWork, $mpm, $mpy)
{
    echo "Зарплата $personName $personWork на  $personPosition составила в месяц $mpm рублей, а в год $mpy рублей";
}
}