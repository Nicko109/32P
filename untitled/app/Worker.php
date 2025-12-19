<?php

namespace App;


abstract class Worker
{
    private $name;
    private $position;
    private $work;


    public function __construct($name, $position, $work)
    {
        $this->name = $name;
        $this->position = $position;
        $this->work = $work;
    }


    public function setName($name)

    {
        $this->name = $name;
    }


    public function getPosition()
    {
        return $this->position;
    }


    public function setPosition($position)
    {
        $this->position = $position;
    }


    public function getWork()
    {
        return $this->work;
    }


    public function setWork($work)
    {
        $this->work = $work;
    }

    public function getName()
    {
        return $this->name;
    }

    public static function result($moneyMonth, $moneyYear)
    {
        echo "ЗП всей команды за месяц составила $moneyMonth рублей, а за год $moneyYear рублей";
        $this->moneyMonth = $moneyMonth;
        $this->moneyYear = $moneyYear;
    }
}