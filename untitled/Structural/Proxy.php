<?php
//Чтобы не приходилось вызывать методы самого обьекта, а он их будет, а он их будет направлять к родительскому классу
////Который булет реализовывать этот метод и мы будем получать результат

interface Performer
{
    public function closedHours($hours);
    public function countSalary(): int;
}

class PerformerOutsource implements Performer
{
    private array $hours = [];

    public function closedHours($hours)
    {
        $this->hours[] = $hours;
    }

    public function countSalary(): int
    {
        return array_sum($this->hours) * 500;
    }
}

class PerformerProxy extends PerformerOutsource implements Performer
{
    private int $salary = 0;

    public function countSalary(): int
    {
        if ($this->salary === 0) {
            $this->salary = parent::countSalary();
        }

        return $this->salary;
    }
};

$performerProxy = new PerformerProxy();
$performerProxy->closedHours(10);
var_dump($performerProxy->countSalary());