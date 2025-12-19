<?php
//Используется для того чтобы 1 класс создавал другой
class Worker
{
    private string $name;

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

}

class WorkerFactory
{
    public static function make(): Worker
    {
        return new Worker();
    }
}

$student = WorkerFactory::make();
$student->setName('Fred');
var_dump($student->getName());