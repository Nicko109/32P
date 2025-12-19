<?php
//Используется для того чтобы 1 класс создавал другой
interface Student
{
    public function work();
}

class Developer implements Student
{

    public function work()
    {
        print_r('Im developing');
    }
}

class Designer implements Student
{

    public function work()
    {
        print_r('Im designing');
    }
}

class StudentFactory
{
    public static function make($studentTitle): ?Student
    {
        $ClassName = strtoupper($studentTitle);
        if (class_exists($ClassName)) {
            return new $ClassName;
        }
        return null;
    }
}

$developer = StudentFactory::make('developer');
$designer = StudentFactory::make('designer');

$developer->work();
