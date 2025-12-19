<?php

namespace App;

class NativeWorker extends Worker
{
    private $salary;
    private $hours;
    public function __construct($name, $position, $work, $salary, $hours)
    {
        parent::__construct($name, $position, $work);
        $this->salary = $salary;
        $this->hours = $hours;
    }


    public function getSalary()
    {
        return $this->salary;
    }


    public function setSalary($salary)
    {
        $this->salary = $salary;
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