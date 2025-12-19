<?php
///Используется когда есть 2 схожий класса у которых есть действия схожие но с некими отличиями
// и адаптер используется чтобы при запуске 1-го класса можно было дёрнуть метод у второго класса
// Адаптер это связующее звеног между ними

interface Performer
{
    public function countSalary(): int;
}

abstract class PerformerDecorator implements Performer

{
    public Performer $performer;

    /**
     * @param Performer $performer
     */
    public function __construct(Performer $performer)
    {
        $this->performer = $performer;
    }


}

class Developer implements Performer
{

    public function countSalary(): int
    {
        return 20 * 3000;
    }
}

class DeveloperOverTime extends PerformerDecorator
{

    public function countSalary(): int
    {
       return $this->performer->countSalary() + $this->performer->countSalary() * 0.2;
    }
}


$developer = new Developer();
$developerOverTime = new DeveloperOverTime($developer);
var_dump($developer->countSalary());
var_dump($developerOverTime->countSalary());