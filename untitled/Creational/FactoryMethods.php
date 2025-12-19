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
        var_dump('Im developing');
    }
}

class Designer implements Student
{

    public function work()
    {
        var_dump('Im designing');
    }
}