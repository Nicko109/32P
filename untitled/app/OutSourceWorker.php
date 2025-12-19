<?php

namespace App;

class OutSourceWorker extends Worker
{
    private $tax;
    private $hours;
    public function __construct($name, $position, $work, $tax, $hours)
    {
        parent::__construct($name, $position, $work);
        $this->tax = $tax;
        $this->hours = $hours;
    }

    public function getTax()
    {
        return $this->tax;
    }


    public function setTax($tax)
    {
        $this->tax = $tax;
    }


    public function getHours()
    {
        return $this->hours;
    }


    public function setHours($hours)
    {
        $this->hours = $hours;
    }

}